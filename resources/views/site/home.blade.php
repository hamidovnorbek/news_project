@extends('site.layout')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<div class="bg-white">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
                Welcome to <span class="text-blue-600">{{ config('app.name') }}</span>
            </h1>
            <p class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                Stay updated with the latest news and articles. Discover trending stories and in-depth coverage.
            </p>
            <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                <div class="rounded-md shadow">
                    <a href="{{ route('news.index') }}"
                       class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10">
                        Read Latest News
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Latest News Section -->
@if($latestNews->count() > 0)
<div class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Latest News
            </h2>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500 sm:mt-4">
                Stay informed with our most recent articles and updates
            </p>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach($latestNews as $news)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                @if($news->previewImage)
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="{{ $news->previewImage->url }}"
                             alt="{{ $news->title }}"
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
                    <div class="flex items-center text-sm text-gray-500 mb-2">
                        <time datetime="{{ $news->published_at->toISOString() }}">
                            {{ $news->published_at->format('M j, Y') }}
                        </time>
                    </div>

                    <h3 class="text-xl font-semibold text-gray-900 mb-3">
                        <a href="{{ route('news.show', $news->slug) }}"
                           class="hover:text-blue-600 transition-colors duration-200">
                            {{ $news->title }}
                        </a>
                    </h3>

                    <p class="text-gray-600 mb-4 line-clamp-3">
                        {{ $news->excerpt }}
                    </p>

                    <a href="{{ route('news.show', $news->slug) }}"
                       class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                        Read more
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('news.index') }}"
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-50 shadow-sm">
                View All News
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</div>
@endif

<!-- Features Section -->
<div class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Why Choose Us
            </h2>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-3">
            <div class="text-center">
                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="mt-6 text-lg font-medium text-gray-900">Fast Updates</h3>
                <p class="mt-2 text-base text-gray-500">
                    Get the latest news as it happens with our real-time updates and notifications.
                </p>
            </div>

            <div class="text-center">
                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="mt-6 text-lg font-medium text-gray-900">Verified Content</h3>
                <p class="mt-2 text-base text-gray-500">
                    All our content is carefully verified and fact-checked before publication.
                </p>
            </div>

            <div class="text-center">
                <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="mt-6 text-lg font-medium text-gray-900">Mobile Friendly</h3>
                <p class="mt-2 text-base text-gray-500">
                    Read news on any device with our responsive design and mobile app.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
