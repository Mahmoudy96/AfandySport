<?php

namespace App\Providers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useTailwind();

        Event::listen(Login::class, function (Login $event): void {
            $user = $event->user;
            if ($user instanceof User) {
                app(CartService::class)->mergeGuestCartForUser($user);
            }
        });

        Event::listen(Logout::class, function (Logout $event): void {
            $user = $event->user;
            if ($user instanceof User) {
                app(CartService::class)->clearForUser($user);
            }
        });
    }
}
