@extends('layouts.app')

@section('title', $news->title . ' - News & Blog')
@section('description', $news->excerpt ?? Str::limit(strip_tags($news->content), 160))

@section('content')
<article class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Link -->
        <div class="mb-8">
            <a href="{{ route('news.index') }}" class="inline-flex items-center text-[#00A650] hover:text-[#ED1C24]">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to News
            </a>
        </div>

        <!-- Article Header -->
        <header class="mb-8">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">{{ $news->title }}</h1>
            <div class="flex items-center text-sm text-gray-500">
                <time datetime="{{ $news->published_at->toDateString() }}">
                    {{ $news->published_at->format('F d, Y') }}
                </time>
            </div>
        </header>

        <!-- Featured Image -->
        @if($news->image_path)
            <div class="mb-8">
                <img src="{{ $news->image_url }}" alt="{{ $news->title }}" 
                    class="w-full rounded-lg shadow-lg">
            </div>
        @endif

        <!-- Article Content -->
        <div class="overflow-hidden">
            <div class="text-gray-700 text-base md:text-lg leading-relaxed">
                <div class="whitespace-pre-wrap break-words" style="word-wrap: break-word; overflow-wrap: break-word; max-width: 100%;">
                    {{ $news->content }}
                </div>
            </div>
        </div>

        <!-- Related News -->
        @if($relatedNews->count() > 0)
            <div class="mt-16 pt-12 border-t border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Related News</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedNews as $item)
                        <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            @if($item->image_path)
                                <a href="{{ route('news.show', $item->slug) }}">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" 
                                        class="w-full h-40 object-cover">
                                </a>
                            @endif
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    <a href="{{ route('news.show', $item->slug) }}" class="hover:text-[#00A650] transition-colors">
                                        {{ Str::limit($item->title, 60) }}
                                    </a>
                                </h3>
                                <time class="text-sm text-gray-500" datetime="{{ $item->published_at->toDateString() }}">
                                    {{ $item->published_at->format('M d, Y') }}
                                </time>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>
@endsection
