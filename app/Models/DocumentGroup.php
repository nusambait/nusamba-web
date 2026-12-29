<?php

namespace App\Models;

use App\Models\Concerns\HasRevisions;
use App\Models\Concerns\TracksCmsChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;

class DocumentGroup extends Model
{
    use HasRevisions, TracksCmsChanges;

    protected $guarded = [];

    public function snapshot(): array
    {
        return $this->only(['page_id', 'title']) + ['documents' => $this->documents()->orderBy('id')->get()
            ->map(fn (Document $d) => $d->only(['id', 'title', 'description', 'file_path', 'is_active', 'sort_order']))->all()];
    }

    /** Documents deleted since then come back; files stay on disk when a document is changed or deleted. */
    protected function applySnapshot(array $snapshot): void
    {
        $this->update(['title' => $snapshot['title']] + (Page::query()->whereKey($snapshot['page_id'])->exists() ? ['page_id' => $snapshot['page_id']] : []));

        $kept = [];
        foreach ($snapshot['documents'] as $row) {
            $document = $this->documents()->find($row['id']) ?? $this->documents()->make();
            $document->fill(Arr::except($row, 'id'))->save();
            $kept[] = $document->id;
        }
        $this->documents()->whereKeyNot($kept)->get()->each->delete();
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class)->orderBy('sort_order');
    }
}
