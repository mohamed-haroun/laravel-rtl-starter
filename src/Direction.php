<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter;

final class Direction
{
    /** Locales written right to left, by their ISO 639-1 or 639-3 code. */
    public const RTL_LOCALES = ['ar', 'arc', 'ckb', 'dv', 'fa', 'he', 'ks', 'ku', 'ps', 'sd', 'ug', 'ur', 'yi'];

    public static function isRtl(string $locale): bool
    {
        $locale = strtolower($locale);

        return in_array($locale, self::RTL_LOCALES, true)
            || in_array(substr($locale, 0, 2), self::RTL_LOCALES, true);
    }

    public static function dir(string $locale): string
    {
        return self::isRtl($locale) ? 'rtl' : 'ltr';
    }

    /** The direction the other way round, for a "view in Arabic / view in English" toggle. */
    public static function opposite(string $locale): string
    {
        return self::isRtl($locale) ? 'ltr' : 'rtl';
    }
}
