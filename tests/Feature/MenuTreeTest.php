<?php

namespace Tests\Feature;

use App\Filament\Resources\MenuItemResource\Pages\ListMenuItems;
use App\Models\MenuItem;
use Livewire\Livewire;

/** The menu list reads as a tree, each submenu item under its parent. */
class MenuTreeTest extends CmsTestCase
{
    public function test_submenu_items_follow_their_parent(): void
    {
        $this->actingAs($this->admin());
        $parent = MenuItem::where('label', 'Produk & Layanan')->firstOrFail();
        $children = MenuItem::where('parent_id', $parent->id)->orderBy('sort_order')->get();
        $next = MenuItem::whereNull('parent_id')->where('menu_id', $parent->menu_id)
            ->where('sort_order', '>', $parent->sort_order)->orderBy('sort_order')->firstOrFail();

        $this->assertGreaterThan(1, $children->count());

        Livewire::test(ListMenuItems::class)
            ->assertCanSeeTableRecords([$parent, ...$children, $next], inOrder: true)
            ->assertSee('↳ '.$children->first()->label);
    }
}
