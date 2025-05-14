<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ErrorSuppressServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        // Menekan pesan deprekatif di level PHP
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Menekan pesan deprekatif untuk framework Laravel
        if (config('app.debug') && env('IGNITION_HIDE_DEPRECATED_WARNINGS', true)) {
            $this->hideLaravelDeprecationWarnings();
        }
    }

    /**
     * Menyembunyikan pesan deprekatif Laravel
     *
     * @return void
     */
    protected function hideLaravelDeprecationWarnings()
    {
        // Menghilangkan pesan deprekatif pada level PHP
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        
        // Nonaktifkan pesan deprekatif
        set_error_handler(function ($errno, $errstr, $errfile, $errline) {
            // Hanya menekan pesan dengan kata "deprecated"
            if (stripos($errstr, 'deprecated') !== false) {
                return true; // Mencegah pemrosesan lebih lanjut
            }
            return false; // Lanjutkan dengan handler error default
        }, E_DEPRECATED | E_USER_DEPRECATED);
    }
}
