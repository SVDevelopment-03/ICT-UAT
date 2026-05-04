<?php

namespace App\Providers;

use App\Models\EventRegistration;
use App\Models\Page;
use App\Models\User;
use App\Observers\EventRegistrationObserver;
use App\Observers\PageObserver;
use App\Observers\UserObserver;
use App\Settings\SiteSettings;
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
        User::observe(UserObserver::class);
        Page::observe(PageObserver::class);
        EventRegistration::observe(EventRegistrationObserver::class);
        View::share('settings', app(SiteSettings::class));
    }
}
