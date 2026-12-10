<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use App\Services\NewBackend\NavBadgeService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $helperPath = app_path('Support/LocaleHelper.php');
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('new-backend.*', function ($view) {
            if ($view->getName() === 'new-backend.login') {
                return;
            }

            $data = $view->getData();
            if (array_key_exists('navBadges', $data) && array_key_exists('adminUser', $data)) {
                return;
            }

            $shared = app(NavBadgeService::class)->getSharedData();

            if (!array_key_exists('navBadges', $data)) {
                $view->with('navBadges', $shared['navBadges']);
            }
            if (!array_key_exists('adminUser', $data)) {
                $view->with('adminUser', $shared['adminUser']);
            }
        });
    }
}
