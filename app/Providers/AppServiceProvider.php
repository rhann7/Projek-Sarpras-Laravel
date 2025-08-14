<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        date_default_timezone_set('Asia/Jakarta');

        View::composer('*', function ($view) {
            if (Auth::check() && Auth::user()->role == 'admin') {
                $pendingCount = Borrowing::where('status', 'pending')->count();
                $overdueCount = Borrowing::where('status', 'approved')
                    ->where('returned_at', '<', now())
                    ->count();

                $view->with([
                    'notif_pending_borrowings' => $pendingCount,
                    'notif_overdue_borrowings' => $overdueCount,
                ]);
            }
        });
    }
}