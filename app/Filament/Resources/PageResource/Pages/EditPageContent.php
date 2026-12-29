<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Concerns\SectionForm;
use App\Filament\Resources\PageResource;
use App\Models\BlockDefinition;
use App\Models\Page;
use App\Models\User;
use App\Support\BlockRegistry;
use App\Support\EditorHistory;
use App\Support\FieldLabels;
use App\Support\MediaUsageMap;
use App\Support\PageBlocks;
use App\Support\PlaceholderScanner;
use App\Support\Preview;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page as ResourcePage;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\Locked;

/**
 * Visual page editor. Changes go to the draft (App\Support\PageBlocks) until "Terbitkan"; the browser part is in public/js/admin.js.
 *
 * @property-read Schema $blockForm
 */
class EditPageContent extends ResourcePage
{
    use InteractsWithRecord;

    protected static string $resource = PageResource::class;

    /** Without the panel's menu, so the page preview gets the space. */
    protected static string $layout = 'filament-panels::components.layout.base';

    protected string $view = 'filament.page-editor';

    /** @var array<string, mixed>|null Form of the chosen block. */
    public ?array $data = [];

    #[Locked]
    public ?string $selected = null;

    /** Fingerprint of the blocks this window works on, to notice changes made elsewhere. */
    #[Locked]
    public string $draft = '';

    /** Fingerprint of the form after it was filled or saved. */
    #[Locked]
    public string $filled = '';

    /** Raised when the form gets other content, so the browser builds its fields again. */
    #[Locked]
    public int $formVersion = 0;

    #[Locked]
    public bool $invalid = false;

