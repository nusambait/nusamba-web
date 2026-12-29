<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\DeniesUnusedAbilities;
use Illuminate\Database\Eloquent\Model;

/** Personal data sent through the site forms (applications, whistleblowing reports): admins only, never created here. */
class AdminRecordPolicy
{
    use DeniesUnusedAbilities;

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Model $record): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Model $record): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->isAdmin();
    }
}
