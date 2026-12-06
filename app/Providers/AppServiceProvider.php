<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Order;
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
        View::composer('layouts.admin', function ($view): void {
            $user = request()->user();

            $pendingOrdersCount = $user && $user->canManageOrders()
                ? Order::query()->whereIn('status', ['submitted', 'accepted', 'preparing', 'ready'])->count()
                : 0;

            $pendingBookingsCount = $user && $user->canManageBookings()
                ? Booking::query()->where('status', 'pending')->count()
                : 0;

            $view->with([
                'navPendingOrdersCount' => $pendingOrdersCount,
                'navPendingBookingsCount' => $pendingBookingsCount,
            ]);
        });
    }
}
