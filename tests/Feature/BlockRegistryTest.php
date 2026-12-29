<?php

namespace Tests\Feature;

use App\Models\BlockDefinition;
use App\Models\BlockVersion;
use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use App\Support\BlockRegistry;
use Database\Seeders\BlockRegistrySeeder;

class BlockRegistryTest extends CmsTestCase
{
    public function test_existing_sections_are_registered_as_block_instances(): void
    {
        $this->seed(BlockRegistrySeeder::class);

        $sections = Section::query()->with(['blockDefinition', 'blockVersion'])->get();

        $this->assertFalse($sections->isEmpty());
        $this->assertTrue($sections->every(
            fn (Section $section) => $section->blockDefinition !== null
                && $section->blockVersion !== null
                && $section->block_key === $section->view
                && $section->schema_version === '1.0.0'
        ));
    }

    public function test_block_registry_sync_is_idempotent(): void
    {
        $this->seed(BlockRegistrySeeder::class);
        $definitions = BlockDefinition::count();
        $versions = BlockVersion::count();

        $this->seed(BlockRegistrySeeder::class);

        $this->assertSame($definitions, BlockDefinition::count());
        $this->assertSame($versions, BlockVersion::count());
    }

    public function test_registry_resolves_the_current_version_for_a_section(): void
    {
        $this->seed(BlockRegistrySeeder::class);
        $section = Section::query()->firstOrFail();

        $resolved = (new BlockRegistry)->resolve($section);

        $this->assertInstanceOf(BlockVersion::class, $resolved);
        $this->assertTrue($resolved->is_current);
        $this->assertSame('1.0.0', $resolved->version);
        $this->assertSame($section->view, $resolved->view);
    }

    public function test_layout_settings_are_cast_as_an_array(): void
    {
        $this->seed(BlockRegistrySeeder::class);
        $section = Section::query()->firstOrFail();

        $section->update(['layout_settings' => ['spacing' => 'comfortable']]);

        $this->assertSame(['spacing' => 'comfortable'], $section->fresh()->layout_settings);
    }

    public function test_registry_creates_a_new_page_block_instance(): void
    {
        $this->seed(BlockRegistrySeeder::class);
        $page = Page::where('slug', '/')->firstOrFail();
        $definition = BlockDefinition::query()
            ->where('is_active', true)
            ->where('is_custom', false)
            ->where('key', 'not like', 'sections.special.%')
            ->with('currentVersion')
            ->firstOrFail();
        $before = $page->sections()->count();

        $section = (new BlockRegistry)->createInstance($page, $definition);

        $this->assertSame($before + 1, $page->fresh()->sections()->count());
        $this->assertSame($definition->id, $section->block_definition_id);
        $this->assertSame($definition->currentVersion->id, $section->block_version_id);
        $this->assertSame($definition->key, $section->block_key);
        $this->assertSame($definition->currentVersion->version, $section->schema_version);
    }

    public function test_the_editor_duplicates_a_block_with_its_list_items(): void
    {
        $this->seed(BlockRegistrySeeder::class);
        $section = Section::query()->whereHas('items')->first();

        if (! $section) {
            $section = Section::query()->firstOrFail();
            SectionItem::create([
                'section_id' => $section->id,
                'group' => 'test',
                'template' => 0,
                'content' => ['t1' => 'Contoh'],
                'is_active' => true,
                'sort_order' => 0,
            ]);
        }

        $itemCount = $section->items()->count();
        $this->actingAs($this->editor());
        $this->editBlock($section)->call('duplicate', $section->key)->callAction('publish');
        $duplicate = Section::where('page_id', $section->page_id)->where('key', $section->key.'-copy')->firstOrFail();

        $this->assertNotSame($section->key, $duplicate->key);
        $this->assertSame($section->block_definition_id, $duplicate->block_definition_id);
        $this->assertSame($itemCount, $duplicate->items()->count());
    }
}
