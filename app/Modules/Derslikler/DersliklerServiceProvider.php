<?php

namespace App\Modules\Derslikler;

use Illuminate\Support\ServiceProvider;

/**
 * Dərsliklər modulu.
 * Modulun bazası (migrasiyalar) öz qovluğundadır.
 * Panel səhifələri DersliklerPlugin vasitəsilə qoşulur.
 */
class DersliklerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/Database/Migrations');
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'derslikler');
    }
}
