<?php

namespace App\Models;

use App\Enums\Role;
use App\Models\Concerns\TracksCmsChanges;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TracksCmsChanges;

    protected $fillable = ['name', 'username', 'email', 'password', 'role', 'must_change_password', 'is_active', 'email_verified_at'];

    protected $attributes = ['role' => 'editor', 'is_active' => true, 'must_change_password' => false];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /** The role this account may use now: null when it is deactivated or its role is unknown. */
    public function accessRole(): ?Role
    {
        return $this->is_active ? Role::tryFrom((string) $this->role) : null;
    }

    /** Admin or super admin. */
    public function isAdmin(): bool
    {
        return (bool) $this->accessRole()?->managesSite();
    }

    public function scopeActiveSuperAdmins(Builder $query): void
    {
        $query->where('role', Role::SuperAdmin->value)->where('is_active', true);
    }

    public function isLastSuperAdmin(): bool
    {
        return $this->accessRole() === Role::SuperAdmin
            && ! static::query()->activeSuperAdmins()->whereKeyNot($this->getKey())->exists();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->accessRole() !== null;
    }
}
