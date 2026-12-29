<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Pages\Settings;
use App\Filament\Resources\BlockDefinitions\BlockDefinitionResource;
use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\ContactMessageResource;
use App\Filament\Resources\ContactMessageResource\Pages\ListContactMessages;
use App\Filament\Resources\DocumentGroupResource;
use App\Filament\Resources\JobApplicationResource;
use App\Filament\Resources\JobPostingResource;
use App\Filament\Resources\MediaResource;
use App\Filament\Resources\MenuItemResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\PostResource\Pages\EditPost;
use App\Filament\Resources\PostResource\Pages\ListPosts;
use App\Filament\Resources\UserResource;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Resources\WhistleblowingReportResource;
use App\Filament\Widgets\RecentActivity;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use App\Support\Preview;
use Database\Seeders\AdminUserSeeder;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

/** Who may do what, enforced on the server and not only hidden in the menu. */
class RoleMatrixTest extends CmsTestCase
{
    /** l = list, c = create, u = update, d = delete, for a record someone else made. */
    private const MATRIX = [
        //                                      super    admin   develop. editor   author
        PageResource::class => ['lcu', 'lcu', 'lcu', 'lcu', ''],
        PostResource::class => ['lcud', 'lcud', 'lcud', 'lcud', 'lc'],
        CategoryResource::class => ['lcud', 'lcud', 'lcud', 'lcud', ''],
        MediaResource::class => ['lcud', 'lcud', 'lcud', 'lcud', 'lc'],
        MenuItemResource::class => ['lcud', 'lcud', 'lcud', 'lcud', ''],
        DocumentGroupResource::class => ['lcud', 'lcud', 'lcud', 'lcud', ''],
        JobPostingResource::class => ['lcud', 'lcud', 'lcud', 'lcud', ''],
        ContactMessageResource::class => ['ld', 'ld', '', 'l', ''],
        JobApplicationResource::class => ['lud', 'lud', '', '', ''],
        WhistleblowingReportResource::class => ['lud', 'lud', '', '', ''],
        BlockDefinitionResource::class => ['lcud', 'lcud', 'lcu', '', ''],
        UserResource::class => ['lcud', '', '', '', ''],
    ];

    /** Everything Filament may ask a policy in strict authorization mode. */
    private const ABILITIES = ['viewAny', 'view', 'create', 'update', 'delete', 'deleteAny', 'reorder', 'replicate', 'restore', 'restoreAny', 'forceDelete', 'forceDeleteAny'];

    private function user(string $role, array $attributes = []): User
    {
        static $n = 0;
        $name = $role.(++$n);

        return User::create($attributes + ['name' => $name, 'username' => $name, 'email' => "{$name}@example.com", 'password' => 'Secret!2026', 'role' => $role]);
    }

    private function postBy(?User $author, array $attributes = []): Post
    {
        static $n = 0;
        $n++;

        return Post::create($attributes + ['title' => "Tulisan {$n}", 'slug' => "tulisan-{$n}", 'status' => 'draft', 'author_id' => $author?->id]);
    }

    public function test_every_resource_has_a_complete_policy_and_strict_mode_is_on(): void
    {
        $panel = Filament::getPanel('admin');
        $this->assertTrue($panel->isAuthorizationStrict());
        $this->assertEqualsCanonicalizing(array_keys(self::MATRIX), array_values($panel->getResources()), 'Resource baru perlu baris di matriks peran.');

        foreach ($panel->getResources() as $resource) {
            $policy = Gate::getPolicyFor($resource::getModel());
            $this->assertNotNull($policy, $resource);
            foreach (self::ABILITIES as $ability) {
                $this->assertTrue(method_exists($policy, $ability), $policy::class.'::'.$ability);
            }
        }
    }

    public function test_role_matrix(): void
    {
        $users = array_map(fn (Role $role) => $this->user($role->value), Role::cases());

        foreach (self::MATRIX as $resource => $rights) {
            $record = match ($resource) {
                BlockDefinitionResource::class => (new ($resource::getModel()))->forceFill(['id' => 999999, 'is_custom' => true]),
                PostResource::class => $this->postBy(null),
                UserResource::class => $this->user('editor'),
                default => (new ($resource::getModel()))->forceFill(['id' => 999999]),
            };

            foreach (Role::cases() as $i => $role) {
                $this->actingAs($users[$i]);
                $may = ($resource::canAccess() ? 'l' : '').($resource::canCreate() ? 'c' : '')
                    .($resource::canEdit($record) ? 'u' : '').($resource::canDelete($record) ? 'd' : '');
                $this->assertSame($rights[$i], $may, class_basename($resource).' sebagai '.$role->value);

                foreach (['canDeleteAny', 'canForceDeleteAny', 'canRestoreAny'] as $never) {
                    $this->assertFalse($resource::$never(), "{$resource}::{$never}");
                }
            }
        }

        foreach ([true, true, false, false, false] as $i => $settings) {
            $this->actingAs($users[$i]);
            $this->assertSame($settings, Settings::canAccess(), 'Pengaturan Situs sebagai '.$users[$i]->role);
        }
    }

