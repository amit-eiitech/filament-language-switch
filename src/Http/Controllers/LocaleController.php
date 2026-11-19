<?php

namespace Eii\FilamentLanguageSwitch\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class LocaleController
{
    /**
     * Switch the application locale.
     */
    public function switch(string $locale, Request $request): RedirectResponse
    {
        $supportedLocales = array_keys(Config::get('localization.locales', []));

        if (! in_array($locale, $supportedLocales, true)) {
            abort(400, 'Unsupported locale.');
        }

        if ($request->hasSession()) {
            $request->session()->put('locale', $locale);
        }

        $cookieConfig = config('localization.cookie', []);

        $cookie = cookie(
            $cookieConfig['name']      ?? 'locale',
            $locale,
            $cookieConfig['lifetime']  ?? (60 * 24 * 365),
            $cookieConfig['path']      ?? null,
            $cookieConfig['domain']    ?? null,
            $cookieConfig['secure']    ?? null,
            $cookieConfig['http_only'] ?? true,
            false,
            $cookieConfig['same_site'] ?? 'lax',
        );

        return redirect()->back(fallback: '/')->withCookie($cookie);
    }
}
