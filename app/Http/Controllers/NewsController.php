<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of published news.
     */
    public function index()
    {
        $news = News::where('is_published', true)
            ->whereNotNull('published_at')
            ->select('id', 'title', 'slug', 'excerpt', 'content', 'image_path', 'published_at', 'user_id')
            ->with(['user:id,name'])
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('news.index', compact('news'));
    }

    /**
     * Display the specified news article.
     */
    public function show(string $slug)
    {
        $news = News::where('slug', $slug)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->select('id', 'title', 'slug', 'excerpt', 'content', 'image_path', 'published_at', 'user_id')
            ->with(['user:id,name'])
            ->firstOrFail();

        // Get related news (same category or recent)
        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->whereNotNull('published_at')
            ->select('id', 'title', 'slug', 'image_path', 'published_at')
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        return view('news.show', compact('news', 'relatedNews'));
    }
}
