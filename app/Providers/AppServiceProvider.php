<?php

namespace App\Providers;

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('pagination::tailwind');

        Gate::define('destroy-event', function (User $user, Event $event) {
            return $user->role_id == 1 OR $event->category_id < 4;
        });

        Gate::define('edit-event', function (User $user, Event $event) {
            return $user->role_id == 1 OR $event->category_id < 4;
        });
    }
}
