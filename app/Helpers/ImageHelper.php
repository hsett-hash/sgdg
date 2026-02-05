<?php

if (!function_exists('s3_image_url')) {
    /**
     * Get the full URL of an image stored in S3 or local storage
     *
     * @param string $path The S3 path (e.g., 'home/hero-image.jpg' or 'local:news/image.jpg')
     * @return string The full URL
     */
    function s3_image_url(string $path): string
    {
        // Check if it's a local storage path
        if (str_starts_with($path, 'local:')) {
            $localPath = str_replace('local:', '', $path);
            // Use asset() helper which uses the current request URL
            return asset('storage/' . $localPath);
        }

        // Try S3
        try {
            $s3Configured = !empty(env('AWS_ACCESS_KEY_ID')) && !empty(env('AWS_SECRET_ACCESS_KEY')) && !empty(env('AWS_BUCKET'));
            
            if ($s3Configured) {
                return \Illuminate\Support\Facades\Storage::disk('s3')->url($path);
            }
        } catch (\Exception $e) {
            \Log::warning('S3 URL generation failed: ' . $e->getMessage());
        }

        // Fallback to local storage (public disk) - use asset() helper
        return asset('storage/' . $path);
    }
}

if (!function_exists('s3_image_exists')) {
    /**
     * Check if an image exists in S3
     *
     * @param string $path The S3 path
     * @return bool
     */
    function s3_image_exists(string $path): bool
    {
        return \Illuminate\Support\Facades\Storage::disk('s3')->exists($path);
    }
}
