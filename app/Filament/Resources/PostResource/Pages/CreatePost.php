<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Concerns\StartsHistory;
use App\Filament\Resources\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use StartsHistory;

    protected static string $resource = PostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return ['author_id' => auth()->id()] + PostResource::keepDraft($data);
    }
}
