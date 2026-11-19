<?php

namespace Eii\FilamentLanguageSwitch\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = array_keys(Config::get('localization.locales', []));
        $defaultLocale = Config::get('localization.default', Config::get('app.locale', 'en'));

        if (! in_array($defaultLocale, $supportedLocales, true)) {
            $defaultLocale = Config::get('app.locale', 'en');
        }

        if (! in_array($defaultLocale, $supportedLocales, true)) {
            $defaultLocale = $supportedLocales[0] ?? 'en';
        }

        // Determine requested locale from session or cookie
        $locale = ($request->hasSession() ? $request->session()->get('locale') : null)
            ?? $request->cookie('locale')
            ?? $defaultLocale;

        // Ensure locale is in supported list, otherwise use fallback
        if (! in_array($locale, $supportedLocales, true)) {
            $locale = $defaultLocale;
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);
        Config::set('app.fallback_locale', Config::get('localization.fallback', 'en'));

        $localeConfig = Config::get("localization.locales.{$locale}", []);
        $direction = $localeConfig['dir'] ?? 'ltr';

        View::share('currentLocale', $locale);
        View::share('currentLocaleConfig', $localeConfig);
        View::share('currentLocaleDirection', $direction);

        return $next($request);
    }
}
