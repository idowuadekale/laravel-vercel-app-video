<?php

namespace App\Providers;

use App\Models\LandingPage;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        require_once app_path('helpers.php');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Footer/header data for every page that uses the public layout (pages that already pass them win).
        View::composer('layouts.site', function ($view) {
            $data = $view->getData();
            try {
                $view->with('landing', array_key_exists('landing', $data) ? $data['landing'] : LandingPage::first());
                $view->with('social', array_key_exists('social', $data) ? $data['social'] : SocialMedia::first());
            } catch (\Throwable $e) {
                $view->with('landing', null)->with('social', null); // e.g. database unavailable on an error page
            }
        });
    }
}
