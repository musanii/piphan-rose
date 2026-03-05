<?php

namespace App\Providers;

use App\Models\Event;
use App\Models\Notice;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Share global site settings with all front-end views
        View::composer('front.*', function ($view) {
            $settings = [
                'site_phone'   => twillSetting('site.phone', '+254 700 123 456'),
                'site_email'   => twillSetting('site.email', 'info@piphanrose.edu.ke'),
                'site_address' => twillSetting('site.address', 'P.O. Box 12345, Westlands, Nairobi'),
                'site_name'    => twillSetting('site.site_name', 'Piphan Rose Educational Center'),
            ];
            $view->with('settings', $settings);
        });
    }
}
