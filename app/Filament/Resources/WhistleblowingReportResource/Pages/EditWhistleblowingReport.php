<?php

namespace App\Filament\Resources\WhistleblowingReportResource\Pages;

use App\Filament\Resources\WhistleblowingReportResource;
use Filament\Resources\Pages\EditRecord;

class EditWhistleblowingReport extends EditRecord
{
    protected static string $resource = WhistleblowingReportResource::class;

    protected function afterFill(): void
    {
        $this->record->read_at ?? $this->record->update(['read_at' => now()]);
    }
}
