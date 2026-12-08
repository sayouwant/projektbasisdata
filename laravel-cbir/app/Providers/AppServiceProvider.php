<?php

namespace App\Providers;

use App\Models\Image;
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
        // Setiap halaman yang memakai layouts.app menerima variabel $favCount
        // (jumlah gambar favorit) untuk lencana angka di menu "Favorit".
        View::composer('layouts.app', function ($view) {
            try {
                $total = Image::where('is_favorite', true)->count();
            } catch (\Throwable $e) {
                $total = 0;   // misalnya migration belum dijalankan
            }

            $view->with('favCount', $total);
        });
    }
}
