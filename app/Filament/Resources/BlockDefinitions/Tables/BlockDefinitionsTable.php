<?php

namespace App\Filament\Resources\BlockDefinitions\Tables;

use App\Models\BlockDefinition;
use App\Support\FieldLabels;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BlockDefinitionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable()
                    ->formatStateUsing(fn (string $state, BlockDefinition $record) => $record->is_custom ? $state : FieldLabels::section($record->key, $state)),
                TextColumn::make('key')->label('Kunci blok')->searchable()->color('gray'),
                TextColumn::make('category')->label('Kategori')->badge()->searchable(),
                TextColumn::make('versions_count')->label('Versi')->counts('versions')->sortable(),
                TextColumn::make('currentVersion.version')->label('Versi aktif')->placeholder('—'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
                // Developer blocks (HTML/CSS written in the CMS) next to blocks defined in code.
                TextColumn::make('is_custom')->label('Jenis')->badge()
                    ->formatStateUsing(fn (bool $state) => $state ? 'Developer' : 'Bawaan')
                    ->color(fn (bool $state) => $state ? 'info' : 'gray'),
                TextColumn::make('draft_state')->label('Draf')->placeholder('—')
                    ->state(fn (BlockDefinition $record) => $record->is_custom && $record->has_draft ? 'Menunggu terbit' : null)
                    ->badge()->color('warning'),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->withExists(['versions as has_draft' => fn (Builder $q) => $q->where('status', 'draft')]))
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
