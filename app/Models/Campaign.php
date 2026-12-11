<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory, HasImageUrl, HasSlug;

    protected $fillable = [
        'program_id', 'title', 'slug', 'excerpt', 'body', 'image',
        'goal_amount', 'raised_amount', 'ends_at', 'is_featured', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'goal_amount' => 'integer',
            'raised_amount' => 'integer',
            'ends_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function pledges(): HasMany
    {
        return $this->hasMany(DonationPledge::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->published()->where('is_featured', true);
    }

    /** Share of the goal raised, as a whole number from 0 to 100. */
    protected function percent(): Attribute
    {
        return Attribute::get(fn (): int => $this->goal_amount > 0
            ? (int) max(0, min(100, floor($this->raised_amount / $this->goal_amount * 100)))
            : 0);
    }

    /** Whole days until ends_at: null without an end date, 0 once it has passed. */
    protected function daysLeft(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->ends_at
            ? (int) max(0, ceil(now()->diffInDays($this->ends_at, false)))
            : null);
    }
}
