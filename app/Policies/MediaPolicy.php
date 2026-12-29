<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Media: every role browses and uploads; authors do not change or delete what is there. */
class MediaPolicy extends ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->accessRole() !== null;
    }

    public function view(User $user, Model $record): bool
    {
        return $user->accessRole() !== null;
    }

    public function create(User $user): bool
    {
        return $user->accessRole() !== null;
    }
}
