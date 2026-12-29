<?php

namespace App\Policies;

use App\Models\BlockDefinition;
use App\Models\Section;
use App\Models\User;
use App\Policies\Concerns\DeniesUnusedAbilities;
use Illuminate\Support\Facades\Gate;

/**
 * Developers and admins write blocks; only admins publish them.
 * Only unused developer blocks can be deleted.
 */
class BlockDefinitionPolicy
{
    use DeniesUnusedAbilities;

    public function viewAny(User $user): bool
    {
        return Gate::forUser($user)->allows('manage-blocks');
    }

    public function view(User $user, BlockDefinition $block): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, BlockDefinition $block): bool
    {
        return $this->viewAny($user);
    }

    public function publish(User $user, BlockDefinition $block): bool
    {
        return $user->isAdmin() && $block->is_custom;
    }

    public function delete(User $user, BlockDefinition $block): bool
    {
        return $this->publish($user, $block) && ! Section::where('block_definition_id', $block->id)->exists();
    }
}
