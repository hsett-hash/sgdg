<?php

namespace App\Http\Controllers;

use App\Services\S3ImageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ImageController extends Controller
{
    protected $s3ImageService;

    public function __construct(S3ImageService $s3ImageService)
    {
        $this->s3ImageService = $s3ImageService;
    }

    /**
     * Upload a single image
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function upload(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'folder' => 'sometimes|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $folder = $request->input('folder', 'images');
        $path = $this->s3ImageService->uploadImage($request->file('image'), $folder);

        if ($path) {
            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully',
                'path' => $path,
                'url' => $this->s3ImageService->getImageUrl($path)
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to upload image'
        ], 500);
    }

    /**
     * Upload multiple images
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function uploadMultiple(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'folder' => 'sometimes|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $folder = $request->input('folder', 'images');
        $paths = $this->s3ImageService->uploadMultipleImages($request->file('images'), $folder);

        $results = [];
        foreach ($paths as $index => $path) {
            $results[] = [
                'success' => $path !== false,
                'path' => $path,
                'url' => $path ? $this->s3ImageService->getImageUrl($path) : null
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Images processed',
            'results' => $results
        ], 200);
    }

    /**
     * Delete an image
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function delete(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'path' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $deleted = $this->s3ImageService->deleteImage($request->input('path'));

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete image'
        ], 500);
    }
}
