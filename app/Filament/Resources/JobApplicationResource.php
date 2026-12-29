<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JobApplicationResource\Pages;
use App\Models\JobApplication;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class JobApplicationResource extends Resource
{
    protected static ?string $model = JobApplication::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static string|\UnitEnum|null $navigationGroup = 'Publikasi & karir';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'lamaran';

    protected static ?string $pluralModelLabel = 'Lamaran';

    public static function getNavigationBadge(): ?string
    {
        return (string) JobApplication::whereNull('read_at')->count() ?: null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('position_title')->label('Posisi')->disabled(),
            TextInput::make('full_name')->label('Nama')->disabled(),
            TextInput::make('email')->disabled(),
            TextInput::make('phone')->label('Telepon')->disabled(),
            TextInput::make('birth_info')->label('Tempat, tanggal lahir')->disabled(),
            TextInput::make('location')->label('Lokasi')->disabled(),
            TextInput::make('education')->label('Pendidikan')->disabled(),
            TextInput::make('experience')->label('Pengalaman')->disabled(),
            Textarea::make('about')->label('Deskripsi diri')->disabled()->columnSpanFull(),
            Text::make(fn (?JobApplication $record) => new HtmlString(collect($record?->documents ?? [])->map(fn ($path, $i) => '<a class="underline" href="'.e(route('applications.document', [$record, $i])).'">Unduh dokumen '.($i + 1).'</a>')->join(' &middot; ') ?: 'Tidak ada dokumen.'))->columnSpanFull(),
            Select::make('status')->options(['baru' => 'Baru', 'diproses' => 'Diproses', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'])->required()->native(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('full_name')->label('Nama')->searchable()->weight(fn (JobApplication $r) => $r->read_at ? null : 'bold'),
            TextColumn::make('position_title')->label('Posisi')->searchable(),
            TextColumn::make('status')->badge(),
            TextColumn::make('created_at')->label('Diterima')->dateTime('d M Y H:i')->sortable(),
        ])->recordActions([
            Action::make('buka')->icon('heroicon-o-eye')->url(fn (JobApplication $r) => static::getUrl('edit', ['record' => $r])),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListJobApplications::route('/'), 'edit' => Pages\EditJobApplication::route('/{record}/edit')];
    }
}
