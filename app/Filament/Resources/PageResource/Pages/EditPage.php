<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

/** Page settings: title, address, shown or hidden, SEO. The content is edited in EditPageContent. */
class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected static ?string $title = 'Pengaturan halaman';

    protected static ?string $breadcrumb = 'Pengaturan';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('isi')->label('Ubah isi')->icon('heroicon-o-pencil-square')
                ->url(fn (Page $record) => PageResource::getUrl('isi', ['record' => $record])),
            PageResource::previewAction(),
        ];
    }
}
