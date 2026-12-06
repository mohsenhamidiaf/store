<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        if(Schema::hasTable('settings')) {
            $settings = Cache::rememberForever('site_settings', function () {
                return Setting::pluck('value', 'key')->toArray();
            });
            View::share('settings', (object) $settings);
        }
        if ($this->app->environment('production')) {
            URL::froceScheme('https');
        }
    }
}
