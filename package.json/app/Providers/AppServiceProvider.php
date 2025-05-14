<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Register URL route for Faspay
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
            
            // Set up default notification URLs according to Faspay documentation
            // These URLs must be registered in the Faspay merchant dashboard
            config(['faspay.callback_url' => 'https://bukaimei.com/payment/callback']);
            config(['faspay.notification_url' => 'https://bukaimei.com/payment/notif']);
            config(['faspay.return_url' => 'https://bukaimei.com/payment/finish']);
        }
    }
}
