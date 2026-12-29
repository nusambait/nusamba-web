<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('cms.admin');

        if (empty($admin['password'])) {
            throw new RuntimeException('ADMIN_PASSWORD is empty. Set it in .env before seeding.');
        }

        // Password is only set on creation: re-seeding must never reset a live admin's password.
        // Use `php artisan cms:create-admin` for resets.
        $user = User::where('email', $admin['email'])->first();

        if ($user) {
            $user->update(['name' => $admin['name'], 'username' => $admin['username']]
                + ($user->role === Role::SuperAdmin->value ? [] : ['role' => Role::Admin->value]));
        } else {
            $user = User::create([
                'name' => $admin['name'],
                'email' => $admin['email'],
                'username' => $admin['username'],
                'password' => $admin['password'],
                'role' => 'admin',
                'must_change_password' => true,
                'email_verified_at' => now(),
            ]);
        }

        $this->command?->info("Admin ready: {$user->username} / {$user->email}");
    }
}
