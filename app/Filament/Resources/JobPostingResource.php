<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JobPostingResource\Pages;
use App\Models\JobPosting;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class JobPostingResource extends Resource
{
    protected static ?string $model = JobPosting::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static string|\UnitEnum|null $navigationGroup = 'Publikasi & karir';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'lowongan';

    protected static ?string $pluralModelLabel = 'Lowongan';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Posisi')->required()->maxLength(150),
            TextInput::make('location')->label('Lokasi')->required()->maxLength(120),
            TextInput::make('employment_type')->label('Jenis')->required()->default('Full Time')->maxLength(50),
            TextInput::make('quota')->label('Jumlah posisi')->numeric()->minValue(1)->default(1)->required(),
            Textarea::make('description')->label('Deskripsi')->rows(3)->maxLength(2000)->columnSpanFull(),
            TagsInput::make('qualifications')->label('Kualifikasi')->columnSpanFull(),
            DatePicker::make('closes_at')->label('Tutup pada'),
            Toggle::make('is_active')->label('Tampilkan')->default(true)->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort_order')->defaultSort('sort_order')->columns([
            TextColumn::make('title')->label('Posisi')->searchable(),
            TextColumn::make('location')->label('Lokasi'),
            TextColumn::make('applications_count')->counts('applications')->label('Pelamar'),
            TextColumn::make('closes_at')->label('Tutup')->date('d M Y')->placeholder('—'),
            // An inline toggle does not check the policy by itself.
            ToggleColumn::make('is_active')->label('Tampil')->disabled(fn (JobPosting $record) => ! static::canEdit($record)),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListJobPostings::route('/'), 'create' => Pages\CreateJobPosting::route('/create'), 'edit' => Pages\EditJobPosting::route('/{record}/edit')];
    }
}