    #[Locked]
    public bool $conflict = false;

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
        $this->authorizeEdit();
        $this->load((string) request()->query('bagian'));
    }

    public function getTitle(): string
    {
        return 'Ubah isi: '.$this->page()->title;
    }

    public function blockForm(Schema $schema): Schema
    {
        $row = $this->row($this->selected);

        return $schema->statePath('data')->columns(1)->components($row ? SectionForm::components($row) : []);
    }

    // Called by the browser, after it has saved typed text with sync().

    public function select(string $key): void
    {
        $this->authorizeEdit();
        $this->choose($key);
    }

    /** Saves the form of the chosen block to the draft. */
    public function sync(): void
    {
        $this->authorizeEdit();

        if ($this->selected === null || $this->conflict || $this->formHash() === $this->filled) {
            return;
        }

        // Stays true when the check on the next line stops here; the draft is then left as it was.
        $this->invalid = true;
        $state = $this->blockForm->getState();
        $this->invalid = false;

        $this->change('edit:'.$this->selected, fn (array $rows) => $this->replace($rows, $this->selected, fn (array $row) => SectionForm::apply($row, $state)));

        if (! $this->conflict) {
            $this->filled = $this->formHash();
        }
    }

    public function insert(int $definition, ?string $after = null): void
    {
        $this->authorizeEdit();
        abort_unless(collect((new BlockRegistry)->choices())->contains(fn (array $blocks) => isset($blocks[$definition])), 422);
        $row = (new BlockRegistry)->newRow(BlockDefinition::query()->findOrFail($definition), $this->takenKeys());

        if ($this->change('insert', fn (array $rows) => $this->putAfter($rows, $row, $after))) {
            $this->choose($row['key']);
        }
    }

    public function duplicate(string $key): void
    {
        $this->authorizeEdit();
        $row = $this->row($key) ?? abort(404);
        $copy = ['key' => (new BlockRegistry)->freeKey($key.'-copy', $this->takenKeys()), 'label' => FieldLabels::section($row['view'], $row['label']).' (Salinan)'] + $row;

        if ($this->change('duplicate', fn (array $rows) => $this->putAfter($rows, $copy, $key))) {
            $this->choose($copy['key']);
        }
    }

    public function toggleVisible(string $key): void
    {
        $this->change('visible', fn (array $rows) => $this->replace($rows, $key, fn (array $row) => ['is_active' => ! $row['is_active']] + $row));
    }

    public function move(string $key, int $step): void
    {
        $this->change('move', function (array $rows) use ($key, $step) {
            $from = array_search($key, array_column($rows, 'key'), true);

            if ($from !== false && isset($rows[$to = $from + ($step <=> 0)])) {
                [$rows[$from], $rows[$to]] = [$rows[$to], $rows[$from]];
            }

            return $rows;
        });
    }

    /** @param list<string> $keys the new order; keys it leaves out stay at the end */
    public function sort(array $keys): void
    {
        $order = array_flip(array_filter($keys, 'is_string'));

        $this->change('move', fn (array $rows) => collect($rows)->sortBy(fn (array $row) => $order[$row['key']] ?? PHP_INT_MAX)->values()->all());
    }

    public function remove(string $key): void
    {
        $index = (int) array_search($key, array_column($this->rows(), 'key'), true);

        if ($this->change('remove', fn (array $rows) => array_filter($rows, fn (array $row) => $row['key'] !== $key)) && $this->selected === $key) {
            $left = $this->rows();
            $this->choose($left[min($index, max(0, count($left) - 1))]['key'] ?? null);
        }
    }

    public function undo(): void
    {
        $this->travel('undo');
    }

    public function redo(): void
    {
        $this->travel('redo');
    }

    /** Drops what this window has and starts from the draft in the database. */
    public function reload(): void
    {
        $this->authorizeEdit();
        EditorHistory::forget($this->page(), $this->user());
        $this->load((string) $this->selected);
        $this->dispatch('nsb-page-changed');
    }

    /** A fresh address each time: preview addresses expire after an hour. */
    public function previewUrl(bool $editor = true): string
    {
        $this->authorizeEdit();
        $this->skipRender();

        return Preview::url($this->page(), $editor ? ['editor' => 1] : []);
    }

    // Buttons with a confirmation window

    public function publishAction(): Action
    {
        return Action::make('publish')
            ->authorize(fn () => Gate::allows('update', $this->page()))
            ->requiresConfirmation()
            ->modalIcon('heroicon-o-globe-alt')
            ->modalHeading('Terbitkan perubahan?')
            ->modalDescription(function (): HtmlString {
                $warnings = $this->warnings();

                return new HtmlString('<p>'.($this->page()->is_active ? 'Pengunjung langsung melihat versi ini.' : 'Halaman ini masih disembunyikan. Nyalakan "Tampil di situs" di Pengaturan halaman supaya bisa dibuka pengunjung.').'</p>'
                    .($warnings === [] ? '' : '<p class="nsb-check-title">Sebaiknya diperiksa dulu:</p><ul class="nsb-checks">'.implode('', array_map(fn (string $text) => '<li>'.e($text).'</li>', $warnings)).'</ul>'));
            })
            ->modalSubmitActionLabel('Terbitkan')
            ->action(function (): void {
                if ($this->invalid) {
                    Notification::make()->danger()->title('Belum bisa terbit')->body('Perbaiki dulu isian bertanda merah.')->send();

                    return;
                }
                if ($this->isOutdated()) {
                    return;
                }
                PageBlocks::publish($this->page(), $this->user());
                $this->draft = PageBlocks::hash($this->rows());
                Notification::make()->success()->title($this->page()->is_active ? 'Perubahan sudah terbit.' : 'Perubahan disimpan. Halaman masih disembunyikan.')->send();
            });
    }

    /** Throws the draft away and starts again from what visitors see. */
    public function discardAction(): Action
    {
        return Action::make('discard')
            ->authorize(fn () => Gate::allows('update', $this->page()))
            ->requiresConfirmation()
            ->color('danger')
            ->modalHeading('Buang perubahan?')
            ->modalDescription('Isi editor kembali sama dengan versi yang tampil di situs. Langkah ini masih bisa diurungkan.')
            ->modalSubmitActionLabel('Buang perubahan')
            ->action(function (): void {
                if ($this->change('discard', fn () => PageBlocks::live($this->page()))) {
                    $this->choose($this->selected);
                }
            });
    }

    public function restoreAction(): Action
    {
        return Action::make('restore')
            ->authorize(fn () => Gate::allows('update', $this->page()))
            ->requiresConfirmation()
            ->modalHeading('Pulihkan versi ini?')
            ->modalDescription('Isi versi ini masuk ke draf. Situs baru berubah setelah Anda menekan "Terbitkan".')
            ->modalSubmitActionLabel('Pulihkan')
            ->action(function (array $arguments): void {
                $revision = $this->page()->revisions()->findOrFail($arguments['revision'] ?? 0);

                if ($this->change('restore', fn () => $revision->sections_snapshot ?? [])) {
                    $this->choose($this->selected);
                }
                if (! $this->conflict) {
                    Notification::make()->success()->title('Versi lama ada di draf.')->send();
                }
            });
    }

    protected function getViewData(): array
    {
        $page = $this->page();
        $rows = $this->rows();
        $this->conflict = $this->conflict || PageBlocks::hash($rows) !== $this->draft;
        $blocks = array_map(fn (array $row) => $this->describe($row), $rows);

        return [
            'page' => $page,
            'hasDraft' => PageBlocks::hasDraft($page),
            'blocks' => $blocks,
            'current' => collect($blocks)->firstWhere('key', $this->selected),
            'choices' => (new BlockRegistry)->choices(),
            'steps' => EditorHistory::available($page, $this->user()),
            'revisions' => $page->revisions()->with('creator')->get(['id', 'page_id', 'created_by', 'label', 'created_at']),
        ];
    }

    /** @return array{key: string, name: string, summary: string, visible: bool} */
    private function describe(array $row): array
    {
        $name = FieldLabels::section($row['view'], $row['label']);
        $texts = [...array_column(array_filter($row['schema']['fields'] ?? [], fn ($f) => $f['type'] === 'text'), 'key')];
        $summary = collect($texts)->map(fn (string $key) => $row['content'][$key] ?? null)->first(fn ($text) => is_string($text) && trim(strip_tags($text)) !== '') ?? '';
        $summary = str(strip_tags($summary))->squish()->limit(60)->toString();

        return ['key' => $row['key'], 'name' => $name, 'summary' => $summary === $name ? '' : $summary, 'visible' => $row['is_active']];
    }

    /** @return list<string> */
    private function warnings(): array
    {
        $shown = array_filter($this->rows(), fn (array $row) => $row['is_active']);
        $names = fn (callable $test) => array_map(fn (array $row) => FieldLabels::section($row['view'], $row['label']), array_filter($shown, $test));
        $links = fn (array $row) => collect($row['schema']['fields'] ?? [])->where('type', 'link')->contains(fn (array $f) => ($row['content'][$f['key']] ?? null) === '#');

        return array_values(array_filter([
            ($sample = $names(fn (array $row) => PlaceholderScanner::matches([$row['content'], $row['items']]))) ? 'Masih ada teks contoh di: '.implode(', ', $sample).'.' : null,
            ($empty = $names($links)) ? 'Tombol belum punya tujuan (#) di: '.implode(', ', $empty).'.' : null,
        ]));
    }

    // Internals

    private function page(): Page
    {
        /** @var Page */
        return $this->record;
    }

    private function user(): User
    {
        /** @var User */
        return auth()->user();
    }

    private function authorizeEdit(): void
    {
        Gate::authorize('update', $this->page());
    }

    /** @return list<array<string, mixed>> */
    private function rows(): array
    {
        return PageBlocks::current($this->page());
    }

    private function row(?string $key): ?array
    {
        return $key === null ? null : collect($this->rows())->firstWhere('key', $key);
    }

    /** Keys of the draft and of the site: a new block must not take over the place of one that was just removed. */
    private function takenKeys(): array
    {
        return [...array_column($this->rows(), 'key'), ...array_column(PageBlocks::live($this->page()), 'key')];
    }

    private function replace(array $rows, string $key, callable $change): array
    {
        return array_map(fn (array $row) => $row['key'] === $key ? $change($row) : $row, $rows);
    }

    private function putAfter(array $rows, array $new, ?string $after): array
    {
        $index = $after === null ? false : array_search($after, array_column($rows, 'key'), true);
        array_splice($rows, $index === false ? count($rows) : $index + 1, 0, [$new]);

        return $rows;
    }

    private function load(string $select = ''): void
    {
        $rows = $this->rows();
        $this->conflict = false;
        $this->draft = PageBlocks::hash($rows);
        $this->choose($select);
    }

    /** Opens the form of a block; the first one when the key is not in the list. */
    private function choose(?string $key): void
    {
        $row = $this->row($key) ?? $this->rows()[0] ?? null;

        $this->selected = $row['key'] ?? null;
        $this->invalid = false;
        $this->formVersion++;
        $this->resetErrorBag();
        $this->cacheSchema('blockForm');
        $this->blockForm->fill($row ? SectionForm::state($row) : []);
        $this->filled = $this->formHash();
    }

    /**
     * Saves a change to the draft. False when nothing was saved: no difference, or changed elsewhere meanwhile.
     *
     * @param  callable(list<array<string, mixed>>): array  $change
     */
    private function change(string $step, callable $change): bool
    {
        $this->authorizeEdit();
        $before = [];

        $saved = DB::transaction(function () use ($change, &$before): bool {
            $page = Page::query()->lockForUpdate()->findOrFail($this->page()->id);
            $before = PageBlocks::current($page);

            if (PageBlocks::hash($before) !== $this->draft) {
                $this->conflict = true;

                return false;
            }

            $after = array_values($change($before));

            if (PageBlocks::hash($after) === $this->draft) {
                return false;
            }

            PageBlocks::saveDraft($page, $after);
            $this->record = $page;

            return true;
        });

        if ($saved) {
            $this->draft = PageBlocks::hash($this->rows());
            EditorHistory::remember($this->page(), $this->user(), $before, $step);
            MediaUsageMap::forget();
            $this->dispatch('nsb-page-changed');
        }

        return $saved;
    }

    /** @param 'undo'|'redo' $direction */
    private function travel(string $direction): void
    {
        $this->authorizeEdit();

        if ($this->isOutdated() || ($rows = EditorHistory::travel($this->page(), $this->user(), $this->rows(), $direction)) === null) {
            return;
        }

        PageBlocks::saveDraft($this->page(), $rows);
        $this->draft = PageBlocks::hash($this->rows());
        $this->choose($this->selected);
        $this->dispatch('nsb-page-changed');
    }

    private function isOutdated(): bool
    {
        $this->page()->refresh();

        return $this->conflict = PageBlocks::hash($this->rows()) !== $this->draft;
    }

    private function formHash(): string
    {
        return md5((string) json_encode($this->data));
    }
}
