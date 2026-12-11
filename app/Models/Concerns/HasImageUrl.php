<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

/**
 * image_url: seeded files are stored as "images/…" (public/images, see docs/IMAGE_MAP.md);
 * anything else is an upload on the public disk.
 */
trait HasImageUrl
{
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (blank($this->image)) {
                return null;
            }

            return str_starts_with($this->image, 'images/')
                ? asset($this->image)
                : Storage::disk('public')->url($this->image);
        });
    }
}
