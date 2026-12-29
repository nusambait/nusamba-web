<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Pesan Masuk: editors read messages (and mark them read or unread); only admins delete them. */
class ContactMessagePolicy extends AdminRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->accessRole()?->readsMessages();
    }

    public function view(User $user, Model $record): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Model $record): bool
    {
        return false;
    }
}
