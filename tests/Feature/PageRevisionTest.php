<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PageRevision;
use Database\Seeders\BlockRegistrySeeder;

class PageRevisionTest extends CmsTestCase
{
    public function test_page_revision_captures_page_and_sections(): void
    {
        $this->seed(BlockRegistrySeeder::class);
        $page = Page::where('slug', '/')->firstOrFail();

        $revision = $page->createRevision($this->admin()->id, 'Before publish');

        $this->assertInstanceOf(PageRevision::class, $revision);
        $this->assertSame('/', $revision->page_snapshot['slug']);
        $this->assertNotEmpty($revision->sections_snapshot);
    }

    public function test_page_revision_is_ordered_newest_first(): void
    {
        $page = Page::where('slug', '/')->firstOrFail();

        $first = $page->createRevision(null, 'First');
        $second = $page->createRevision(null, 'Second');

        $this->assertSame($second->id, $page->revisions()->first()->id);
        $this->assertSame($first->id, $page->revisions()->reorder()->orderBy('id')->first()->id);
    }
}
