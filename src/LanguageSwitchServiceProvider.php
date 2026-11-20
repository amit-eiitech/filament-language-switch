<?php

namespace Eii\FilamentLanguageSwitch;

use Illuminate\Support\ServiceProvider;

class LanguageSwitchServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Load package routes (/locale/{locale})
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Load Blade views as <x-filament-language-switch::...>
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'filament-language-switch');

        // Allow publishing config & views
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/localization.php' => config_path('localization.php'),
            ], 'filament-language-switch-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/filament-language-switch'),
            ], 'filament-language-switch-views');

            $this->publishes([
                __DIR__ . '/../resources/flags' => resource_path('flags/filament-language-switch'),
            ], 'filament-language-switch-flags');
        }
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/localization.php', 'localization');
    }
}
