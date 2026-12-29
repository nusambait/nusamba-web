<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\DocumentGroup;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\MenuItem;
use App\Models\Section;
use App\Models\User;
use App\Models\WhistleblowingReport;
use App\Policies\AdminRecordPolicy;
use App\Policies\ContentPolicy;
use App\View\Composers\SiteComposer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(SiteComposer::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Roles and what they may do: App\Enums\Role. A deactivated account has no role (User::accessRole).
        Gate::define('manage-system', fn (User $user) => $user->isAdmin());
        Gate::define('manage-blocks', fn (User $user) => (bool) $user->accessRole()?->managesBlocks());
        // Until the first super admin is appointed (`php artisan cms:role`), admins keep managing users.
        Gate::define('manage-users', fn (User $user) => $user->accessRole()?->managesUsers()
            || ($user->isAdmin() && ! User::query()->activeSuperAdmins()->exists()));

        // Other models have their own policy, found by name in app/Policies.
        foreach ([Section::class, Category::class, MenuItem::class, DocumentGroup::class, JobPosting::class] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }
        foreach ([JobApplication::class, WhistleblowingReport::class] as $model) {
            Gate::policy($model, AdminRecordPolicy::class);
        }

        View::composer(['layouts.app', 'components.site.header', 'components.nav.menu', 'components.nav.drawer', 'components.footer', 'components.whatsapp'], SiteComposer::class);
    }
}
