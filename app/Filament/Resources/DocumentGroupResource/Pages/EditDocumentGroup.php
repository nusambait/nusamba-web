<?php

namespace App\Filament\Resources\DocumentGroupResource\Pages;

use App\Filament\Concerns\KeepsHistory;
use App\Filament\Resources\DocumentGroupResource;
use Filament\Resources\Pages\EditRecord;

class EditDocumentGroup extends EditRecord
{
    use KeepsHistory;

    protected static string $resource = DocumentGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->historyAction()];
    }
}
