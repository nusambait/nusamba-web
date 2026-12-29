<?php

namespace App\Filament\Resources\WhistleblowingReportResource\Pages;

use App\Filament\Resources\WhistleblowingReportResource;
use Filament\Resources\Pages\ListRecords;

class ListWhistleblowingReports extends ListRecords
{
    protected static string $resource = WhistleblowingReportResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
