<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-envelope';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'pesan';

    protected static ?string $pluralModelLabel = 'Pesan Masuk';

    public static function getNavigationBadge(): ?string
    {
        return (string) ContactMessage::whereNull('read_at')->count() ?: null;
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('name')->label('Nama')->searchable()->weight(fn (ContactMessage $r) => $r->read_at ? null : 'bold'),
            TextColumn::make('email')->searchable(),
            TextColumn::make('message')->label('Pesan')->limit(60)->wrap(),
            TextColumn::make('created_at')->label('Diterima')->dateTime('d M Y H:i')->sortable(),
        ])->recordActions([
            Action::make('baca')->authorize('view')->icon('heroicon-o-eye')->modalSubmitAction(false)->modalCancelActionLabel('Tutup')
                ->modalHeading(fn (ContactMessage $r) => "Pesan dari {$r->name}")
                ->modalDescription(fn (ContactMessage $r) => "{$r->email}\n\n{$r->message}")
                ->mountUsing(fn (ContactMessage $r) => $r->read_at ?? $r->update(['read_at' => now()])),
            Action::make('tandai')->authorize('view')->label(fn (ContactMessage $r) => $r->read_at ? 'Tandai belum dibaca' : 'Tandai dibaca')
                ->action(fn (ContactMessage $r) => $r->update(['read_at' => $r->read_at ? null : now()])),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListContactMessages::route('/')];
    }
}