    public function test_addresses_answer_the_same_as_the_menu(): void
    {
        $this->user('super_admin');

        foreach (Role::cases() as $i => $role) {
            $this->flushSession();
            $this->actingAs($this->user($role->value));
            $this->get('/admin')->assertOk();

            foreach (self::MATRIX as $resource => $rights) {
                $this->get($resource::getUrl('index'))->assertStatus(str_contains($rights[$i], 'l') ? 200 : 403);
            }

            // The visual editor of a page's blocks follows the right to change pages.
            $this->get(PageResource::getUrl('isi', ['record' => Page::firstOrFail()]))->assertStatus(str_contains(self::MATRIX[PageResource::class][$i], 'u') ? 200 : 403);
        }
    }

    public function test_author_menu_and_dashboard_show_only_their_own_work(): void
    {
        $author = $this->user('author');
        $own = $this->postBy($author, ['title' => 'Draf Saya']);
        $other = $this->postBy($this->editor(), ['title' => 'Draf Orang Lain']);
        ActivityLog::create(['user_id' => $author->id, 'action' => 'membuat', 'subject_type' => 'Post', 'subject_id' => $own->id, 'subject_label' => $own->title]);
        ActivityLog::create(['user_id' => $this->admin()->id, 'action' => 'membuat', 'subject_type' => 'Post', 'subject_id' => $other->id, 'subject_label' => $other->title]);

        $this->actingAs($author);
        $labels = collect(Filament::getNavigation())->flatMap(fn ($group) => $group->getItems())->map->getLabel()->values()->all();
        $this->assertSame(['Dasbor', 'Lihat website', 'Berita', 'Media'], $labels);

        Livewire::test(RecentActivity::class)->assertSee('Draf Saya')->assertDontSee('Draf Orang Lain');
        Livewire::test(ListPosts::class)->assertCanSeeTableRecords([$own])->assertCanNotSeeTableRecords([$other]);
        $this->get(PostResource::getUrl('edit', ['record' => $other]))->assertNotFound();
        $this->get(Preview::url($own))->assertOk();
        $this->get(Preview::url($other))->assertForbidden();
        $this->get(Preview::url(Page::where('slug', 'kontak')->firstOrFail()))->assertForbidden();
    }

    public function test_author_cannot_publish_when_creating_even_with_a_forged_form(): void
    {
        $author = $this->user('author');
        $this->actingAs($author);

        Livewire::test(CreatePost::class)
            ->assertFormFieldDisabled('status')
            ->assertFormFieldHidden('published_at')
            ->fillForm(['title' => 'Kabar Baru', 'slug' => 'kabar-baru', 'body' => '<p>Isi</p>'])
            ->set('data.status', 'published')
            ->set('data.published_at', now()->subDay()->toDateTimeString())
            ->set('data.author_id', $this->admin()->id)
            ->call('create')->assertHasNoFormErrors();

        $post = Post::where('slug', 'kabar-baru')->firstOrFail();
        $this->assertSame('draft', $post->status);
        $this->assertNull($post->published_at);
        $this->assertSame($author->id, $post->author_id);
        $this->get('/berita/kabar-baru')->assertNotFound();
    }

    public function test_author_cannot_publish_when_editing_and_keeps_the_date_an_editor_planned(): void
    {
        $author = $this->user('author');
        $post = $this->postBy($author, ['published_at' => '2027-01-05 09:00:00']);

        $this->actingAs($author);
        Livewire::test(EditPost::class, ['record' => $post->id])
            ->fillForm(['title' => 'Judul Baru'])
            ->set('data.status', 'published')
            ->set('data.published_at', '2026-01-01 00:00:00')
            ->call('save')->assertHasNoFormErrors();

        $post->refresh();
        $this->assertSame('Judul Baru', $post->title);
        $this->assertSame('draft', $post->status);
        $this->assertSame('2027-01-05 09:00:00', $post->published_at->toDateTimeString());
    }

    public function test_author_loses_edit_rights_once_published_even_with_the_form_still_open(): void
    {
        $author = $this->user('author');
        $post = $this->postBy($author, ['title' => 'Disetujui']);

        $this->actingAs($author);
        $form = Livewire::test(EditPost::class, ['record' => $post->id])->fillForm(['title' => 'Diubah Diam-diam']);
        $post->update(['status' => 'published']);

        $form->call('save')->assertForbidden();
        $this->assertSame('Disetujui', $post->fresh()->title);

        $post->update(['published_at' => now()->addWeek()]);
        $this->assertFalse(PostResource::canEdit($post->fresh()), 'Berita terjadwal sudah disetujui.');
        Livewire::test(ListPosts::class)->assertTableActionHidden('edit', $post)->assertTableActionHidden('delete', $post)->assertTableActionHidden('pratinjau', $post);
    }

