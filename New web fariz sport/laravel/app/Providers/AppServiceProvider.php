<?php

namespace App\Providers;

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
        // Mengarahkan folder public ke public_html secara dinamis untuk Hostinger
        $publicPath = rtrim($_SERVER['DOCUMENT_ROOT'] ?? base_path('../public_html'), '/');
        if (empty($publicPath) || $publicPath === '/') {
            $publicPath = base_path('public'); // Fallback ke lokal
        }
        $this->app->usePublicPath($publicPath);
    }
}
