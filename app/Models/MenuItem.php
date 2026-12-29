<?php

namespace App\Models;

use App\Models\Concerns\TracksCmsChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    use TracksCmsChanges;

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->where('is_active', true)->orderBy('sort_order');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function targetPath(): ?string
    {
        return $this->page?->path() ?? ($this->url ?: null);
    }

    public function href(): ?string
    {
        $path = $this->targetPath();

        return $path && str_starts_with($path, '/') ? url($path) : $path;
    }

    public function isCurrent(): bool
    {
        $path = $this->targetPath();

        if (! $path || ! str_starts_with($path, '/')) {
            return false;
        }

        $current = '/'.ltrim(request()->path(), '/');

        return $path === '/' ? $current === '/' : ($current === $path || str_starts_with($current, $path.'/'));
    }

    public function isActiveBranch(): bool
    {
        return $this->isCurrent() || $this->children->contains(fn (self $c) => $c->isActiveBranch());
    }
}
