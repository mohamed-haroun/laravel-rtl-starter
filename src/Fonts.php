<?php

declare(strict_types=1);

namespace MohamedHaroun\RtlStarter;

use InvalidArgumentException;

/**
 * Arabic web fonts that are safe to build on, and the CSS to load them.
 *
 * Every family in this list serves an Arabic subset from Google Fonts, which
 * was checked against the Google Fonts CSS and metadata on 7 December 2026.
 * The package does not pick one for you: a starter kit that forces a font is
 * a starter kit you have to fight. Set `font.key` in the config, pass a key to
 * the layout, or point at your own hosted font with `font.family` and
 * `font.css_url`.
 */
final class Fonts
{
    /**
     * key => [family, category, variable, use it for]
     *
     * category and variable come from the Google Fonts metadata; "use it for"
     * is a recommendation, not a measurement.
     */
    public const GOOGLE = [
        'ibm-plex-sans-arabic' => [
            'family' => 'IBM Plex Sans Arabic',
            'category' => 'sans',
            'variable' => false,
            'use' => 'Dashboards and dense interfaces: seven weights, a tall x-height, and it stays readable at 13-14px.',
        ],
        'cairo' => [
            'family' => 'Cairo',
            'category' => 'sans',
            'variable' => true,
            'use' => 'The safe default for a marketing site or an app: wide weight range, neutral, very common in Egyptian products.',
        ],
        'tajawal' => [
            'family' => 'Tajawal',
            'category' => 'sans',
            'variable' => false,
            'use' => 'Headings and short copy; it is lighter and more geometric than Cairo.',
        ],
        'almarai' => [
            'family' => 'Almarai',
            'category' => 'sans',
            'variable' => false,
            'use' => 'Body text in long paragraphs; three weights, calm and even.',
        ],
        'noto-kufi-arabic' => [
            'family' => 'Noto Kufi Arabic',
            'category' => 'sans',
            'variable' => true,
            'use' => 'Kufi headlines and buttons; stronger and squarer, less suited to long text.',
        ],
        'noto-naskh-arabic' => [
            'family' => 'Noto Naskh Arabic',
            'category' => 'serif',
            'variable' => true,
            'use' => 'Reading, articles and documents; the classic naskh shape, closest to print Arabic.',
        ],
        'readex-pro' => [
            'family' => 'Readex Pro',
            'category' => 'sans',
            'variable' => true,
            'use' => 'Bilingual pages: designed to sit next to Latin text without the two scripts fighting.',
        ],
        'alexandria' => [
            'family' => 'Alexandria',
            'category' => 'sans',
            'variable' => true,
            'use' => 'Modern product UI with a slightly condensed feel.',
        ],
        'rubik' => [
            'family' => 'Rubik',
            'category' => 'sans',
            'variable' => true,
            'use' => 'One family for Arabic, Latin and Hebrew, when the same design must serve all three.',
        ],
        'el-messiri' => [
            'family' => 'El Messiri',
            'category' => 'sans',
            'variable' => true,
            'use' => 'Editorial headings with character; not for body text.',
        ],
        'changa' => [
            'family' => 'Changa',
            'category' => 'sans',
            'variable' => true,
            'use' => 'Compact UI labels and captions.',
        ],
        'baloo-bhaijaan-2' => [
            'family' => 'Baloo Bhaijaan 2',
            'category' => 'display',
            'variable' => true,
            'use' => 'Playful display type for a landing page, not for interface text.',
        ],
    ];

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::GOOGLE);
    }

    public static function has(string $key): bool
    {
        return isset(self::GOOGLE[$key]);
    }

    public static function family(string $key): string
    {
        return self::entry($key)['family'];
    }

    /** @return array{family: string, category: string, variable: bool, use: string} */
    public static function entry(string $key): array
    {
        if (! self::has($key)) {
            throw new InvalidArgumentException("Unknown font [{$key}]. Use one of: ".implode(', ', self::keys()).', or set font.family in the config for your own font.');
        }

        return self::GOOGLE[$key];
    }

    /** The Google Fonts stylesheet URL for one family, with sorted, unique weights. */
    public static function cssUrl(string $key, array $weights = [400, 600]): string
    {
        $family = str_replace('%20', '+', rawurlencode(self::family($key)));

        $weights = array_values(array_unique(array_map('intval', $weights)));
        sort($weights);

        $axis = $weights === [] ? '' : ':wght@'.implode(';', $weights);

        return "https://fonts.googleapis.com/css2?family={$family}{$axis}&display=swap";
    }

    /** Preconnect plus stylesheet tags, for a <head> you write yourself. */
    public static function link(string $key, array $weights = [400, 600]): string
    {
        $url = e(self::cssUrl($key, $weights));

        return '<link rel="preconnect" href="https://fonts.googleapis.com">'
            .'<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
            ."<link href=\"{$url}\" rel=\"stylesheet\">";
    }

    /**
     * The CSS font-family value for a family name: the family, then a stack that
     * renders Arabic sensibly on every platform while a webfont loads, or if it
     * never loads at all.
     */
    public static function stackFor(?string $family): string
    {
        $fallback = '"Segoe UI", Tahoma, "Noto Sans Arabic", "Helvetica Neue", system-ui, sans-serif';

        if ($family === null || trim($family) === '') {
            return $fallback;
        }

        return '"'.trim($family).'", '.$fallback;
    }

    /** stackFor() for a key from this list. */
    public static function stack(?string $key): string
    {
        return self::stackFor($key === null || $key === '' ? null : self::family($key));
    }
}
