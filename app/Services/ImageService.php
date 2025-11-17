<?php

namespace App\Services;

use App\Models\News;
use App\Models\NewsImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function uploadImages(array $images, News $news): array
    {
        $uploadedImages = [];

        foreach ($images as $index => $image) {
            $uploadedImage = $this->uploadSingleImage($image, $news, $index);
            if ($uploadedImage) {
                $uploadedImages[] = $uploadedImage;
            }
        }

        return $uploadedImages;
    }

    public function uploadSingleImage(UploadedFile $image, News $news, int $order = 0): ?NewsImage
    {
        try {
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $path = 'news/' . $filename;

            $storedPath = Storage::disk('public')->putFileAs('news', $image, $filename);

            if (!$storedPath) {
                return null;
            }

            $newsImage = NewsImage::create([
                'news_id' => $news->id,
                'filename' => $filename,
                'path' => $storedPath,
                'original_name' => $image->getClientOriginalName(),
                'mime_type' => $image->getMimeType(),
                'size' => $image->getSize(),
                'is_preview' => false,
                'order' => $order,
            ]);

            return $newsImage;
        } catch (\Exception $e) {
            \Log::error('Image upload failed: ' . $e->getMessage());
            return null;
        }
    }

    public function setPreviewImage(News $news, int $imageId): bool
    {
        try {
            // Remove preview status from all images
            $news->images()->update(['is_preview' => false]);

            // Set new preview image
            $image = $news->images()->find($imageId);
            if ($image) {
                $image->update(['is_preview' => true]);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            \Log::error('Set preview image failed: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteImage(NewsImage $image): bool
    {
        try {
            // Delete file from storage
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            // Delete database record
            $image->delete();

            return true;
        } catch (\Exception $e) {
            \Log::error('Image deletion failed: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteAllNewsImages(News $news): bool
    {
        try {
            foreach ($news->images as $image) {
                $this->deleteImage($image);
            }

            return true;
        } catch (\Exception $e) {
            \Log::error('Delete all images failed: ' . $e->getMessage());
            return false;
        }
    }

    public function reorderImages(News $news, array $imageOrders): bool
    {
        try {
            foreach ($imageOrders as $imageId => $order) {
                $news->images()->where('id', $imageId)->update(['order' => $order]);
            }

            return true;
        } catch (\Exception $e) {
            \Log::error('Reorder images failed: ' . $e->getMessage());
            return false;
        }
    }
}
