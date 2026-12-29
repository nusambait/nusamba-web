<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'cms:create-admin';

    protected $description = 'Create an admin, or reset an existing admin found by email';

    public function handle(): int
    {
        $username = text('Username', required: true);
        $email = text('Email', required: true, validate: fn ($v) => filter_var($v, FILTER_VALIDATE_EMAIL) ? null : 'Email tidak valid.');
        $password = password('Password', required: true, validate: fn ($v) => strlen($v) < 8 ? 'Minimal 8 karakter.' : null);

        if (password('Confirm password', required: true) !== $password) {
            $this->error('Passwords do not match.');

            return self::FAILURE;
        }

        // Resetting a super admin's password must not take the role away.
        $role = User::query()->where('email', $email)->value('role') === Role::SuperAdmin->value ? Role::SuperAdmin : Role::Admin;

        User::updateOrCreate(['email' => $email], [
            'name' => $username, 'username' => $username, 'password' => $password,
            'role' => $role->value, 'is_active' => true, 'must_change_password' => false, 'email_verified_at' => now(),
        ]);

        $this->info("Admin ready: {$username} / {$email}");

        return self::SUCCESS;
    }
}
