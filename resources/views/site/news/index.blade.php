@extends('site.layout')

@section('title', 'News')

@section('content')
<!-- Page Header -->
<div class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900">Latest News</h1>
        <p class="mt-2 text-gray-600">Stay updated with our latest articles and stories</p>
    </div>
</div>

<!-- News Grid -->
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    @if($news->count() > 0)
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach($news as $item)
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                @if($item->previewImage)
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="{{ $item->previewImage->url }}"
                             alt="{{ $item->title }}"
                             class="w-full h-48 object-cover">
                    </div>
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif

                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <time datetime="{{ $item->published_at->toISOString() }}">
                            {{ $item->published_at->format('M j, Y') }}
                        </time>
                        @if($item->images->count() > 0)
                            <span class="ml-4 inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $item->images->count() }} {{ Str::plural('image', $item->images->count()) }}
                            </span>
                        @endif
                    </div>

                    <h2 class="text-xl font-semibold text-gray-900 mb-3">
                        <a href="{{ route('news.show', $item->slug) }}"
                           class="hover:text-blue-600 transition-colors duration-200">
                            {{ $item->title }}
                        </a>
                    </h2>

                    <p class="text-gray-600 mb-4 line-clamp-3">
                        {{ $item->excerpt }}
                    </p>

                    <a href="{{ route('news.show', $item->slug) }}"
                       class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                        Read full article
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $news->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No news articles</h3>
            <p class="mt-1 text-sm text-gray-500">Check back later for new articles and updates.</p>
        </div>
    @endif
</div>
@endsection
