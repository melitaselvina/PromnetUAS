<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Poli;
use App\Models\Dokter;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.medilab', function ($view) {
            $view->with([
                'poli'   => Poli::all(),
                'dokter' => Dokter::all(),
            ]);
        });
    }
}
