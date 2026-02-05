<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\S3ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminNewsController extends Controller
{
    protected $s3ImageService;

    public function __construct(S3ImageService $s3ImageService)
    {
        // Middleware is already applied in routes/web.php
        $this->s3ImageService = $s3ImageService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::select('id', 'title', 'slug', 'excerpt', 'image_path', 'is_published', 'user_id', 'created_at', 'published_at')
            ->with(['user:id,name'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_published' => 'boolean',
        ]);

        $slug = Str::slug($validated['title']);
        // Ensure unique slug
        $originalSlug = $slug;
        $counter = 1;
        while (News::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->s3ImageService->uploadImage(
                $request->file('image'),
                'news'
            );
        }

        $news = News::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'is_published' => $request->boolean('is_published', false),
            'user_id' => auth()->id(),
            'published_at' => $request->boolean('is_published') ? now() : null,
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'News article created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $news = News::with('user')->findOrFail($id);
        return view('admin.news.show', compact('news'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $news = News::findOrFail($id);
        return view('admin.news.edit', compact('news'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_published' => 'boolean',
        ]);

        // Update slug if title changed
        if ($news->title !== $validated['title']) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;
            while (News::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($news->image_path) {
                $this->s3ImageService->deleteImage($news->image_path);
            }
            $validated['image_path'] = $this->s3ImageService->uploadImage(
                $request->file('image'),
                'news'
            );
        }

        // Update published_at
        if ($request->boolean('is_published') && !$news->is_published) {
            $validated['published_at'] = now();
        } elseif (!$request->boolean('is_published')) {
            $validated['published_at'] = null;
        }

        $validated['is_published'] = $request->boolean('is_published', false);
        unset($validated['image']); // Remove from validated as it's handled separately

        $news->update($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'News article updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $news = News::findOrFail($id);
        
        // Delete image from S3
        if ($news->image_path) {
            $this->s3ImageService->deleteImage($news->image_path);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'News article deleted successfully!');
    }
}
