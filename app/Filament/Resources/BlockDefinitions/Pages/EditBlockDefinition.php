<?php

namespace App\Filament\Resources\BlockDefinitions\Pages;

use App\Filament\Resources\BlockDefinitions\BlockDefinitionResource;
use App\Models\BlockDefinition;
use App\Support\CustomBlockDrafts;
use App\Support\Preview;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class EditBlockDefinition extends EditRecord
{
    protected static string $resource = BlockDefinitionResource::class;

    private const CODE = ['draft_html', 'draft_css', 'draft_fields'];

    protected function getHeaderActions(): array
    {
        $drafts = app(CustomBlockDrafts::class);

        return [
            // The saved draft (or the published version) on the public layout, at three widths.
            Action::make('pratinjau')->label('Pratinjau')->icon('heroicon-o-eye')->color('gray')
                ->visible(fn (BlockDefinition $record) => $record->is_custom && $drafts->working($record) !== null)
                ->modalHeading(fn (BlockDefinition $record) => 'Pratinjau: '.$record->name)
                ->modalWidth('7xl')
                ->modalContent(fn (BlockDefinition $record) => view('filament.preview-frame', ['url' => Preview::url($record)]))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Tutup'),

            Action::make('terbitkan')->label('Terbitkan')->icon('heroicon-o-check-badge')->color('success')
                ->authorize('publish')
                ->visible(fn (BlockDefinition $record) => $drafts->draft($record) !== null)
                ->requiresConfirmation()
                ->modalHeading(fn (BlockDefinition $record) => 'Terbitkan draf versi '.$drafts->draft($record)?->version.'?')
                ->modalDescription(function (BlockDefinition $record) use ($drafts) {
                    $used = $drafts->usedIn($record);

                    return 'Yang diterbitkan adalah draf yang sudah disimpan. '.($used === []
                        ? 'Blok ini belum dipakai di halaman mana pun.'
                        : 'Bagian halaman ini langsung memakai versi baru: '.implode('; ', $used).'.');
                })
                ->modalSubmitActionLabel('Terbitkan')
                ->action(function (BlockDefinition $record, Action $action) use ($drafts) {
                    try {
                        $version = $drafts->publish($record, auth()->id());
                    } catch (\InvalidArgumentException $e) {
                        Notification::make()->danger()->title('Belum bisa diterbitkan')->body($e->getMessage())->persistent()->send();
                        $action->halt();
                    }

                    Notification::make()->success()->title('Versi '.$version->version.' terbit')->send();
                    $this->refreshBlock();
                }),

            DeleteAction::make()->label('Hapus blok')
                ->modalDescription('Blok dan semua versinya dihapus. Hanya bisa untuk blok yang tidak dipakai di halaman mana pun.'),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return $this->record->is_custom
            ? $data + app(CustomBlockDrafts::class)->formState(app(CustomBlockDrafts::class)->working($this->record))
            : $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update(Arr::except($data, self::CODE));

        if (! $record->is_custom) {
            return $record;
        }

        $drafts = app(CustomBlockDrafts::class);

        try {
            $draft = $drafts->saveDraft($record, $drafts->payload(Arr::only($data, self::CODE)), auth()->id());
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['data.draft_html' => $e->getMessage()]);
        }

        if (($removed = $draft?->security_metadata['removed'] ?? []) !== []) {
            Notification::make()->warning()->title('Sebagian HTML akan dibuang saat tampil')->body(implode(', ', $removed))->persistent()->send();
        }

        return $record;
    }

    protected function afterSave(): void
    {
        $this->refreshBlock();
    }

    private function refreshBlock(): void
    {
        $this->record->refresh()->unsetRelation('currentVersion');
        $this->fillForm();
    }
}
