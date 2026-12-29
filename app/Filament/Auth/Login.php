<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use SensitiveParameter;

class Login extends BaseLogin
{
    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')->label('Username atau Email')->required()->autofocus()->autocomplete('username');
    }

    protected function getCredentialsFromFormData(#[SensitiveParameter] array $data): array
    {
        $field = filter_var($data['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        return [$field => $data['email'], 'password' => $data['password']];
    }
}
