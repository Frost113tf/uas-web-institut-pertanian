<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // URL admin berbahasa Indonesia: /admin/komoditas/tambah dan /admin/komoditas/1/ubah.
        Route::resourceVerbs(['create' => 'tambah', 'edit' => 'ubah']);

        // Header, footer, beranda, dan profil memakai pengaturan situs yang sama.
        View::composer(
            ['layouts.public', 'public.home', 'public.profile'],
            fn ($view) => $view->with('settings', Setting::values()),
        );
    }
}
