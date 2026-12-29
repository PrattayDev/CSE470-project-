<?php

namespace App\Providers;

use App\Models\SystemNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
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
        if (config('app.env') === 'production' || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        // Keep the unread count query out of the Blade layout (Strict MVC)
        View::composer('layouts.app', function ($view) {
            $view->with('unreadNotificationCount', Auth::check()
                ? SystemNotification::where('user_id', Auth::id())->where('is_read', false)->count()
                : 0);
        });
    }
}
