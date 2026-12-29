<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\SectionForm;
use App\Filament\Resources\MenuItemResource\Pages;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bars-3';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'item menu';

    protected static ?string $pluralModelLabel = 'Menu';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('menu_id')->label('Menu')->options(fn () => Menu::pluck('name', 'id'))->required()->native(false)->live(),
            Select::make('parent_id')->label('Induk (submenu)')->native(false)->placeholder('Tanpa induk')
                ->options(fn (Get $get, ?MenuItem $record) => MenuItem::where('menu_id', $get('menu_id'))->whereNull('parent_id')->whereKeyNot($record?->id ?? 0)->pluck('label', 'id')),
            TextInput::make('label')->required()->maxLength(80),
            Select::make('page_id')->label('Halaman tujuan')->searchable()->native(false)->options(fn () => Page::orderBy('title')->pluck('title', 'id')),
            TextInput::make('url')->label('Atau URL khusus')->maxLength(500)->rule('regex:'.SectionForm::SAFE_URL)->validationMessages(['regex' => SectionForm::SAFE_URL_MESSAGE]),
            TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
            Toggle::make('is_active')->label('Tampilkan')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        // Shown as a tree per menu: each submenu item right under its parent, marked with ↳.
        return $table->reorderable('sort_order')->paginated(false)
            ->defaultSort(fn (Builder $query) => $query->orderBy('menu_id')
                ->orderByRaw('COALESCE((SELECT p.sort_order FROM menu_items p WHERE p.id = menu_items.parent_id), menu_items.sort_order)')
                ->orderByRaw('COALESCE(menu_items.parent_id, menu_items.id)')
                ->orderByRaw('menu_items.parent_id IS NOT NULL')
                ->orderBy('sort_order'))
            ->modifyQueryUsing(fn ($query) => $query->with('parent', 'page'))
            ->columns([
                TextColumn::make('menu.name')->label('Menu'),
                TextColumn::make('parent.label')->label('Induk')->placeholder('—'),
                TextColumn::make('label')->searchable()
                    ->formatStateUsing(fn (string $state, MenuItem $record) => $record->parent_id ? '↳ '.$state : $state),
                TextColumn::make('tujuan')->state(fn (MenuItem $r) => $r->targetPath() ?? '(induk)')->color('gray'),
                // An inline toggle does not check the policy by itself.
                ToggleColumn::make('is_active')->label('Tampil')->disabled(fn (MenuItem $record) => ! static::canEdit($record)),
            ])
            ->filters([SelectFilter::make('menu_id')->label('Menu')->options(fn () => Menu::pluck('name', 'id'))])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListMenuItems::route('/'), 'create' => Pages\CreateMenuItem::route('/create'), 'edit' => Pages\EditMenuItem::route('/{record}/edit')];
    }
}
