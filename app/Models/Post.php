<?php

namespace App\Models;

use App\Models\Concerns\HasRevisions;
use App\Models\Concerns\TracksCmsChanges;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Arr;

class Post extends Model
{
    use HasRevisions, TracksCmsChanges;

    /** Restored from a version; the address, status and date stay as they are. */
    private const VERSIONED = ['title', 'excerpt', 'body', 'featured_image', 'meta_title', 'meta_description'];

    protected $guarded = [];

    protected $casts = ['published_at' => 'datetime'];

    protected static function booted(): void
    {
        static::saving(function (self $post) {
            if ($post->status === 'published' && ! $post->published_at) {
                $post->published_at = now();
            }
        });
    }

    public function snapshot(): array
    {
        return $this->only(self::VERSIONED) + ['categories' => $this->categories()->orderBy('categories.id')->pluck('categories.id')->all()];
    }

    protected function applySnapshot(array $snapshot): void
    {
        $this->update(Arr::only($snapshot, self::VERSIONED));
        $this->categories()->sync(Category::query()->whereKey($snapshot['categories'] ?? [])->pluck('id'));
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** Publicly visible: published and with a publish date that has passed. */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function isPublic(): bool
    {
        return $this->status === 'published' && $this->published_at && $this->published_at->isPast();
    }

    public function url(): string
    {
        return route('posts.show', $this->slug);
    }

    public function imageUrl(): ?string
    {
        if (! $this->featured_image) {
            return null;
        }

        return Media::urlForStoragePath($this->featured_image);
    }

    public function safeBody(): string
    {
        return clean((string) $this->body);
    }
}
