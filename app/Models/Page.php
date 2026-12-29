<?php

namespace App\Models;

use App\Models\Concerns\TracksCmsChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    use TracksCmsChanges;

    protected $guarded = [];

    protected $attributes = [
        'publication_status' => 'draft',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'datetime',
        'scheduled_for' => 'datetime',
        // Unpublished changes of the visual editor (App\Support\PageBlocks). Never read by public pages.
        'draft_sections' => 'array',
    ];

    public function revisions(): HasMany
    {
        return $this->hasMany(PageRevision::class)
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function createRevision(?int $userId = null, ?string $label = null): PageRevision
    {
        return $this->revisions()->create([
            'created_by' => $userId,
            'label' => $label,
            'page_snapshot' => $this->only([
                'title',
                'slug',
                'meta_title',
                'meta_description',
                'og_image_id',
                'template_key',
            ]),
            'sections_snapshot' => $this->sectionsSnapshot(),
            'publication_status' => $this->publication_status,
            'published_at' => $this->published_at,
        ]);
    }

    /** The blocks visitors see, as plain rows (versions and the visual editor's draft use this shape). */
    public function sectionsSnapshot(): array
    {
        return $this->sections()->with('items')->get()->map(fn (Section $section) => $section->toSnapshot())->all();
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class)->orderBy('sort_order');
    }

    public function documentGroups(): HasMany
    {
        return $this->hasMany(DocumentGroup::class)->orderBy('sort_order');
    }

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public function templateModel(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function path(): string
    {
        return $this->slug === '/' ? '/' : '/'.$this->slug;
    }
}
