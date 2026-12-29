<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource\Pages\EditPageContent;
use App\Models\Section;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

abstract class CmsTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['cms.admin.password' => 'Secret!2026']);
        Storage::fake('public');
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    protected function admin(): User
    {
        $user = User::where('role', 'admin')->first();
        $user->update(['must_change_password' => false]);

        return $user;
    }

    /** The visual editor with this block's form open. Changes reach the site after callAction('publish'). */
    protected function editBlock(Section $section): Testable
    {
        return Livewire::test(EditPageContent::class, ['record' => $section->page_id])->call('select', $section->key)
            ->assertSet('selected', $section->key);
    }

    protected function editor(): User
    {
        return User::create(['name' => 'Ed', 'username' => 'ed', 'email' => 'ed@example.com', 'password' => 'Secret!2026', 'role' => 'editor']);
    }
}
