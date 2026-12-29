<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;

class SetRole extends Command
{
    protected $signature = 'cms:role {username : Username or email} {role : super_admin, admin, developer, editor or author}';

    protected $description = 'Give an existing user a role; appoints the first super admin';

    public function handle(): int
    {
        $login = $this->argument('username');
        $user = User::query()->where('username', $login)->orWhere('email', $login)->first();
        $role = Role::tryFrom($this->argument('role'));

        if (! $user) {
            $this->error("Pengguna \"{$login}\" tidak ditemukan.");

            return self::FAILURE;
        }

        if (! $role) {
            $this->error('Peran tidak dikenal. Pilih: '.implode(', ', array_column(Role::cases(), 'value')).'.');

            return self::FAILURE;
        }

        if ($role !== Role::SuperAdmin && $user->isLastSuperAdmin()) {
            $this->error('Ini super admin aktif terakhir. Tunjuk super admin lain dulu.');

            return self::FAILURE;
        }

        $user->update(['role' => $role->value]);
        $this->info("{$user->username} sekarang {$role->getLabel()}.");

        if (! $user->is_active) {
            $this->warn('Akun ini nonaktif, jadi belum bisa masuk.');
        }

        return self::SUCCESS;
    }
}
