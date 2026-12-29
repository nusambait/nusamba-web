<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaResource\Pages;
use App\Models\Media;
use App\Models\MediaFolder;
use App\Support\MediaUsageMap;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'media';

    protected static ?string $pluralModelLabel = 'Media';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // There is no screen to create folders (0 exist), so the field is hidden; values are kept.
            Select::make('media_folder_id')->label('Folder')->native(false)->searchable()
                ->options(fn () => MediaFolder::orderBy('name')->pluck('name', 'id'))->hidden(),
            FileUpload::make('path')->label('File')->disk('public')->directory('media')->visibility('public')->required()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'video/mp4'])
                ->maxSize(config('cms.upload.video_max_kb'))
                ->storeFileNamesIn('name')
                ->visibleOn('create'),
            TextInput::make('title')->label('Judul')->maxLength(190),
            TextInput::make('alt')->label('Teks alternatif')->maxLength(190)->required(fn (string $operation) => $operation === 'create')
                ->helperText('Jelaskan isi gambar dalam satu kalimat pendek, untuk pembaca layar dan SEO. Untuk video, tulis judulnya.'),
            Textarea::make('caption')->label('Caption')->rows(2)->maxLength(500),
            Textarea::make('description')->label('Deskripsi')->rows(3)->maxLength(500),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            ImageColumn::make('preview')->label('')->state(fn (Media $r) => $r->isImage() ? $r->url() : null)->square()->disabledClick()->extraImgAttributes(['alt' => '']),
            TextColumn::make('name')->label('Nama')->searchable()->limit(50)->wrap()
                // File names have no spaces; let them break anywhere so the row actions stay inside the table.
                ->extraAttributes(['style' => 'overflow-wrap:anywhere']),
            TextColumn::make('alt')->label('Alt')->limit(40)->placeholder('Belum diisi'),
            TextColumn::make('dipakai')->label('Dipakai di')
                ->state(fn (Media $r) => count($r->usedIn()) ?: null)
                ->formatStateUsing(fn (int $state) => $state.' tempat')
                ->tooltip(fn (Media $r) => implode('; ', $r->usedIn()) ?: null)
                ->placeholder('Belum dipakai'),
            TextColumn::make('size')->label('Ukuran')->formatStateUsing(fn ($state) => Number::fileSize((int) $state, 1))->sortable(),
        ])->filters([
            Filter::make('tanpa_alt')->label('Tanpa teks alt')
                ->query(fn (Builder $query) => $query->where(fn (Builder $q) => $q->whereNull('alt')->orWhere('alt', ''))),
            Filter::make('belum_dipakai')->label('Belum dipakai')
                ->query(fn (Builder $query) => $query->whereNotIn('id', array_keys(MediaUsageMap::all()))->whereDoesntHave('usages')),
        ])->recordActions([
            EditAction::make(),
            Action::make('hapus')->authorize('delete')->icon('heroicon-o-trash')->color('danger')->requiresConfirmation()
                ->tooltip(fn (Media $r) => $r->isUsed() ? 'Masih dipakai; ganti dulu gambarnya di tempat itu.' : null)
                ->action(function (Media $record) {
                    if ($record->isUsed()) {
                        $places = $record->usedIn();
                        Notification::make()->danger()->title('Media masih dipakai dan tidak bisa dihapus.')
                            ->body($places ? 'Dipakai di: '.implode('; ', array_slice($places, 0, 5)).(count($places) > 5 ? '; …' : '') : null)
                            ->send();

                        return;
                    }

                    $record->delete();
                    Notification::make()->success()->title('Media dihapus.')->send();
                }),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListMedia::route('/'), 'create' => Pages\CreateMedia::route('/create'), 'edit' => Pages\EditMedia::route('/{record}/edit')];
    }
}
