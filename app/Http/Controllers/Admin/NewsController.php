<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Models\NewsImage;
use App\Services\ImageService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function index()
    {
        $news = News::with(['previewImage'])
                   ->orderBy('created_at', 'desc')
                   ->paginate(15);

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(NewsRequest $request)
    {
        $data = $request->validated();

        $data['is_published'] = $request->has('is_published') ? true : false;

        if ($data['is_published'] && !isset($data['published_at'])) {
            $data['published_at'] = now();
        }

        $news = News::create($data);

        if ($request->hasFile('images')) {
            $this->imageService->uploadImages($request->file('images'), $news);
        }

        return redirect()->route('admin.news.index')
                        ->with('success', 'News created successfully.');
    }

    public function show(News $news)
    {
        $news->load(['images' => function($query) {
            $query->orderBy('order');
        }]);

        return view('admin.news.show', compact('news'));
    }

    public function edit(News $news)
    {
        $news->load(['images' => function($query) {
            $query->orderBy('order');
        }]);

        return view('admin.news.edit', compact('news'));
    }

    public function update(NewsRequest $request, News $news)
    {
        $data = $request->validated();

        $data['is_published'] = $request->has('is_published') ? true : false;

        if ($data['is_published'] && !$news->published_at && !isset($data['published_at'])) {
            $data['published_at'] = now();
        }

        $news->update($data);

        if ($request->hasFile('images')) {
            $existingImagesCount = $news->images()->count();
            $this->imageService->uploadImages($request->file('images'), $news);
        }

        return redirect()->route('admin.news.index')
                        ->with('success', 'News updated successfully.');
    }

    public function destroy(News $news)
    {
        $this->imageService->deleteAllNewsImages($news);

        $news->delete();

        return redirect()->route('admin.news.index')
                        ->with('success', 'News deleted successfully.');
    }

    public function deleteImage(Request $request, News $news, NewsImage $image)
    {
        if ($image->news_id !== $news->id) {
            return response()->json(['error' => 'Image not found'], 404);
        }

        $success = $this->imageService->deleteImage($image);

        if ($success) {
            return response()->json(['success' => true]);
        }

        return response()->json(['error' => 'Failed to delete image'], 500);
    }

    public function setPreviewImage(Request $request, News $news, NewsImage $image)
    {
        if ($image->news_id !== $news->id) {
            return response()->json(['error' => 'Image not found'], 404);
        }

        $success = $this->imageService->setPreviewImage($news, $image->id);

        if ($success) {
            return response()->json(['success' => true]);
        }

        return response()->json(['error' => 'Failed to set preview image'], 500);
    }

    public function reorderImages(Request $request, News $news)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'exists:news_images,id',
        ]);

        $imageOrders = [];
        foreach ($request->images as $index => $imageId) {
            $imageOrders[$imageId] = $index;
        }

        $success = $this->imageService->reorderImages($news, $imageOrders);

        if ($success) {
            return response()->json(['success' => true]);
        }

        return response()->json(['error' => 'Failed to reorder images'], 500);
    }
}
