<?php

namespace App\Models;

use App\Enums\GalleryCategory;
use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryPhoto extends Model
{
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'image', 'category', 'alt', 'caption', 'event_id', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'category'     => GalleryCategory::class,
            'sort_order'   => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
