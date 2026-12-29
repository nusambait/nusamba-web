<?php

namespace App\Filament\Resources\JobPostingResource\Pages;

use App\Filament\Concerns\StartsHistory;
use App\Filament\Resources\JobPostingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJobPosting extends CreateRecord
{
    use StartsHistory;

    protected static string $resource = JobPostingResource::class;
}
