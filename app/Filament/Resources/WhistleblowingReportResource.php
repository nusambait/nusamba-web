<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WhistleblowingReportResource\Pages;
use App\Models\WhistleblowingReport;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Reports from the public Whistleblowing System form: admins only, read-only except for the follow-up status. */
class WhistleblowingReportResource extends Resource
{
    protected static ?string $model = WhistleblowingReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shield-exclamation';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'laporan whistleblowing';

    protected static ?string $pluralModelLabel = 'Laporan Whistleblowing';

    public static function getNavigationBadge(): ?string
    {
        return (string) WhistleblowingReport::whereNull('read_at')->count() ?: null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Data Pelaporan')->columns(2)->schema([
                TextInput::make('reported_name')->label('Nama yang dilaporkan')->disabled(),
                TextInput::make('work_unit')->label('Unit kerja / bagian')->disabled(),
                TextInput::make('location')->label('Lokasi')->disabled(),
                TextInput::make('city')->label('Kota')->disabled(),
                TextInput::make('reporter_name')->label('Nama pelapor')->placeholder('Anonim')->disabled(),
                TextInput::make('reporter_phone')->label('No. telepon')->disabled(),
                TextInput::make('reporter_email')->label('E-mail')->disabled(),
                TextInput::make('contact_time')->label('Waktu berkomunikasi')->disabled(),
                TextInput::make('contact_method')->label('Cara berkomunikasi')->disabled(),
                TextInput::make('violation_type')->label('Jenis pelanggaran')->disabled(),
            ]),
            Section::make('Detail Pelanggaran')->columns(2)->schema([
                TextInput::make('certainty')->label('Tingkat kepastian')->disabled(),
                TextInput::make('occurred_when')->label('Waktu kejadian')->disabled(),
                Textarea::make('occurred_where')->label('Tempat kejadian')->disabled(),
                Textarea::make('involved_parties')->label('Pihak yang terlibat')->disabled(),
                Textarea::make('potential_loss')->label('Potensi kerugian')->disabled()->columnSpanFull(),
                TextInput::make('will_recur')->label('Akan berulang')->disabled(),
                TextInput::make('reported_to_superior')->label('Dilaporkan ke atasan')->disabled(),
                TextInput::make('other_witnesses')->label('Ada saksi lain')->disabled(),
                TextInput::make('has_evidence')->label('Ada bukti fisik')->disabled(),
                Textarea::make('additional_info')->label('Informasi tambahan')->disabled()->columnSpanFull(),
            ]),
            Select::make('status')->options(WhistleblowingReport::STATUSES)->required()->native(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('reported_name')->label('Terlapor')->searchable()->weight(fn (WhistleblowingReport $r) => $r->read_at ? null : 'bold'),
            TextColumn::make('violation_type')->label('Pelanggaran'),
            TextColumn::make('reporter_name')->label('Pelapor')->placeholder('Anonim'),
            TextColumn::make('status')->badge()->formatStateUsing(fn (string $state) => WhistleblowingReport::STATUSES[$state] ?? $state),
            TextColumn::make('created_at')->label('Diterima')->dateTime('d M Y H:i')->sortable(),
        ])->recordActions([
            Action::make('buka')->icon('heroicon-o-eye')->url(fn (WhistleblowingReport $r) => static::getUrl('edit', ['record' => $r])),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListWhistleblowingReports::route('/'), 'edit' => Pages\EditWhistleblowingReport::route('/{record}/edit')];
    }
}
