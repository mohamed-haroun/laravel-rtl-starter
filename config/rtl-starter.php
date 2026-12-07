<?php

return [
    /*
     * The locales the app serves. The SetLocale middleware refuses anything
     * else, so this list is the allow-list for the {locale} route parameter.
     */
    'locales' => ['ar', 'en'],

    /* The route parameter that carries the locale, e.g. /{locale}/products. */
    'route_parameter' => 'locale',

    /*
     * Off by default: the locale belongs in the URL. Turn it on only while
     * migrating from a ?lang= setup that still has unprefixed pages.
     */
    'session_fallback' => false,

    /*
     * No font is loaded unless you ask for one. Either set `key` to a family
     * from MohamedHaroun\RtlStarter\Fonts::keys() (Cairo, IBM Plex Sans Arabic,
     * Noto Naskh Arabic, Readex Pro, ...), or point `family` and `css_url` at
     * a font you host yourself.
     */
    'font' => [
        'key' => null,
        'weights' => [400, 600],
        'family' => null,
        'css_url' => null,
        'stack' => null,
    ],
];
