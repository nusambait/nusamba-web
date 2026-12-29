<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Pages are hidden with "Tampil di situs", never deleted in the admin. */
class PagePolicy extends ContentPolicy
{
    public function delete(User $user, Model $record): bool
    {
        return false;
    }
}
