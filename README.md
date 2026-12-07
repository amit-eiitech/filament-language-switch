# Filament Language Switch

![Filament Language Switch](docs/images/filament-language-switch.png)

[![Latest Version](https://img.shields.io/packagist/v/eii/filament-language-switch?style=flat-square&color=blue)](https://packagist.org/packages/eii/filament-language-switch)
[![Total Downloads](https://img.shields.io/packagist/dt/eii/filament-language-switch?style=flat-square&color=success)](https://packagist.org/packages/eii/filament-language-switch)
[![License](https://img.shields.io/packagist/l/eii/filament-language-switch?style=flat-square)](https://packagist.org/packages/eii/filament-language-switch)
![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Filament 5](https://img.shields.io/badge/Filament-5.x-FDAE4B?style=flat-square)
[![GitHub Stars](https://img.shields.io/github/stars/amit-eiitech/filament-language-switch?style=flat-square)](https://github.com/amit-eiitech/filament-language-switch)

A lightweight **Filament v5 plugin** that adds a topbar language switcher to your panel.

It persists the selected locale in **session + cookie**, applies it on each panel request, and supports **LTR / RTL** language directions.

## Features

- Topbar dropdown switcher for supported locales
- Works with Filament Panels (v5)
- Locale persistence using session and cookie
- Configurable default/fallback locales
- Configurable locale metadata (`name`, `native`, `dir`, `country`, `flag`)
- Optional custom SVG folder via `flags_path`
- Built-in starter SVG flags with fallback resolution
- RTL-ready via locale direction config
- Publishable config, views, and starter flags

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

    // Toggle flags on/off (default: false)
    'show_flags' => env('LOCALIZATION_SHOW_FLAGS', false),

    // Optional path to your own SVG flag files (absolute or relative to base_path)
    'flags_path' => env('LOCALIZATION_FLAGS_PATH', null),

    // Optional Filament icon beside the selected locale (default: null, which shows a dot)
    'selected_icon' => null, // e.g. 'heroicon-o-check'

    'locales' => [
        'en' => [
            'name' => 'English',
            'native' => 'English',
            'dir' => 'ltr',
            'country' => 'US', // Optional: country name or code (e.g. 'US' or 'United States')
            'flag' => null, // Optional: inline SVG string or filename in flags_path (e.g. 'us.svg')
        ],
        'ar' => [
            'name' => 'Arabic',
            'native' => 'العربية',
            'dir' => 'rtl',
            'country' => 'SA',
            'flag' => null,
        ],
    ],
];
```

### Display Format Rules

- If `show_flags` is `true`: `<flag> <locale> (<country>)` (or `<flag> <locale>` if country is blank).
- If `show_flags` is `false`: `<locale> (<country>)` (or `<locale>` if country is blank).
- Selected language is highlighted in Filament's **primary color** with a circular dot by default. Set `selected_icon` to a Filament icon name (for example, `'heroicon-o-check'`) to use an icon instead.
- The developer can choose to provide a country code (e.g. `US`), a full country name (e.g. `United States`), or leave it blank.
- The flag can be an inline `<svg>...</svg>` string, or a filename inside the `flags_path` directory (e.g. `'us.svg'`).
- Resolution order: `locales.*.flag` (inline SVG or filename) → `flags_path/{country|locale}.svg` → built-in package flag views.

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

## Starter Flags (Built-in + Your Own)

The package includes a small starter set under the internal `filament-language-switch::flags.*` views.

To use your own full set, place SVG files in any folder (for example `resources/flags/filament-language-switch`) and set:

```env
LOCALIZATION_FLAGS_PATH=resources/flags/filament-language-switch
```

Or set directly in config (absolute or relative to `base_path()`):

```php
'flags_path' => 'resources/flags/filament-language-switch',
```

You can also publish the starter SVG files:

```bash
php artisan vendor:publish --tag=filament-language-switch-flags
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

This package is open-sourced software licensed under the [MIT License](LICENSE).

---

<img src="https://github.com/amit-eiitech.png" alt="Alt text" width="56">

**Developed and maintained by [Amit Haldar](https://github.com/amit-eiitech)**

From [Eii Tech Solutions](https://eiitechsolutions.com)

If you find this package useful, consider giving it a ⭐ on [GitHub](https://github.com/amit-eiitech/filament-language-switch)!


