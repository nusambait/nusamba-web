<?php

namespace App\Filament\Resources\JobPostingResource\Pages;

use App\Filament\Concerns\KeepsHistory;
use App\Filament\Resources\JobPostingResource;
use Filament\Resources\Pages\EditRecord;

class EditJobPosting extends EditRecord
{
    use KeepsHistory;

    protected static string $resource = JobPostingResource::class;

    protected function getHeaderActions(): array
    {
        return [$this->historyAction()];
    }
}
