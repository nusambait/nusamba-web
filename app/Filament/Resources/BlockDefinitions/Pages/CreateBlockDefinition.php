<?php

namespace App\Filament\Resources\BlockDefinitions\Pages;

use App\Filament\Resources\BlockDefinitions\BlockDefinitionResource;
use App\Support\CustomBlockDrafts;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

/** New developer block. Starts as a draft; an admin publishes it from the edit page. */
class CreateBlockDefinition extends CreateRecord
{
    protected static string $resource = BlockDefinitionResource::class;

    protected static bool $canCreateAnother = false;

    protected static ?string $title = 'Buat blok developer';

    protected function handleRecordCreation(array $data): Model
    {
        try {
            return app(CustomBlockDrafts::class)->create($data, auth()->id());
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['data.draft_html' => $e->getMessage()]);
        }
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Blok dibuat sebagai draf. Admin perlu menerbitkannya sebelum bisa dipakai.';
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
