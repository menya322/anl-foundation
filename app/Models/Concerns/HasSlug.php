<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Generates a unique slug from the title when none is set. Existing slugs are kept so URLs stay stable. */
trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug)) {
                $model->slug = $model->uniqueSlug(Str::slug($model->title) ?: Str::lower(Str::random(8)));
            }
        });
    }

    protected function uniqueSlug(string $base): string
    {
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->when($this->exists, fn ($q) => $q->whereKeyNot($this->getKey()))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
