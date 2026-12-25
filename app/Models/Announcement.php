<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'title',
    'body',
    'is_published',
    'published_at',
    'expires_at',
])]
class Announcement extends Model
{
    use HasSlug;

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime', 'expires_at' => 'datetime'];
    }

    protected function slugSource(): string
    {
        return 'title';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Sudah diterbitkan dan tanggal terbitnya sudah lewat. */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->where('published_at', '<=', now());
    }

    /** Belum melewati masa berlaku. */
    public function scopeActive(Builder $query): void
    {
        $query->where(fn (Builder $query) => $query
            ->whereNull('expires_at')
            ->orWhere('expires_at', '>', now()));
    }

    /** Dipakai di tampilan sebagai $announcement->is_expired. */
    public function getIsExpiredAttribute(): bool
    {
        return $this->expires_at?->isPast() ?? false;
    }
}
