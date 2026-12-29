<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use App\Policies\Concerns\DeniesUnusedAbilities;
use Illuminate\Support\Facades\Gate;

/** Pengguna: see the "manage-users" gate. A super admin's account is only touched by a super admin. */
class UserPolicy
{
    use DeniesUnusedAbilities;

    public function viewAny(User $user): bool
    {
        return Gate::forUser($user)->allows('manage-users');
    }

    public function view(User $user, User $record): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, User $record): bool
    {
        return $this->viewAny($user)
            && ($record->role !== Role::SuperAdmin->value || $this->assignSuperAdmin($user));
    }

    public function delete(User $user, User $record): bool
    {
        return $this->update($user, $record) && ! $record->is($user) && ! $record->isLastSuperAdmin();
    }

    /** Admins who stand in while there is no super admin cannot appoint one; that is `cms:role` on the server. */
    public function assignSuperAdmin(User $user): bool
    {
        return $user->accessRole() === Role::SuperAdmin;
    }
}
