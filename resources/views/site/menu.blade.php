@extends('site.layout')

@section('title', $menu->title)

@section('content')
<!-- Page Header -->
<div class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <nav class="text-sm text-gray-500 mb-4">
            <a href="{{ url('/') }}" class="hover:text-gray-700">Home</a>
            @if($menu->parent)
                <span class="mx-2">/</span>
                <a href="{{ route('menu.show', $menu->parent->slug) }}" class="hover:text-gray-700">{{ $menu->parent->title }}</a>
            @endif
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $menu->title }}</span>
        </nav>

        <h1 class="text-4xl font-bold text-gray-900">{{ $menu->title }}</h1>
    </div>
</div>

<!-- Page Content -->
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-sm p-8">
        <div class="prose prose-lg max-w-none">
            <p class="text-xl text-gray-600 mb-8">
                Welcome to the {{ $menu->title }} page. This is a placeholder page for the menu item.
            </p>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                <h3 class="text-lg font-semibold text-blue-900 mb-2">📝 Note for Developers</h3>
                <p class="text-blue-800">
                    This is a dynamic page generated for the menu item "<strong>{{ $menu->title }}</strong>".
                    You can customize this view by editing <code>resources/views/site/menu.blade.php</code>
                    or create specific pages for different menu items.
                </p>
            </div>

            @if($menu->children && $menu->children->count() > 0)
                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Sub-pages</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($menu->children as $child)
                            <div class="bg-gray-50 rounded-lg p-6 hover:bg-gray-100 transition-colors">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    <a href="{{ $child->url ?: route('menu.show', $child->slug) }}"
                                       class="hover:text-blue-600">
                                        {{ $child->title }}
                                    </a>
                                </h3>
                                <p class="text-gray-600">
                                    Explore our {{ strtolower($child->title) }} section for more information.
                                </p>
                                <a href="{{ $child->url ?: route('menu.show', $child->slug) }}"
                                   class="inline-flex items-center mt-3 text-blue-600 hover:text-blue-800">
                                    Learn more
                                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-12 pt-8 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">
                        Last updated: {{ $menu->updated_at->format('F j, Y') }}
                    </p>
                    <a href="{{ route('news.index') }}"
                       class="inline-flex items-center text-blue-600 hover:text-blue-800">
                        View latest news
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
