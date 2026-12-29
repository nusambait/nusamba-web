<?php

namespace App\Filament\Resources;

use App\Enums\Role;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    public static function form(Schema $schema): Schema
    {
        $self = fn (?User $record) => $record?->is(auth()->user());

        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nama')->required()->maxLength(120),
            TextInput::make('username')->required()->alphaDash()->maxLength(60)->unique(ignoreRecord: true),
            TextInput::make('email')->email()->required()->maxLength(190)->unique(ignoreRecord: true),
            // An admin cannot demote or deactivate their own account.
            Select::make('role')->label('Peran')->options(fn () => static::roleOptions())->default(Role::Editor->value)->required()->native(false)->live()
                ->helperText(fn (?string $state) => Role::tryFrom((string) $state)?->getDescription())
                ->disabled($self)->dehydrated(fn (?User $record) => ! $record?->is(auth()->user())),
            TextInput::make('password')->label('Kata sandi baru')->password()->revealable()->rule(Password::min(8))
                ->required(fn (string $operation) => $operation === 'create')->dehydrated(fn (?string $state) => filled($state))
                ->helperText('Pengguna akan diminta menggantinya saat login berikutnya.'),
            Toggle::make('is_active')->label('Aktif')->default(true)->inline(false)->disabled($self)->dehydrated(fn (?User $record) => ! $record?->is(auth()->user())),
        ]);
    }

    /** @return array<string, string> */
    private static function roleOptions(): array
    {
        return collect(Role::cases())
            ->reject(fn (Role $role) => $role === Role::SuperAdmin && Gate::denies('assignSuperAdmin', User::class))
            ->mapWithKeys(fn (Role $role) => [$role->value => $role->getLabel()])
            ->all();
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama')->searchable(),
            TextColumn::make('username')->searchable(),
            TextColumn::make('email')->searchable(),
            TextColumn::make('role')->label('Peran')->badge()
                ->formatStateUsing(fn (string $state) => Role::tryFrom($state)?->getLabel() ?? $state)
                ->color(fn (string $state) => Role::tryFrom($state)?->getColor() ?? 'gray'),
            IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])->recordActions([
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListUsers::route('/'), 'create' => Pages\CreateUser::route('/create'), 'edit' => Pages\EditUser::route('/{record}/edit')];
    }
}
