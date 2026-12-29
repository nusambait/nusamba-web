<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\DeniesUnusedAbilities;
use Illuminate\Database\Eloquent\Model;

/** Content everyone but authors manages. Models that use it as is are listed in AppServiceProvider. */
class ContentPolicy
{
    use DeniesUnusedAbilities;

    public function viewAny(User $user): bool
    {
        return $this->manages($user);
    }

    public function view(User $user, Model $record): bool
    {
        return $this->manages($user);
    }

    public function create(User $user): bool
    {
        return $this->manages($user);
    }

    public function update(User $user, Model $record): bool
    {
        return $this->manages($user);
    }

    public function delete(User $user, Model $record): bool
    {
        return $this->manages($user);
    }

    public function reorder(User $user): bool
    {
        return $this->manages($user);
    }

    protected function manages(User $user): bool
    {
        return (bool) $user->accessRole()?->managesContent();
    }
}
