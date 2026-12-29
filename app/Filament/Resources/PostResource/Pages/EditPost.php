<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Concerns\KeepsHistory;
use App\Filament\Resources\PostResource;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    use KeepsHistory;

    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [PostResource::viewAction(), $this->historyAction()];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return PostResource::keepDraft($data);
    }
}
