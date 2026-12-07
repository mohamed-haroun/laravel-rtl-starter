<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter;

use Illuminate\Http\Request;

/**
 * The locale lives in the URL, not in the session.
 *
 * With a route prefix such as /{locale}/products, a page has one address per
 * language: it can be linked, cached, shared and indexed. A session-switched
 * locale has one address that means different things to different people.
 */
final class Locale
{
    /** @return list<string> */
    public static function allowed(): array
    {
        $locales = (array) config('rtl-starter.locales', ['ar', 'en']);

        return array_values(array_filter($locales, 'is_string'));
    }

    public static function isAllowed(string $locale): bool
    {
        return in_array($locale, self::allowed(), true);
    }

    /** The route parameter that carries the locale, "locale" by default. */
    public static function parameter(): string
    {
        return (string) config('rtl-starter.route_parameter', 'locale');
    }

    public static function current(): string
    {
        return app()->getLocale();
    }

    /**
     * The same page in another language: the current URL with the locale
     * segment swapped, query string kept.
     */
    public static function switchUrl(string $locale, ?Request $request = null): string
    {
        $request ??= app('request');

        $segments = array_values(array_filter(explode('/', trim($request->path(), '/')), fn (string $s) => $s !== ''));

        if ($segments !== [] && self::isAllowed($segments[0])) {
            $segments[0] = $locale;
        } else {
            array_unshift($segments, $locale);
        }

        $path = '/'.implode('/', $segments);
        $query = $request->getQueryString();

        return $request->getSchemeAndHttpHost().$path.($query !== null && $query !== '' ? '?'.$query : '');
    }

    /**
     * A URL for the current page in every allowed locale, ready for an
     * <a hreflang> set or a language menu.
     *
     * @return array<string, string>
     */
    public static function urls(?Request $request = null): array
    {
        $out = [];

        foreach (self::allowed() as $locale) {
            $out[$locale] = self::switchUrl($locale, $request);
        }

        return $out;
    }
}
