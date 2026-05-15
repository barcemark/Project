<?php

namespace App\Providers;

use App\Models\Inquiry;
use App\Models\TransactionNotification;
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
        View::composer('layouts.admin-shell', function ($view) {
            $inquiryCount = Inquiry::where('status', 'unread')->count();
            $billCount = TransactionNotification::whereNull('read_at')->count();
            $latestInquiries = Inquiry::where('status', 'unread')->latest()->take(3)->get();
            $latestBills = TransactionNotification::whereNull('read_at')->latest()->take(3)->get();

            $view->with(compact('inquiryCount', 'billCount', 'latestInquiries', 'latestBills'));
        });
    }
}
