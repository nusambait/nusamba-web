<?php

namespace Tests\Feature;

use App\Models\BlockDefinition;
use App\Models\Page;
use App\Support\BlockRegistry;
use App\Support\BlockStyle;
use App\Support\CssScoper;

/** Sections carry their own scoped styles, so a block keeps its look on another page. */
class BlockStyleTest extends CmsTestCase
{
    public function test_scoping_adds_a_zero_specificity_condition_before_pseudo_elements(): void
    {
        $this->assertSame(
            '.cms-section-1:where([data-style="kontak-s1"], [data-style="kontak-s1"] *) .cms-image-1',
            CssScoper::scopePart('.cms-section-1 .cms-image-1', ['kontak-s1']),
        );
        $this->assertSame(
            '.cms-btn-2:hover:where([data-style="a-s1"], [data-style="a-s1"] *)::before',
            CssScoper::scopePart('.cms-btn-2:hover::before', ['a-s1']),
        );
        $this->assertSame(['a', '.b:is(.c, .d) > e'], CssScoper::splitList('a, .b:is(.c, .d) > e'));
        $this->assertSame(['x', 'y'], CssScoper::classesOf('.x.y:not(.z)'));

        $css = "@media (max-width: 767px) {\n.a .b {color: red;}\n}\n.c {margin: 0;}";
        $written = CssScoper::write(CssScoper::parse($css), fn (string $part) => $part === '.c' ? null : $part);
        $this->assertStringContainsString("@media (max-width: 767px) {\n  .a .b {color: red;}\n}", $written);
        $this->assertStringNotContainsString('.c {', $written);
    }

    public function test_mark_tags_only_the_root_section_once(): void
    {
        [$html, $key] = BlockStyle::mark('<section class="cms-clearfix cms-section-2" id="block-2"><div class="cms-section-3"></div></section>', 'kontak');
        $this->assertSame('kontak-s2', $key);
        $this->assertSame('<section data-style="kontak-s2" class="cms-clearfix cms-section-2" id="block-2"><div class="cms-section-3"></div></section>', $html);

        $this->assertSame([$html, null], BlockStyle::mark($html, 'kontak'), 'already marked');
        $this->assertSame(['<div class="x"></div>', null], BlockStyle::mark('<div class="x"></div>', 'kontak'));
        $this->assertSame(['<section class="cms-section-1"></section>', null], BlockStyle::mark('<section class="cms-section-1"></section>', null));
    }

    public function test_pages_mark_their_sections_and_use_the_scoped_stylesheet(): void
    {
        $html = $this->get('/kontak')->assertOk()->getContent();

        $this->assertStringContainsString('data-style="kontak-s2"', $html);
        $this->assertStringContainsString('css/pages/scoped/KONTAK.css', $html);
        $this->assertStringNotContainsString('css/pages/KONTAK.css', $html);
    }

    public function test_block_added_from_another_page_starts_hidden_and_brings_its_own_styles(): void
    {
        $home = Page::where('slug', '/')->firstOrFail();
        $definition = BlockDefinition::where('key', 'sections.kontak.block-2')->firstOrFail();

        $section = (new BlockRegistry)->createInstance($home, $definition);

        $this->assertFalse($section->is_active);
        $this->assertSame(['style' => 'kontak'], $section->layout_settings);
        $this->assertStringNotContainsString('data-style="kontak-s2"', $this->get('/')->getContent());

        $section->update(['is_active' => true]);
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('data-style="kontak-s2"', $html);
        $page = strpos($html, 'css/pages/scoped/index.css');
        $own = strpos($html, 'css/pages/scoped/kontak/kontak-s2.css');
        $site = strpos($html, 'css/site.css');
        $this->assertTrue($page !== false && $own !== false && $site !== false && $page < $own && $own < $site,
            'the block stylesheet sits between the page stylesheet and site.css, like a page stylesheet');
    }

    public function test_only_blocks_that_can_carry_their_styles_are_portable(): void
    {
        $this->assertTrue(BlockStyle::portable('sections.kontak.block-2'));
        $this->assertTrue(BlockStyle::portable('sections.karir.block-7'), 'a @pushOnce before the root does not count');
        $this->assertTrue(BlockStyle::portable('sections.whistleblowing.block-9'), 'an @php block before the root does not count');
        $this->assertFalse(BlockStyle::portable('sections.index.carousel-0900'), 'the carousel root has no cms-section-N class');
        $this->assertFalse(BlockStyle::portable('sections.does-not.exist'));
    }

    public function test_generator_dry_run_lists_every_page_stylesheet(): void
    {
        $this->artisan('cms:scope-css', ['--dry-run' => true])
            ->expectsOutputToContain('KONTAK.css')
            ->expectsOutputToContain('index.css')
            ->assertSuccessful();
    }
}
