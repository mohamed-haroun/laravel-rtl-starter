# laravel-rtl-starter

Part of [Arabikit](https://mohamed-haroun.github.io/arabikit/), Arabic-first Laravel packages.

Arabic-first scaffolding for Laravel: the locale lives in the URL, the page gets the right `dir`, and the font is your choice instead of mine.

[العربية](#بالعربي) | English

```bash
composer require mohamed-haroun/laravel-rtl-starter
```

## What v2 changes

Version 1 switched the language with `?lang=ar` and remembered it in the session, hardcoded the Cairo font into the layout, and shipped a partial Arabic validation file. All three were the wrong defaults.

- The locale is now a route parameter (`/ar/products`), so a page has one address per language: linkable, cacheable, shareable, indexable. The session switch is still there, off by default, for migrations.
- No font is loaded unless you ask for one. `font.key` picks from a list of Arabic web fonts that actually render well, or point `font.family` and `font.css_url` at any font you host.
- The bundled validation file is gone. It was 26 lines of a 100-rule file. Use `laravel-lang/common`, which is complete and maintained.

## Install

```bash
composer require mohamed-haroun/laravel-rtl-starter
php artisan vendor:publish --tag=rtl-starter-config
```

The service provider is auto-discovered.

## Locale in the URL

Put the locale first in the path and let the middleware set it:

```php
// routes/web.php
use MohamedHaroun\RtlStarter\Http\Middleware\SetLocale;

Route::middleware(SetLocale::class)->prefix('{locale}')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/products/{product}', ProductController::class)->name('products.show');
});
```

`SetLocale` reads the `{locale}` parameter, sets `app()->setLocale()`, and returns 404 for any locale not in `config('rtl-starter.locales')`. That allow-list is the only thing standing between a user and `/xx/products`:

```php
// config/rtl-starter.php
'locales' => ['ar', 'en'],
'route_parameter' => 'locale',
'session_fallback' => false,
```

If the prefix group is registered after other routes, add `->whereIn('locale', config('rtl-starter.locales'))` so a one-segment URL like `/about` is not read as a locale. The middleware would 404 it, which is worse than not matching.

### Language switcher

`Locale::switchUrl()` returns the current page in another language, query string and all:

```blade
@foreach (\MohamedHaroun\RtlStarter\Locale::urls() as $locale => $url)
    <a href="{{ $url }}" @if ($locale === app()->getLocale()) aria-current="true" @endif>
        {{ $locale === 'ar' ? 'العربية' : 'English' }}
    </a>
@endforeach
```

For search engines, the same helper feeds `hreflang` tags in the layout's head slot:

```blade
<x-rtl::layout>
    <x-slot:head>
        @foreach (\MohamedHaroun\RtlStarter\Locale::urls() as $locale => $url)
            <link rel="alternate" hreflang="{{ $locale }}" href="{{ $url }}">
        @endforeach
    </x-slot:head>
    ...
</x-rtl::layout>
```

### Session fallback

If you are migrating from `?lang=` and still have pages without the prefix, set `session_fallback` to `true`. Unprefixed pages then read the last locale the visitor chose. It is off by default because two sources of truth for one page is how a cache serves Arabic to an English visitor.

## Direction

```blade
<html lang="{{ app()->getLocale() }}" dir="@dir">
```

`@dir` prints `rtl` for `ar`, `he`, `fa`, `ur`, `ckb`, `ps`, `sd`, `ug`, `yi`, `dv`, `ks`, `ku`, `arc` and anything prefixed with them (`ar_EG`, `ar-EG`), and `ltr` for everything else. From PHP:

```php
use MohamedHaroun\RtlStarter\Direction;

Direction::isRtl('ar_EG');   // true
Direction::dir('ar_EG');     // 'rtl'
Direction::opposite('ar');   // 'ltr', for a "switch direction" toggle
```

## Layout component

```blade
<x-rtl::layout title="متجري" font="ibm-plex-sans-arabic" :weights="[400, 600]">
    <h1>أهلًا</h1>
</x-rtl::layout>
```

| prop | default | |
| --- | --- | --- |
| `title` | `config('app.name')` | `<title>` |
| `font` | `config('rtl-starter.font.key')` | a key from the font list below; `null` loads no webfont |
| `weights` | `config('rtl-starter.font.weights')` | weights to request from Google Fonts |

It also renders a `head` slot and sets `--app-font` on `:root`, so your own CSS can use `font-family: var(--app-font)`.

## Fonts

Version 1 forced Cairo. v2 loads nothing by default and gives you three ways to choose.

**1. A font from the list.** Set `font.key` in the config, or pass `font="..."` to the layout:

```php
'font' => [
    'key' => 'cairo',
    'weights' => [400, 600],
],
```

| key | family | style | variable | use it for |
| --- | --- | --- | --- | --- |
| `ibm-plex-sans-arabic` | IBM Plex Sans Arabic | sans | no | dashboards and dense UI; seven weights, tall x-height, readable at 13-14px |
| `cairo` | Cairo | sans | yes | the safe default for a site or app; wide weight range, very common in Egyptian products |
| `tajawal` | Tajawal | sans | no | headings and short copy; lighter and more geometric than Cairo |
| `almarai` | Almarai | sans | no | body text in long paragraphs; three weights, calm and even |
| `noto-kufi-arabic` | Noto Kufi Arabic | sans | yes | Kufi headlines and buttons; squarer, not for long text |
| `noto-naskh-arabic` | Noto Naskh Arabic | serif | yes | reading, articles, documents; the classic naskh shape, closest to print Arabic |
| `readex-pro` | Readex Pro | sans | yes | bilingual pages; designed to sit next to Latin text |
| `alexandria` | Alexandria | sans | yes | modern product UI, slightly condensed |
| `rubik` | Rubik | sans | yes | one family for Arabic, Latin and Hebrew |
| `el-messiri` | El Messiri | sans | yes | editorial headings with character |
| `changa` | Changa | sans | yes | compact labels and captions |
| `baloo-bhaijaan-2` | Baloo Bhaijaan 2 | display | yes | playful landing-page type, not interface text |

Every one of these serves an Arabic subset from Google Fonts; the list was checked against Google's own font metadata on 7 December 2026. "Variable" means the family has a continuous weight axis, so `400` and `450` both work. The recommendations are judgement, not measurement: load two or three on a real page with real Arabic copy before you commit.

**2. Any Google font, by name.** Pass the family to `Fonts` and skip the list:

```blade
<link href="{{ \MohamedHaroun\RtlStarter\Fonts::cssUrl('cairo', [400]) }}" rel="stylesheet">
```

`Fonts::link('cairo', [400, 700])` returns the preconnect plus stylesheet tags as a string if you are writing the `<head>` yourself. Both take a key from the table. For a family that is not in the table, use option 3.

**3. Your own font, self-hosted or from any CDN.** This is the path for a licensed Arabic face such as TheSans Arabic, GE Dinar, or a Fontshare family:

```php
'font' => [
    'family' => 'GE Dinar One',
    'css_url' => '/fonts/dinar.css',   // your stylesheet, with the @font-face rules
    'stack' => null,                    // optional: override the fallback stack
],
```

The layout then loads `css_url` and sets `--app-font: "GE Dinar One", ...` and nothing from Google. Omit `css_url` if the font is already loaded elsewhere.

```css
/* public/fonts/dinar.css */
@font-face {
    font-family: 'GE Dinar One';
    src: url('/fonts/dinar-one-medium.woff2') format('woff2');
    font-weight: 500;
    font-display: swap;
}
```

**Fallbacks.** Whatever you choose, `--app-font` ends with `"Segoe UI", Tahoma, "Noto Sans Arabic", "Helvetica Neue", system-ui, sans-serif`, so Arabic still renders if the webfont is slow or blocked. Tahoma and Segoe UI cover Arabic on Windows, and Noto Sans Arabic is on most Android and Linux systems.

**Why not ship a font?** A bundled Arabic webfont is 100-300KB and needs its license carried along. Cairo is a good font; forcing it on every install is not a good default.

## Validation messages

The package no longer ships `resources/lang/ar/validation.php`. It was a partial copy that would go stale. Use Laravel Lang:

```bash
composer require laravel-lang/common
php artisan lang:add ar
```

That publishes the full Arabic set for Laravel's validation, auth and password rules, plus the framework's other messages, and keeps them updated. Point `APP_LOCALE` at `ar` or set the locale per request with `SetLocale` as above.

## What this does not do

- **No translations.** Locale switching without message files does nothing on its own; see above.
- **No CSS framework integration.** For Tailwind, use logical utilities (`ms-4`, `ps-4`, `text-start`, `border-s`) instead of `ml-4`, `pl-4`, `text-left`, `border-l`, so one template works in both directions. Bootstrap 5 has its own RTL build; this package does not switch it for you.
- **No client-side direction switching.** The direction is decided on the server from the locale. If you need to flip a page without a request, that is a CSS and JavaScript concern, not this package's.
- **No `dir="auto"` heuristics.** The direction comes from the locale, not from sniffing the text. A user-typed field still needs `dir="auto"` on the input.
- **No locale negotiation from `Accept-Language`.** The URL wins. If you want to redirect a first-time visitor to their browser's language, do it in your own middleware before `SetLocale`.

## Upgrading from 1.x

Breaking, all of it:

1. `?lang=` no longer switches the locale on its own. Add the `{locale}` prefix and the middleware, or set `session_fallback => true`.
2. The layout no longer loads Cairo. Set `font.key` to `cairo` to keep the old look.
3. `resources/lang/ar/validation.php` and the `rtl-starter-lang` publish tag are gone. Use `laravel-lang/common`.
4. `config('rtl-starter.locales')` is now also the route allow-list, not only the `?lang=` allow-list.

## Tests

```bash
composer install
vendor/bin/phpunit
```

35 tests, run green on Laravel 12.75 and 13.45 with PHP 8.3.

## License

MIT

---

## بالعربي

حزمة Laravel للمشاريع العربية: اللغة بقت جزء من الرابط، والاتجاه بيتحدد من اللغة، والخط بقى اختيارك انت مش اختياري انا.

```bash
composer require mohamed-haroun/laravel-rtl-starter
php artisan vendor:publish --tag=rtl-starter-config
```

### اللي اتغير في الإصدار 2

الإصدار الأول كان بيغيّر اللغة بـ `?lang=ar` ويحفظها في السيشن، وكان بيحط خط Cairo جوّه الـ layout، وكان بيشحن ملف ترجمة ناقص. التلاتة كانوا اختيارات غلط:

- اللغة بقت باراميتر في الراوت (`/ar/products`)، يعني كل صفحة ليها عنوان واحد لكل لغة: ينفع تتبعت، تتعمل cache، وتتأرشف. السيشن لسه موجود كخيار مقفول، للترحيل بس.
- مفيش خط بيتحمّل إلا لما تطلبه. `font.key` بيختار من قائمة خطوط عربية بتظهر كويس فعلًا، أو تحدد `font.family` و`font.css_url` لأي خط عندك.
- ملف رسائل التحقق اتشال. كان 26 سطر من أصل مئة قاعدة. استخدم `laravel-lang/common`، كامل ومتحدّث.

### الراوت

```php
use MohamedHaroun\RtlStarter\Http\Middleware\SetLocale;

Route::middleware(SetLocale::class)->prefix('{locale}')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/products/{product}', ProductController::class)->name('products.show');
});
```

الميدلوير بيقرأ `{locale}`، بيظبط `app()->setLocale()`، وبيرجّع 404 لأي لغة مش في `config('rtl-starter.locales')`.

لو مجموعة الراوتات متسجلة بعد راوتات تانية، ضيف `->whereIn('locale', config('rtl-starter.locales'))` عشان رابط زي `/about` ميتقريش كلغة.

### مبدّل اللغة

```blade
@foreach (\MohamedHaroun\RtlStarter\Locale::urls() as $locale => $url)
    <a href="{{ $url }}">{{ $locale === 'ar' ? 'العربية' : 'English' }}</a>
@endforeach
```

`Locale::switchUrl('en')` بيرجّع نفس الصفحة بالإنجليزي، وبيحافظ على الـ query string. ونفس الدالة تنفع لوسوم `hreflang`.

### الاتجاه

```blade
<html lang="{{ app()->getLocale() }}" dir="@dir">
```

`@dir` بيطبع `rtl` للعربي والعبري والفارسي والأردي والكردي وغيرهم، و`ltr` لأي لغة تانية.

### الخطوط

افتراضيًا مفيش خط بيتحمّل، والـ CSS بيرجع لخطوط النظام. تلات طرق:

1. خط من القائمة: `'font' => ['key' => 'cairo', 'weights' => [400, 600]]`. في الجدول فوق 12 خط كلهم عندهم مجموعة عربية على Google Fonts، مع ملاحظة كل واحد يصلح لإيه.
2. خط Google برّه القائمة: `Fonts::cssUrl()` و`Fonts::link()` بياخدوا أي مفتاح من القائمة، وبيرجّعوا الـ URL أو وسوم الـ `<head>` جاهزة.
3. خطك انت: `'family' => 'GE Dinar One'` و`'css_url' => '/fonts/dinar.css'` مع قواعد `@font-face` عندك. مفيش أي طلب لـ Google في الحالة دي.

أي خط تختاره، الـ stack بينتهي بـ Tahoma وSegoe UI وNoto Sans Arabic، فالعربي يظهر حتى لو الخط اتأخر أو اتمنع.

### رسائل التحقق

```bash
composer require laravel-lang/common
php artisan lang:add ar
```

### اللي الحزمة مش بتعمله

- مفيش ترجمات جاهزة، ولا ربط مع Tailwind أو Bootstrap. استخدم خصائص Tailwind المنطقية (`ms-4` و`ps-4` و`text-start`) بدل `ml-4` و`pl-4` و`text-left`.
- مفيش تبديل اتجاه من غير طلب للسيرفر، ولا تخمين اتجاه من النص. الحقول اللي المستخدم بيكتبها محتاجة `dir="auto"` لوحدها.
- مفيش اختيار لغة تلقائي من `Accept-Language`. الرابط هو اللي بيحدد.

### الاختبارات

```bash
composer install && vendor/bin/phpunit
```

35 اختبار، شغالة على Laravel 12.75 و13.45.

### الترقية من 1.x

1. `?lang=` لوحده مبقاش بيغيّر اللغة. ضيف البادئة والميدلوير، أو فعّل `session_fallback`.
2. الـ layout مبقاش بيحمّل Cairo. حط `font.key` بـ `cairo` لو عايز الشكل القديم.
3. ملف رسائل التحقق وtag `rtl-starter-lang` اتشالوا.
4. `config('rtl-starter.locales')` بقى قائمة السماح للراوت كمان، مش للـ `?lang=` بس.
