<?php

namespace Tests\Feature;

use App\Filament\Resources\DocumentGroupResource\Pages\EditDocumentGroup;
use App\Filament\Resources\JobPostingResource\Pages\EditJobPosting;
use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\PostResource\Pages\EditPost;
use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentGroup;
use App\Models\JobPosting;
use App\Models\Post;
use App\Models\Revision;
use App\Models\User;
use Livewire\Livewire;

/** The last 25 versions per content item, and restoring one. */
class RevisionTest extends CmsTestCase
{
    public function test_first_edit_keeps_the_original_and_restoring_brings_content_back_but_not_status(): void
    {
        $this->actingAs($this->editor());
        [$a, $b] = [Category::create(['name' => 'A', 'slug' => 'a']), Category::create(['name' => 'B', 'slug' => 'b'])];
        $post = Post::create(['title' => 'Asli', 'slug' => 'asli', 'body' => '<p>Isi asli</p>', 'status' => 'draft']);
        $post->categories()->sync([$a->id]);
        $this->assertSame(0, $post->revisions()->count());

        Livewire::test(EditPost::class, ['record' => $post->id])
            ->fillForm(['title' => 'Baru', 'slug' => 'baru', 'body' => '<p>Isi baru</p>', 'status' => 'published', 'categories' => [$b->id]])
            ->call('save')->assertHasNoFormErrors();
        [$now, $first] = $post->revisions()->get()->all();
        $this->assertSame(['Baru', 'Ed'], [$now->snapshot['title'], $now->creator->name]);
        $this->assertSame(['Asli', 'Versi awal'], [$first->snapshot['title'], $first->label]);

        Livewire::test(EditPost::class, ['record' => $post->id])
            ->callAction('riwayat', ['revision' => $first->id])->assertHasNoActionErrors();

        $post->refresh();
        $this->assertSame(['Asli', '<p>Isi asli</p>', [$a->id]], [$post->title, $post->body, $post->categories->pluck('id')->all()]);
        $this->assertSame(['published', 'baru'], [$post->status, $post->slug]);
        // The version that was replaced is still there.
        $this->assertSame(['Asli', 'Baru', 'Asli'], $post->revisions()->get()->pluck('snapshot.title')->all());
        $this->assertStringStartsWith('Dipulihkan dari versi', $post->revisions()->first()->label);
    }

    public function test_only_the_last_25_versions_stay_and_saving_without_changes_adds_none(): void
    {
        $this->actingAs($this->editor());
        $post = Post::firstOrFail();
        $other = Post::latest('id')->firstOrFail();
        $other->recordRevision();

        foreach (range(1, 30) as $i) {
            $post->update(['title' => "Judul {$i}"]);
            $post->recordRevision();
            $post->recordRevision();
        }

        $titles = $post->revisions()->get()->pluck('snapshot.title');
        $this->assertCount(25, $titles);
        $this->assertSame(['Judul 30', 'Judul 6'], [$titles->first(), $titles->last()]);
        $this->assertSame(1, $other->revisions()->count());
    }

    public function test_a_version_of_another_record_cannot_be_restored(): void
    {
        $this->actingAs($this->editor());
        [$post, $other] = Post::query()->limit(2)->get()->all();
        $title = $post->title;
        foreach ([$post, $other] as $p) {
            $p->recordRevision();
            $p->update(['excerpt' => 'Berubah']);
            $p->recordRevision();
        }

        Livewire::test(EditPost::class, ['record' => $post->id])
            ->callAction('riwayat', ['revision' => $other->revisions()->get()->last()->id])->assertHasActionErrors(['revision']);
        $this->assertSame([$title, 'Berubah'], [$post->fresh()->title, $post->fresh()->excerpt]);
    }

    public function test_author_restoring_an_old_version_does_not_publish(): void
    {
        $author = User::create(['name' => 'Penulis', 'username' => 'penulis', 'email' => 'penulis@example.com', 'password' => 'Secret!2026', 'role' => 'author']);
        $this->actingAs($author);
        Livewire::test(CreatePost::class)->fillForm(['title' => 'Satu', 'slug' => 'satu'])->call('create')->assertHasNoFormErrors();
        $post = Post::where('slug', 'satu')->firstOrFail();
        $post->update(['title' => 'Dua']);
        $post->recordRevision();

        Livewire::test(EditPost::class, ['record' => $post->id])->callAction('riwayat', ['revision' => $post->revisions()->get()->last()->id]);
        $this->assertSame(['Satu', 'draft', null], [$post->fresh()->title, $post->fresh()->status, $post->fresh()->published_at]);
    }

    public function test_document_group_restores_changed_and_deleted_documents(): void
    {
        $this->actingAs($this->editor());
        $group = DocumentGroup::has('documents', '>=', 2)->firstOrFail();
        $before = $group->snapshot();
        $group->keepFirstRevision();
        [$changed, $deleted] = $group->documents()->limit(2)->get()->all();
        $changed->update(['title' => 'Diganti']);
        $deleted->delete();
        $group->documents()->create(['title' => 'Tambahan', 'sort_order' => 99]);
        $group->recordRevision();

        Livewire::test(EditDocumentGroup::class, ['record' => $group->id])
            ->callAction('riwayat', ['revision' => $group->revisions()->get()->last()->id])->assertHasNoActionErrors();

        $titles = fn (array $snapshot) => collect($snapshot['documents'])->sortBy('sort_order')->pluck('title')->all();
        $this->assertSame($titles($before), $titles($group->fresh()->snapshot()));
        $this->assertNull(Document::where('title', 'Tambahan')->first());
    }

    public function test_job_posting_restores_content_but_stays_hidden(): void
    {
        $this->actingAs($this->editor());
        $job = JobPosting::create(['title' => 'Teller', 'location' => 'Kendal', 'closes_at' => '2027-02-01', 'qualifications' => ['SMA']]);
        Livewire::test(EditJobPosting::class, ['record' => $job->id])
            ->fillForm(['title' => 'Kasir', 'closes_at' => '2027-03-01', 'is_active' => false])->call('save')->assertHasNoFormErrors();

        Livewire::test(EditJobPosting::class, ['record' => $job->id])
            ->callAction('riwayat', ['revision' => $job->revisions()->get()->last()->id])->assertHasNoActionErrors();
        $job->refresh();
        $this->assertSame(['Teller', '2027-02-01', ['SMA'], false], [$job->title, $job->closes_at->toDateString(), $job->qualifications, $job->is_active]);
    }

    public function test_deleting_content_deletes_its_versions(): void
    {
        $post = Post::firstOrFail();
        $post->recordRevision();
        $post->delete();

        $this->assertSame(0, Revision::count());
    }
}
