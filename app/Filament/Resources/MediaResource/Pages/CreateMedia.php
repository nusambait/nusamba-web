<?php

namespace App\Filament\Resources\MediaResource\Pages;

use App\Filament\Resources\MediaResource;
use App\Support\MediaStorer;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Arr;

class CreateMedia extends CreateRecord
{
    protected static string $resource = MediaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return array_filter(Arr::only($data, ['name', 'title', 'alt', 'caption', 'description']), filled(...))
            + app(MediaStorer::class)->prepare($data['path']);
    }
}
