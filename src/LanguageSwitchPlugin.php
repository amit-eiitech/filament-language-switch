<?php

namespace Eii\FilamentLanguageSwitch;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Eii\FilamentLanguageSwitch\Http\Middleware\SetLocale;

class LanguageSwitchPlugin implements Plugin
{
    protected string $renderHook = PanelsRenderHook::GLOBAL_SEARCH_AFTER;

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-language-switch';
    }

    public function renderHook(string $hook): static
    {
        $this->renderHook = $hook;

        return $this;
    }

    public function register(Panel $panel): void
    {
        $panel
            ->renderHook(
                $this->renderHook,
                fn() => view('filament-language-switch::locale-switcher'),
            )
            ->middleware([
                SetLocale::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
