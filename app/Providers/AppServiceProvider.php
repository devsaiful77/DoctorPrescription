<?php

namespace App\Providers;

use App\Models\LoanSettings;
use Illuminate\Support\ServiceProvider;
use App\Models\Settings;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('settings', function ($app) {
            return Cache::rememberForever('settings', function () {
                return Settings::first() ?? new Settings();
            });
        });

        $this->app->singleton('loan_settings', function ($app) {
            return Cache::rememberForever('loan_settings', function () {
                return LoanSettings::first() ?? new LoanSettings();
            });
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        require_once app_path('Helpers/helpers.php');
    }
}
