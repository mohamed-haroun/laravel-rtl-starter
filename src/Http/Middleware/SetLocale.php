<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use MohamedHaroun\RtlStarter\Locale;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sets the app locale from the {locale} route parameter, and refuses a locale
 * that is not in config('rtl-starter.locales').
 *
 *     Route::prefix('{locale}')->middleware(SetLocale::class)->group(function () {
 *         Route::get('/', Home::class)->name('home');
 *     });
 *
 * The session fallback is off by default. Turn on `session_fallback` if you are
 * migrating from a ?lang= setup and still have pages without the prefix.
 */
final class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route()?->parameter(Locale::parameter());

        if (is_string($locale) && $locale !== '') {
            if (! Locale::isAllowed($locale)) {
                abort(404);
            }

            app()->setLocale($locale);

            if (config('rtl-starter.session_fallback', false) && $request->hasSession()) {
                $request->session()->put('locale', $locale);
            }

            return $next($request);
        }

        if (config('rtl-starter.session_fallback', false) && $request->hasSession()) {
            $stored = $request->session()->get('locale');

            if (is_string($stored) && Locale::isAllowed($stored)) {
                app()->setLocale($stored);
            }
        }

        return $next($request);
    }
}
