<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the locale from ?lang=, then the session, then the app default.
 * Only locales listed in config('rtl-starter.locales') are accepted.
 */
final class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowed = config('rtl-starter.locales', ['ar', 'en']);
        $locale = $request->query('lang');

        if (is_string($locale) && in_array($locale, $allowed, true)) {
            $request->session()->put('locale', $locale);
        }

        $locale = $request->session()->get('locale', config('app.locale'));

        if (in_array($locale, $allowed, true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
