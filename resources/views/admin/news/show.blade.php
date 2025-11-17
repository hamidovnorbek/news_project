@extends('admin.layout')

@section('title', 'View News')
@section('page-title', 'View News Post')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="mb-6 flex justify-between items-start">
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $news->title }}</h3>
                <div class="flex items-center space-x-4 text-sm text-gray-600">
                    <span>Slug: {{ $news->slug }}</span>
                    <span>•</span>
                    @if($news->is_published)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Published
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            Draft
                        </span>
                    @endif
                    @if($news->published_at)
                        <span>Published: {{ $news->published_at->format('M j, Y g:i A') }}</span>
                    @endif
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.news.edit', $news) }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                    Edit
                </a>
                <a href="{{ route('admin.news.index') }}"
                   class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                    Back to List
                </a>
            </div>
        </div>

        <!-- News Content -->
        <div class="mb-8">
            @if($news->excerpt)
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                    <h4 class="text-sm font-medium text-blue-900 mb-2">Excerpt</h4>
                    <p class="text-blue-800">{{ $news->excerpt }}</p>
                </div>
            @endif

            <div class="prose prose-lg max-w-none">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Content</h4>
                <div class="text-gray-800 leading-relaxed whitespace-pre-wrap">{{ $news->content }}</div>
            </div>
        </div>

        <!-- Images Section -->
        @if($news->images->count() > 0)
            <div class="mb-8">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">
                    Images ({{ $news->images->count() }})
                </h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($news->images as $image)
                        <div class="relative group">
                            <img src="{{ $image->url }}"
                                 alt="{{ $image->original_name }}"
                                 class="w-full h-32 object-cover rounded-lg shadow-md">

                            @if($image->is_preview)
                                <div class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded">
                                    Preview
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center">
                                <button onclick="openImageModal('{{ $image->url }}', '{{ $image->original_name }}')"
                                        class="bg-white text-gray-900 px-3 py-1 rounded text-sm hover:bg-gray-100">
                                    View Full Size
                                </button>
                            </div>

                            <div class="mt-2">
                                <p class="text-xs text-gray-600 truncate">{{ $image->original_name }}</p>
                                <p class="text-xs text-gray-500">{{ $image->formatted_size }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Metadata -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Metadata</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-700">Created:</span>
                    <span class="text-gray-600">{{ $news->created_at->format('F j, Y g:i A') }}</span>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Updated:</span>
                    <span class="text-gray-600">{{ $news->updated_at->format('F j, Y g:i A') }}</span>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Status:</span>
                    <span class="text-gray-600">{{ $news->is_published ? 'Published' : 'Draft' }}</span>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Images:</span>
                    <span class="text-gray-600">{{ $news->images->count() }}</span>
                </div>
                @if($news->published_at)
                <div>
                    <span class="font-medium text-gray-700">Published Date:</span>
                    <span class="text-gray-600">{{ $news->published_at->format('F j, Y g:i A') }}</span>
                </div>
                @endif
                @if($news->is_published)
                <div>
                    <span class="font-medium text-gray-700">Public URL:</span>
                    <a href="{{ route('news.show', $news->slug) }}"
                       target="_blank"
                       class="text-blue-600 hover:text-blue-800">
                        View on Site
                        <svg class="inline w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
            <form method="POST" action="{{ route('admin.news.destroy', $news) }}"
                  class="inline"
                  onsubmit="return confirm('Are you sure you want to delete this news post? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-200">
                    Delete News Post
                </button>
            </form>

            <div class="flex space-x-2">
                <a href="{{ route('admin.news.edit', $news) }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                    Edit Post
                </a>
                <a href="{{ route('admin.news.index') }}"
                   class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                    Back to List
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center hidden">
    <div class="max-w-4xl max-h-full p-4">
        <div class="relative">
            <button onclick="closeImageModal()"
                    class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain">
            <p id="modalCaption" class="text-white text-center mt-4"></p>
        </div>
    </div>
</div>

<script>
function openImageModal(imageSrc, caption) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('modalCaption').textContent = caption;
    document.getElementById('imageModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});

// Close modal on background click
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});
</script>
@endsection
