<?php

namespace App\Providers;

use App\Support\SampleData;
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
        // Header, footer, beranda, dan profil memakai pengaturan situs yang sama.
        View::composer(
            ['layouts.public', 'public.home', 'public.profile'],
            fn ($view) => $view->with('settings', SampleData::settings()),
        );
    }
}
