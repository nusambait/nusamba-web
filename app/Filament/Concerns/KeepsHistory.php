<?php

namespace App\Filament\Concerns;

use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Notifications\Notification;

/** For edit pages of models with HasRevisions: records a version on every save and offers "Riwayat". */
trait KeepsHistory
{
    protected function beforeSave(): void
    {
        $this->getRecord()->keepFirstRevision();
    }

    protected function afterSave(): void
    {
        $this->getRecord()->recordRevision();
    }

    protected function historyAction(string $restores = 'Isinya kembali seperti versi itu; status terbit dan alamat tidak berubah.'): Action
    {
        return Action::make('riwayat')->label('Riwayat')->icon('heroicon-o-clock')->color('gray')
            ->authorize('update')
            ->modalHeading('Riwayat versi')
            ->modalDescription(fn () => $this->historyOptions() === []
                ? 'Belum ada versi lain. Setiap kali konten ini disimpan, versinya tersimpan di sini (25 terakhir).'
                : $restores.' Perubahan yang belum disimpan di layar ini akan hilang.')
            ->modalSubmitActionLabel('Pulihkan versi ini')
            ->modalSubmitAction(fn (Action $action) => $this->historyOptions() === [] ? false : $action)
            ->schema(fn () => $this->historyOptions() === [] ? [] : [
                Radio::make('revision')->label('Pilih versi')->required()
                    ->options(fn () => $this->historyOptions())
                    ->descriptions(fn () => $this->historyDescriptions()),
            ])
            ->action(function (array $data): void {
                $this->getRecord()->restoreRevision($this->getRecord()->revisions()->findOrFail($data['revision']));
                Notification::make()->success()->title('Versi lama dipulihkan.')->send();
                $this->redirect(static::getUrl(['record' => $this->getRecord()]));
            });
    }

    /** @return array<int, string> every version except the newest, which is what is stored now */
    private function historyOptions(): array
    {
        return $this->getRecord()->revisions()->get()->skip(1)
            ->mapWithKeys(fn ($revision) => [$revision->id => $revision->created_at->translatedFormat('d M Y, H:i')])->all();
    }

    /** @return array<int, string> */
    private function historyDescriptions(): array
    {
        return $this->getRecord()->revisions()->with('creator')->get()
            ->mapWithKeys(fn ($revision) => [$revision->id => implode(' · ', array_filter([$revision->label, $revision->creator?->name]))])->all();
    }
}
