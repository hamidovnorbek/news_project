@extends('site.layout')

@section('title', $newsItem->title)

@section('content')
<!-- Article Header -->
<div class="bg-white shadow-sm">
    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <nav class="text-sm text-gray-500 mb-4">
            <a href="{{ url('/') }}" class="hover:text-gray-700">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('news.index') }}" class="hover:text-gray-700">News</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $newsItem->title }}</span>
        </nav>

        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $newsItem->title }}</h1>

        <div class="flex items-center text-gray-600">
            <time datetime="{{ $newsItem->published_at->toISOString() }}">
                {{ $newsItem->published_at->format('F j, Y \a\t g:i A') }}
            </time>
            @if($newsItem->images->count() > 0)
                <span class="ml-4 inline-flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    {{ $newsItem->images->count() }} {{ Str::plural('image', $newsItem->images->count()) }}
                </span>
            @endif
        </div>
    </div>
</div>

<!-- Article Content -->
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <article class="prose prose-lg max-w-none">
        <!-- Preview Image -->
        @if($newsItem->previewImage)
            <div class="mb-8">
                <img src="{{ $newsItem->previewImage->url }}"
                     alt="{{ $newsItem->title }}"
                     class="w-full h-64 md:h-96 object-cover rounded-lg shadow-lg">
            </div>
        @endif

        <!-- Article Content -->
        <div class="text-gray-800 leading-relaxed">
            {!! nl2br(e($newsItem->content)) !!}
        </div>

        <!-- Article Images Gallery -->
        @if($newsItem->images->where('is_preview', false)->count() > 0)
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Images</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($newsItem->images->where('is_preview', false) as $image)
                        <div class="group cursor-pointer" onclick="openLightbox('{{ $image->url }}', '{{ $image->original_name }}')">
                            <img src="{{ $image->url }}"
                                 alt="{{ $image->original_name }}"
                                 class="w-full h-48 object-cover rounded-lg shadow-md group-hover:shadow-lg transition-shadow duration-200">
                            <p class="text-sm text-gray-600 mt-2 text-center">{{ $image->original_name }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </article>

    <!-- Share Section -->
    <div class="mt-12 pt-8 border-t border-gray-200">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">Share this article</h4>
        <div class="flex space-x-4">
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($newsItem->title) }}&url={{ urlencode(request()->url()) }}"
               target="_blank"
               class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition-colors">
                Twitter
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
               target="_blank"
               class="bg-blue-700 text-white px-4 py-2 rounded-md hover:bg-blue-800 transition-colors">
                Facebook
            </a>
            <button onclick="copyToClipboard('{{ request()->url() }}')"
                    class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                Copy Link
            </button>
        </div>
    </div>
</div>

<!-- Related News -->
@if($relatedNews->count() > 0)
<div class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-2xl font-bold text-gray-900 mb-8">Related Articles</h3>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach($relatedNews as $related)
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                @if($related->previewImage)
                    <img src="{{ $related->previewImage->url }}"
                         alt="{{ $related->title }}"
                         class="w-full h-32 object-cover">
                @else
                    <div class="w-full h-32 bg-gray-200 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif

                <div class="p-4">
                    <h4 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                        <a href="{{ route('news.show', $related->slug) }}"
                           class="hover:text-blue-600 transition-colors duration-200">
                            {{ $related->title }}
                        </a>
                    </h4>
                    <p class="text-sm text-gray-600">
                        {{ $related->published_at->format('M j, Y') }}
                    </p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Image Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center hidden">
    <div class="max-w-4xl max-h-full p-4">
        <div class="relative">
            <button onclick="closeLightbox()"
                    class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <img id="lightbox-image" src="" alt="" class="max-w-full max-h-full object-contain">
            <p id="lightbox-caption" class="text-white text-center mt-4"></p>
        </div>
    </div>
</div>

<script>
function openLightbox(imageSrc, caption) {
    document.getElementById('lightbox-image').src = imageSrc;
    document.getElementById('lightbox-caption').textContent = caption;
    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Link copied to clipboard!');
    });
}

// Close lightbox on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Close lightbox on background click
document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});
</script>
@endsection
