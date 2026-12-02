<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter;

final class Direction
{
    /** Locales written right to left. */
    public const RTL_LOCALES = ['ar', 'he', 'fa', 'ur'];

    public static function isRtl(string $locale): bool
    {
        return in_array(strtolower(substr($locale, 0, 2)), self::RTL_LOCALES, true);
    }

    public static function dir(string $locale): string
    {
        return self::isRtl($locale) ? 'rtl' : 'ltr';
    }
}
