<?php

namespace App\Providers;

use App\Models\Setting;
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
        view()->composer('*', function ($view) {
            try {
                $appName = Setting::get('app.name', 'PsiFlow');
            } catch (\Throwable $e) {
                $appName = 'PsiFlow';
            }
            $view->with('appName', $appName);
        });
    }
}
