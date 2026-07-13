<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\SiteSetting;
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
        View::composer('layouts.frontend', function ($view) {
            $settings = SiteSetting::allCached();

            $view->with([
                'settings' => $settings,
                'siteName' => $settings['site_name'] ?? 'Descodes Uganda Holdings',
                'tagline' => $settings['tagline'] ?? 'Decoding Ideas. Empowering Growth.',
                'menuPages' => $view->getData()['menuPages'] ?? Page::published()->inMenu()->get(['slug', 'title']),
            ]);
        });
    }
}
