<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Berita: authors see their own posts and edit them while they are drafts; everyone else manages all posts. */
class PostPolicy extends ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->accessRole() !== null;
    }

    public function create(User $user): bool
    {
        return $user->accessRole() !== null;
    }

    public function view(User $user, Model $record): bool
    {
        return $this->manages($user) || $this->wrote($user, $record);
    }

    /** "published" with a future date is scheduled: approved already, so closed to its author too. */
    public function update(User $user, Model $record): bool
    {
        return $this->manages($user) || ($this->wrote($user, $record) && $record->status === 'draft');
    }

    public function publish(User $user): bool
    {
        return $this->manages($user);
    }

    private function wrote(User $user, Post $post): bool
    {
        return $user->accessRole() === Role::Author && $post->author_id === $user->id;
    }
}
