<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon; // Tambahkan import ini

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Memaksa format waktu Carbon mengikuti locale aplikasi (Bahasa Indonesia)
        Carbon::setLocale(config('app.locale'));
    }
}