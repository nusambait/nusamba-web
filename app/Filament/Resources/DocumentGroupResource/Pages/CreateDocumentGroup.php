<?php

namespace App\Filament\Resources\DocumentGroupResource\Pages;

use App\Filament\Concerns\StartsHistory;
use App\Filament\Resources\DocumentGroupResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDocumentGroup extends CreateRecord
{
    use StartsHistory;

    protected static string $resource = DocumentGroupResource::class;
}
