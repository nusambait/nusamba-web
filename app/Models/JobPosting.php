<?php

namespace App\Models;

use App\Models\Concerns\HasRevisions;
use App\Models\Concerns\TracksCmsChanges;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;

class JobPosting extends Model
{
    use HasRevisions, TracksCmsChanges;

    /** Restored from a version; whether it is shown and its place in the list stay as they are. */
    private const VERSIONED = ['title', 'location', 'employment_type', 'quota', 'description', 'qualifications', 'closes_at'];

    protected $guarded = [];

    protected $casts = ['qualifications' => 'array', 'is_active' => 'boolean', 'closes_at' => 'date'];

    public function snapshot(): array
    {
        return ['closes_at' => $this->closes_at?->toDateString()] + $this->only(self::VERSIONED);
    }

    protected function applySnapshot(array $snapshot): void
    {
        $this->update(Arr::only($snapshot, self::VERSIONED));
    }

    public function scopeOpen(Builder $query): void
    {
        $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('closes_at')->orWhereDate('closes_at', '>=', today()))
            ->orderBy('sort_order');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
