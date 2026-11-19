# Filament Language Switch

A lightweight locale switcher for Filament panels. It adds a topbar language dropdown, stores the selected locale in the session and a cookie, and applies it to each panel request.

## Requirements

- PHP 8.1 or later
- Laravel 10, 11, or 12
- Filament 3

## Installation

```bash
composer require eii/filament-language-switch
```

Laravel package discovery registers the service provider automatically.

Register the plugin on each Filament panel:

```php
use Eii\FilamentLanguageSwitch\LanguageSwitchPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(LanguageSwitchPlugin::make());
}
```

## Configuration

Publish the configuration:

```bash
php artisan vendor:publish --tag=filament-language-switch-config
```

Edit `config/localization.php` to set the default locale and supported locales:

```php
'default' => env('APP_LOCALE', 'en'),

'locales' => [
    'en' => [
        'name' => 'English',
        'native' => 'English',
        'dir' => 'ltr',
        'flag' => '🇺🇸',
    ],
    'es' => [
        'name' => 'Spanish',
        'native' => 'Español',
        'dir' => 'ltr',
        'flag' => '🇪🇸',
    ],
],
```

The dropdown is hidden when only one locale is configured.

## Publishing Views

```bash
php artisan vendor:publish --tag=filament-language-switch-views
```

Published views are stored in `resources/views/vendor/filament-language-switch`.

## Customizing the Render Hook

By default, the switcher is rendered after the global search area. You can choose another Filament render hook:

```php
->plugin(
    LanguageSwitchPlugin::make()
        ->renderHook(\Filament\View\PanelsRenderHook::TOPBAR_END)
)
```

## How Locale Selection Works

The switcher sends the selected locale to `GET /locale/{locale}`. The package validates it against `localization.locales`, stores it in the Laravel session, and sets a one-year cookie. The `SetLocale` middleware applies the session locale, then the cookie locale, and finally the configured default locale.

Add translation files for the application's supported languages in the usual Laravel `lang/<locale>/` directories.

## Publishing

Before tagging a release:

```bash
composer validate --strict
composer dump-autoload --optimize
```

Test in a Laravel application with Filament 3 and verify plugin registration, route registration, locale switching, RTL direction, and the vendor-published view and config.
