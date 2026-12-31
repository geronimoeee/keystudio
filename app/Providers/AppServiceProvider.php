<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\Report;
use App\Models\Service;
use App\Models\User;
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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('admin', fn (User $user) => $user->role === 'owner');

        // Items waiting for the owner, shown on the Key Hub button.
        View::composer('partials.nav', fn ($view) => $view->with('pending', auth()->user()?->can('admin') ? Project::needsOwner()->count() + Service::needsOwner()->count() + Report::count() : 0));
        // The member menu shows the level three times.
        View::composer('layouts.kreator', fn ($view) => $view->with('member', auth()->user()->withXp()));
        // Footer icons point at the owner's own social links.
        View::composer('partials.footer', fn ($view) => $view->with('hubLinks', collect(User::where('role', 'owner')->first()?->socials)->pluck('url', 'icon')));
    }
}
