<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class NewsImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'news_id',
        'filename',
        'path',
        'original_name',
        'mime_type',
        'size',
        'is_preview',
        'order',
    ];

    protected $casts = [
        'is_preview' => 'boolean',
        'size' => 'integer',
        'order' => 'integer',
    ];

    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class);
    }

    public function getUrlAttribute()
    {
        return Storage::url($this->path);
    }

    public function getFullPathAttribute()
    {
        return Storage::path($this->path);
    }

    public function getFormattedSizeAttribute()
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 5) . ' ' . $units[$i];
    }
}
