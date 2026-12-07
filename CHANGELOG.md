# Changelog

## 2.0.0 - 2026-12-07

A rewrite of the three things v1 got wrong: the locale switch, the forced font, and the partial validation file.

### Breaking

- **The locale is a route parameter now.** `SetLocale` reads `{locale}` from the route and sets the app locale from it. `?lang=ar` on its own no longer switches anything. Wire the prefix and the middleware, or set `session_fallback => true` while you migrate.
- **No font is loaded by default.** The layout no longer hardcodes the Google Cairo link. Set `font.key` (see the README table) to load one, or `font.family` + `font.css_url` to use your own. Set `font.key` to `cairo` to keep the v1 look.
- **The Arabic validation file is gone**, along with the `rtl-starter-lang` publish tag. Use `laravel-lang/common` and `php artisan lang:add ar`.
- **`config('rtl-starter.locales')` is an allow-list for the route parameter**, not only for the session. Any other locale 404s.

### Added

- `MohamedHaroun\RtlStarter\Locale`: `allowed()`, `isAllowed()`, `parameter()`, `current()`, `switchUrl()` (same page, other language, query string kept), `urls()` for language menus and `hreflang`.
- `MohamedHaroun\RtlStarter\Fonts`: twelve Arabic web fonts that serve a Google subset, with category, variable-axis support and a note on what each is good for; `cssUrl()`, `link()`, `stack()`, `stackFor()`.
- `config/rtl-starter.php` gains `route_parameter`, `session_fallback` (off) and a `font` block (`key`, `weights`, `family`, `css_url`, `stack`).
- Layout props `font` and `weights`, a `head` slot, and `--app-font` on `:root`.
- `Direction::isRtl()` matches both two-letter and three-letter codes, and case-insensitively; `Direction::opposite()`.
- `resources/lang/ar/validation.php` removed from the package.

### Fixed

- `Direction::dir('ckb')` and other three-letter RTL codes returned `ltr`, because only the first two characters were compared.

### Tests

- 35 tests, 119 assertions. Green on Laravel 12.75 and 13.45, PHP 8.3, through Orchestra Testbench: routes, middleware, 404 on a disallowed locale, session fallback on and off, the `@dir` directive, and the layout rendered with no font, a listed font, a component-level font, a self-hosted font and a custom stack.

## 1.0.0

- `SetLocale` middleware switching on `?lang=`, remembered in the session.
- `<x-rtl::layout>` with `lang`, `dir` and the Cairo font.
- `@dir` directive and `Direction::dir()`.
- Partial Arabic validation messages.
