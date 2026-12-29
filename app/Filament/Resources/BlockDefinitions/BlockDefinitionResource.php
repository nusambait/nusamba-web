<?php

namespace App\Filament\Resources\BlockDefinitions;

use App\Filament\Resources\BlockDefinitions\Pages\CreateBlockDefinition;
use App\Filament\Resources\BlockDefinitions\Pages\EditBlockDefinition;
use App\Filament\Resources\BlockDefinitions\Pages\ListBlockDefinitions;
use App\Filament\Resources\BlockDefinitions\Schemas\BlockDefinitionForm;
use App\Filament\Resources\BlockDefinitions\Tables\BlockDefinitionsTable;
use App\Models\BlockDefinition;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BlockDefinitionResource extends Resource
{
    protected static ?string $model = BlockDefinition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'blok';

    protected static ?string $pluralModelLabel = 'Pustaka Blok';

    // Access, create, edit, publish and delete follow App\Policies\BlockDefinitionPolicy.

    public static function form(Schema $schema): Schema
    {
        return BlockDefinitionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BlockDefinitionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBlockDefinitions::route('/'),
            'create' => CreateBlockDefinition::route('/create'),
            'edit' => EditBlockDefinition::route('/{record}/edit'),
        ];
    }
}
