<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Template;
use App\Models\Theme;
use App\Support\BlockRenderer;
use App\Support\TemplateResolver;

class DynamicRenderingTest extends CmsTestCase
{
    public function test_default_layout_resolves_without_visual_change(): void
    {
        $page = Page::where('slug', '/')->firstOrFail();
        $layout = (new TemplateResolver)->layoutFor($page);

        $this->assertSame('layouts.app', $layout);
        $this->get('/')->assertOk();
    }

    public function test_existing_section_resolves_through_the_block_renderer(): void
    {
        $section = Page::where('slug', '/')->firstOrFail()->sections()->firstOrFail();
        $view = (new BlockRenderer)->viewFor($section);

        $this->assertSame($section->view, $view);
        $this->assertTrue(view()->exists($view));
    }

    public function test_theme_and_template_records_can_be_created(): void
    {
        $theme = Theme::updateOrCreate([
            'key' => 'default',
        ], [
            'name' => 'Default',
            'settings_json' => ['preserve_existing_styles' => true],
            'is_active' => true,
            'is_default' => true,
        ]);
        $template = Template::updateOrCreate([
            'key' => 'default',
        ], [
            'name' => 'Default',
            'layout_view' => 'layouts.app',
            'settings_json' => [],
            'is_active' => true,
        ]);

        $this->assertTrue($theme->is_default);
        $this->assertSame('layouts.app', $template->layout_view);
    }
}
