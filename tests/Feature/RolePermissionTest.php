<?php

namespace Tests\Feature;

use App\Filament\Resources\BlockDefinitions\BlockDefinitionResource;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class RolePermissionTest extends CmsTestCase
{
    public function test_role_permissions_are_enforced_for_admin_editor_and_developer(): void
    {
        $admin = $this->admin();
        $editor = $this->editor();
        $developer = User::create([
            'name' => 'Developer',
            'username' => 'developer',
            'email' => 'developer@example.com',
            'password' => 'Secret!2026',
            'role' => 'developer',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->assertTrue(Gate::forUser($admin)->allows('manage-system'));
        $this->assertFalse(Gate::forUser($editor)->allows('manage-system'));
        $this->assertTrue(Gate::forUser($admin)->allows('manage-blocks'));
        $this->assertTrue(Gate::forUser($developer)->allows('manage-blocks'));
        $this->assertFalse(Gate::forUser($editor)->allows('manage-blocks'));
    }

    public function test_block_library_resource_is_accessible_to_admin_and_developer_only(): void
    {
        $admin = $this->admin();
        $developer = User::create([
            'name' => 'Developer',
            'username' => 'developer',
            'email' => 'developer@example.com',
            'password' => 'Secret!2026',
            'role' => 'developer',
            'is_active' => true,
            'must_change_password' => false,
        ]);
        $editor = $this->editor();

        $this->actingAs($admin)->get('/admin/block-definitions')->assertOk();
        $this->actingAs($developer);
        $this->assertTrue(BlockDefinitionResource::canAccess());
        $this->actingAs($editor);
        $this->assertFalse(BlockDefinitionResource::canAccess());
    }
}
