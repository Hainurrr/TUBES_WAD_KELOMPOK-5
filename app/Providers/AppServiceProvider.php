<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        $forceHttps = filter_var(env('APP_FORCE_HTTPS', false), FILTER_VALIDATE_BOOLEAN)
            || str_starts_with((string) config('app.url'), 'https://')
            || (! $this->app->runningInConsole() && request()->isSecure());

        if ($this->app->environment('production') && $forceHttps) {
            URL::forceScheme('https');
        }

        view()->composer('layouts.navbar', function ($view) {
            $notifications = auth()->check()
                ? auth()->user()->unreadNotifications
                : [];

            $view->with('notifications', $notifications);
        });
    }
}
