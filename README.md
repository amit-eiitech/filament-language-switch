# Filament Language Switch

A lightweight **Filament v5 plugin** that adds a topbar language switcher to your panel.

It persists the selected locale in **session + cookie**, applies it on each panel request, and supports **LTR / RTL** language directions.

## Features

- Topbar dropdown switcher for supported locales
- Works with Filament Panels (v5)
- Locale persistence using session and cookie
- Configurable default/fallback locales
- Configurable locale metadata (`name`, `native`, `dir`, `flag`)
- RTL-ready via locale direction config
- Publishable config and views

## Requirements

- PHP 8.3+
- Laravel 13+
- Filament 5+

## Installation

```bash
composer require eii/filament-language-switch
```

Laravel package discovery registers the service provider automatically.

## Filament Panel Registration

Register the plugin on each panel where you want the switcher to appear.

> Important: register the plugin **after** panel middleware configuration.

```php
use Eii\FilamentLanguageSwitch\LanguageSwitchPlugin;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->middleware([
            // your middleware...
        ])
        ->plugin(LanguageSwitchPlugin::make());
}
```

## Configuration

Publish config:

```bash
php artisan vendor:publish --tag=filament-language-switch-config
```

Then edit `config/localization.php`:

```php
return [
    'default' => env('APP_LOCALE', 'en'),
    'fallback' => env('APP_FALLBACK_LOCALE', 'en'),

    'locales' => [
        'en' => [
            'name' => 'English',
            'native' => 'English',
            'dir' => 'ltr',
            'flag' => '🇺🇸',
        ],
        'ar' => [
            'name' => 'Arabic',
            'native' => 'العربية',
            'dir' => 'rtl',
            'flag' => '🇸🇦',
        ],
    ],
];
```

If only one locale is configured, the dropdown is hidden automatically.

## Customize Switcher Position (Render Hook)

Default hook: `PanelsRenderHook::GLOBAL_SEARCH_AFTER`

You can move it:

```php
use Filament\View\PanelsRenderHook;

->plugin(
    LanguageSwitchPlugin::make()
        ->renderHook(PanelsRenderHook::TOPBAR_END)
)
```

## Publish and Customize View

```bash
php artisan vendor:publish --tag=filament-language-switch-views
```

Published path:

`resources/views/vendor/filament-language-switch/locale-switcher.blade.php`

## How It Works

- The switcher calls `GET /locale/{locale}`
- Locale is validated against `localization.locales`
- Locale is stored in session and cookie
- Middleware resolves locale in this order:
  1. Session
  2. Cookie
  3. `localization.default`
- `app()->setLocale(...)` and Carbon locale are applied per request

## Security

Please review [`SECURITY.md`](SECURITY.md) for vulnerability reporting.

## License

MIT © Eii


