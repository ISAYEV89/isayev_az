<?php

namespace App\Modules\Derslikler;

use Filament\Contracts\Plugin;
use Filament\Panel;

/**
 * Dərsliklər modulunu Filament panelinə qoşur.
 * Modulun bütün resurs və səhifələri öz qovluğundan avtomatik tapılır.
 */
class DersliklerPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'derslikler';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->discoverResources(
                in: __DIR__ . '/Filament/Resources',
                for: 'App\\Modules\\Derslikler\\Filament\\Resources',
            )
            ->discoverPages(
                in: __DIR__ . '/Filament/Pages',
                for: 'App\\Modules\\Derslikler\\Filament\\Pages',
            );
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
