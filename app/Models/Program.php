<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Program extends Model
{
    use HasImageUrl, HasSlug;

    /** Cache key for the footer program list (see AppServiceProvider). */
    public const FOOTER_CACHE_KEY = 'footer-programs';

    protected $fillable = ['title', 'slug', 'icon', 'excerpt', 'body', 'image', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        $forget = fn () => Cache::forget(self::FOOTER_CACHE_KEY);
        static::saved($forget);
        static::deleted($forget);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('title');
    }
}
