<?php

namespace App\Providers;

use App\Models\Registration;
use Carbon\Carbon;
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
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');

        View::composer('layouts.admin', function ($view) {
            $pendingCount = Registration::where('status', 'pending')->count();
            $view->with('pendingCount', $pendingCount);
        });
    }
}