    public function test_editor_still_publishes(): void
    {
        $post = $this->postBy($this->user('author'));

        $this->actingAs($this->editor());
        Livewire::test(EditPost::class, ['record' => $post->id])
            ->fillForm(['status' => 'published'])->call('save')->assertHasNoFormErrors();

        $this->assertTrue($post->fresh()->status === 'published' && $post->fresh()->published_at !== null);
    }

    public function test_editor_reads_messages_but_cannot_delete_them(): void
    {
        $message = ContactMessage::create(['name' => 'Budi', 'email' => 'budi@example.com', 'message' => 'Halo']);

        $this->actingAs($this->editor());
        Livewire::test(ListContactMessages::class)->assertCanSeeTableRecords([$message])
            ->assertTableActionHidden('delete', $message)
            ->mountTableAction('baca', $message);
        $this->assertNotNull($message->fresh()->read_at);
        $this->assertModelExists($message);

        $this->actingAs($this->admin());
        Livewire::test(ListContactMessages::class)->callTableAction('delete', $message);
        $this->assertModelMissing($message);
    }

    public function test_admin_manages_users_only_until_a_super_admin_exists(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        $this->assertTrue(UserResource::canAccess());

        // An admin standing in cannot appoint a super admin, nor take over a deactivated one.
        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'X', 'username' => 'x', 'email' => 'x@example.com', 'role' => 'super_admin', 'password' => 'Secret!2026', 'is_active' => true])
            ->call('create')->assertHasFormErrors(['role']);
        $former = $this->user('super_admin', ['is_active' => false]);
        $this->assertFalse(UserResource::canEdit($former));
        $this->assertFalse(UserResource::canDelete($former));

        $super = $this->user('super_admin');
        $this->assertFalse(UserResource::canAccess());
        $this->get(UserResource::getUrl('edit', ['record' => $super]))->assertForbidden();

        $this->actingAs($super);
        $this->assertTrue(UserResource::canAccess());
        Livewire::test(EditUser::class, ['record' => $admin->id])->fillForm(['role' => 'author'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('author', $admin->fresh()->role);
    }

    public function test_last_super_admin_cannot_be_deleted_deactivated_or_demoted(): void
    {
        $super = $this->user('super_admin');
        $this->actingAs($super);

        Livewire::test(ListUsers::class)->assertTableActionHidden('delete', $super);
        Livewire::test(EditUser::class, ['record' => $super->id])
            ->set('data.role', 'editor')->set('data.is_active', false)->call('save')->assertHasNoFormErrors();
        $this->assertTrue($super->fresh()->isLastSuperAdmin());

        $this->artisan('cms:role', ['username' => $super->username, 'role' => 'editor'])->assertFailed();
        $this->assertSame('super_admin', $super->fresh()->role);

        $this->user('super_admin');
        $this->artisan('cms:role', ['username' => $super->username, 'role' => 'editor'])->assertSuccessful();
        $this->assertSame('editor', $super->fresh()->role);
    }

    public function test_role_command_appoints_the_first_super_admin(): void
    {
        $admin = $this->admin();
        $this->artisan('cms:role', ['username' => 'tidak-ada', 'role' => 'super_admin'])->assertFailed();
        $this->artisan('cms:role', ['username' => $admin->username, 'role' => 'bos'])->assertFailed();
        $this->assertSame('admin', $admin->fresh()->role);

        $this->artisan('cms:role', ['username' => $admin->username, 'role' => 'super_admin'])->assertSuccessful();
        $this->assertSame('super_admin', $admin->fresh()->role);
    }

    public function test_reseeding_and_password_reset_do_not_demote_a_super_admin(): void
    {
        $admin = $this->admin();
        $admin->update(['role' => 'super_admin']);

        $this->seed(AdminUserSeeder::class);
        $this->assertSame('super_admin', $admin->fresh()->role);

        $this->artisan('cms:create-admin')
            ->expectsQuestion('Username', $admin->username)->expectsQuestion('Email', $admin->email)
            ->expectsQuestion('Password', 'Secret!2027')->expectsQuestion('Confirm password', 'Secret!2027')
            ->assertSuccessful();
        $this->assertSame('super_admin', $admin->fresh()->role);
    }

    public function test_dates_are_entered_and_compared_in_jakarta_time(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));

        // 09:30 WIB is 02:30 UTC: a post planned for 09:00 WIB is out, one for 10:00 WIB is not.
        $this->travelTo('2027-01-05T02:30:00Z');
        $this->actingAs($this->editor());
        foreach (['jam-9' => '2027-01-05 09:00:00', 'jam-10' => '2027-01-05 10:00:00'] as $slug => $time) {
            Livewire::test(CreatePost::class)
                ->fillForm(['title' => $slug, 'slug' => $slug, 'status' => 'published', 'published_at' => $time])
                ->call('create')->assertHasNoFormErrors();
        }

        $this->get('/berita/jam-9')->assertOk();
        $this->get('/berita/jam-10')->assertNotFound();
    }
}
