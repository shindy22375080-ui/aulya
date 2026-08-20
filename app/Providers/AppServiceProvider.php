<?php

namespace App\Providers;

use App\Models\ProfilPerpustakaan;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        View::composer('layouts.public', function ($view) {
            if (! array_key_exists('profil', $view->getData())) {
                $view->with('profil', ProfilPerpustakaan::current());
            }
        });
    }
}
