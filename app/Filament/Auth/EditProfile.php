<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Text::make('Anda wajib mengganti kata sandi sebelum melanjutkan.')
                ->color('danger')->visible(fn () => auth()->user()?->must_change_password),
            $this->getNameFormComponent(),
            TextInput::make('username')->required()->alphaDash()->maxLength(60)->unique(ignoreRecord: true),
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent()->required(fn () => auth()->user()?->must_change_password),
            $this->getPasswordConfirmationFormComponent(),
            $this->getCurrentPasswordFormComponent(),
        ]);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (filled($data['password'] ?? null)) {
            $data['must_change_password'] = false;
        }

        return $data;
    }
}
