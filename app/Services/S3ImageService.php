<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class S3ImageService
{
    /**
     * Upload an image to S3
     *
     * @param UploadedFile $file
     * @param string $folder Folder path in S3 (e.g., 'home', 'about', 'projects')
     * @param string|null $filename Custom filename (optional)
     * @return string|false The S3 path or false on failure
     */
    public function uploadImage(UploadedFile $file, string $folder = 'images', ?string $filename = null): string|false
    {
        try {
            // Validate it's an image
            if (!$file->isValid() || !str_starts_with($file->getMimeType(), 'image/')) {
                return false;
            }

            // Generate filename if not provided
            if (!$filename) {
                $extension = $file->getClientOriginalExtension();
                $filename = Str::random(40) . '.' . $extension;
            }

            // Build the path: folder/filename
            $path = trim($folder, '/') . '/' . $filename;

            // Check if S3 is configured
            $s3Configured = !empty(env('AWS_ACCESS_KEY_ID')) && !empty(env('AWS_SECRET_ACCESS_KEY')) && !empty(env('AWS_BUCKET'));
            
            if ($s3Configured) {
                try {
                    // Try to upload to S3
                    $uploaded = Storage::disk('s3')->put($path, file_get_contents($file->getRealPath()), 'public');
                    if ($uploaded) {
                        return $path;
                    }
                } catch (\Exception $e) {
                    \Log::warning('S3 Upload Failed, falling back to local storage: ' . $e->getMessage());
                }
            }

            // Fallback to local storage (use public disk for web access)
            $uploaded = Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));
            
            if ($uploaded) {
                // Return path with 'local:' prefix to identify it's local storage
                return 'local:' . $path;
            }

            return false;
        } catch (\Exception $e) {
            \Log::error('Image Upload Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get the full URL of an image stored in S3 or local storage
     *
     * @param string $path The S3 path (e.g., 'home/hero-image.jpg' or 'local:news/image.jpg')
     * @return string The full URL
     */
    public function getImageUrl(string $path): string
    {
        // Check if it's a local storage path
        if (str_starts_with($path, 'local:')) {
            $localPath = str_replace('local:', '', $path);
            return asset('storage/' . $localPath);
        }

        // Try S3
        try {
            $s3Configured = !empty(env('AWS_ACCESS_KEY_ID')) && !empty(env('AWS_SECRET_ACCESS_KEY')) && !empty(env('AWS_BUCKET'));
            
            if ($s3Configured) {
                return Storage::disk('s3')->url($path);
            }
        } catch (\Exception $e) {
            \Log::warning('S3 URL generation failed: ' . $e->getMessage());
        }

        // Fallback to local storage (public disk)
        return asset('storage/' . $path);
    }

    /**
     * Delete an image from S3
     *
     * @param string $path The S3 path
     * @return bool
     */
    public function deleteImage(string $path): bool
    {
        try {
            // Check if it's a local storage path
            if (str_starts_with($path, 'local:')) {
                $localPath = str_replace('local:', '', $path);
                return Storage::disk('public')->delete($localPath);
            }

            // Try S3
            $s3Configured = !empty(env('AWS_ACCESS_KEY_ID')) && !empty(env('AWS_SECRET_ACCESS_KEY')) && !empty(env('AWS_BUCKET'));
            
            if ($s3Configured) {
                return Storage::disk('s3')->delete($path);
            }

            // Fallback to local (public disk)
            return Storage::disk('public')->delete($path);
        } catch (\Exception $e) {
            \Log::error('Image Delete Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if an image exists in S3
     *
     * @param string $path The S3 path
     * @return bool
     */
    public function imageExists(string $path): bool
    {
        return Storage::disk('s3')->exists($path);
    }

    /**
     * Upload multiple images to S3
     *
     * @param array $files Array of UploadedFile objects
     * @param string $folder Folder path in S3
     * @return array Array of uploaded paths (or false for failed uploads)
     */
    public function uploadMultipleImages(array $files, string $folder = 'images'): array
    {
        $uploadedPaths = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $uploadedPaths[] = $this->uploadImage($file, $folder);
            } else {
                $uploadedPaths[] = false;
            }
        }

        return $uploadedPaths;
    }
}
