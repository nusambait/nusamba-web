<?php

namespace App\Models\Concerns;

use App\Models\Revision;
use App\Support\CanonicalJson;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;

/**
 * Keeps the last 25 versions of a record, including the state before its first recorded save.
 * Restoring brings back content only, never whether or when something is published.
 */
trait HasRevisions
{
    public const REVISIONS_KEPT = 25;

    protected static function bootHasRevisions(): void
    {
        static::deleted(fn (self $record) => $record->revisions()->delete());
    }

    /** The content as it is in the database now. @return array<string, mixed> */
    abstract public function snapshot(): array;

    /** @param array<string, mixed> $snapshot */
    abstract protected function applySnapshot(array $snapshot): void;

    public function revisions(): MorphMany|HasMany
    {
        return $this->morphMany(Revision::class, 'revisionable')->orderByDesc('id');
    }

    /** Call before a change: records the current state when there is no version yet. */
    public function keepFirstRevision(): void
    {
        if (! $this->revisions()->exists()) {
            $this->storeRevision($this->fresh()->snapshot(), 'Versi awal', null);
        }
    }

    /** Call after a change; does nothing when the content is the same as the newest version. */
    public function recordRevision(?string $label = null): void
    {
        $snapshot = $this->fresh()->snapshot();
        $latest = $this->revisions()->first();

        if ($latest && $this->sameSnapshot($this->snapshotOf($latest), $snapshot)) {
            return;
        }

        $this->storeRevision($snapshot, $label, auth()->id());
        $this->revisions()->skip(self::REVISIONS_KEPT)->take(PHP_INT_MAX)->pluck('id')
            ->chunk(500)->each(fn ($ids) => $this->revisions()->whereKey($ids)->delete());
    }

    public function restoreRevision(Model $revision): void
    {
        DB::transaction(function () use ($revision) {
            $this->keepFirstRevision();
            $this->applySnapshot($this->snapshotOf($revision));
            $this->recordRevision('Dipulihkan dari versi '.$revision->created_at->translatedFormat('d M Y H:i'));
        });
    }

    /** @return array<string, mixed> */
    public function snapshotOf(Model $revision): array
    {
        return $revision->snapshot;
    }

    protected function storeRevision(array $snapshot, ?string $label, ?int $userId): void
    {
        $this->revisions()->create(['snapshot' => $snapshot, 'label' => $label, 'created_by' => $userId]);
    }

    protected function sameSnapshot(array $a, array $b): bool
    {
        return CanonicalJson::of($a) === CanonicalJson::of($b);
    }
}
