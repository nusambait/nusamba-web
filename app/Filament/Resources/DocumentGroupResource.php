<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentGroupResource\Pages;
use App\Models\DocumentGroup;
use App\Models\Page;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DocumentGroupResource extends Resource
{
    protected static ?string $model = DocumentGroup::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-folder-open';

    protected static string|\UnitEnum|null $navigationGroup = 'Publikasi & karir';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'kelompok dokumen';

    protected static ?string $pluralModelLabel = 'Publikasi';

    private static function pages(): array
    {
        return Page::where('slug', 'like', 'publikasi/%')->orderBy('title')->pluck('title', 'id')->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Select::make('page_id')->label('Halaman')->options(fn () => static::pages())->required()->native(false),
            TextInput::make('title')->label('Judul kelompok (periode/kategori)')->required()->maxLength(160),
            Repeater::make('documents')->label('Dokumen')->relationship()->orderColumn('sort_order')->collapsible()->columns(2)
                ->addActionLabel('Tambah dokumen')
                ->schema([
                    TextInput::make('title')->label('Judul')->required()->maxLength(190),
                    Toggle::make('is_active')->label('Tampilkan')->default(true)->inline(false),
                    Textarea::make('description')->label('Keterangan')->rows(2)->maxLength(500),
                    FileUpload::make('file_path')->label('File PDF')->disk('public')->directory('documents')->visibility('public')
                        ->acceptedFileTypes(['application/pdf'])->maxSize(config('cms.upload.document_max_kb'))->downloadable()
                        ->helperText('Tanpa file, situs menampilkan "Segera tersedia".'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort_order')->defaultSort('sort_order')->columns([
            TextColumn::make('page.title')->label('Halaman')->sortable(),
            TextColumn::make('title')->label('Kelompok')->searchable(),
            TextColumn::make('documents_count')->counts('documents')->label('Dokumen'),
        ])->filters([
            SelectFilter::make('page_id')->label('Halaman')->options(fn () => static::pages()),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListDocumentGroups::route('/'), 'create' => Pages\CreateDocumentGroup::route('/create'), 'edit' => Pages\EditDocumentGroup::route('/{record}/edit')];
    }
}
