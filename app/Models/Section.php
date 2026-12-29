<?php

namespace App\Models;

use App\Models\Concerns\TracksCmsChanges;
use App\Support\FieldLabels;
use App\Support\Slots;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    use TracksCmsChanges;

    protected $guarded = [];

    protected $casts = [
        'schema' => 'array',
        'content' => 'array',
        'is_active' => 'boolean',
        'layout_settings' => 'array',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SectionItem::class)->orderBy('sort_order');
    }

    public function blockDefinition(): BelongsTo
    {
        return $this->belongsTo(BlockDefinition::class);
    }

    public function blockVersion(): BelongsTo
    {
        return $this->belongsTo(BlockVersion::class);
    }

    /** The name shown in the admin; the stored label is sometimes only a number (App\Support\FieldLabels). */
    public function displayName(): string
    {
        return FieldLabels::section($this->view, $this->label);
    }

    /** @return array<string, mixed> */
    public function toSnapshot(): array
    {
        return $this->only([
            'key', 'label', 'view', 'schema', 'content', 'sort_order', 'is_active',
            'block_definition_id', 'block_version_id', 'block_key', 'schema_version', 'layout_settings',
        ]) + [
            'items' => $this->items->map(fn (SectionItem $item) => $item->only(['group', 'template', 'content', 'is_active', 'sort_order']))->all(),
        ];
    }

    public function slots(): Slots
    {
        $groups = $this->items->where('is_active', true)->groupBy('group')
            ->map(fn ($items) => $items->map(fn (SectionItem $i) => new Slots($i->content ?? [], [], $i->template))->values())
            ->all();

        return new Slots($this->content ?? [], $groups);
    }
}
