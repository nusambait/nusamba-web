<?php

namespace App\Filament\Resources\BlockDefinitions\Pages;

use App\Filament\Resources\BlockDefinitions\BlockDefinitionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBlockDefinitions extends ListRecords
{
    protected static string $resource = BlockDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Buat blok developer')];
    }
}
