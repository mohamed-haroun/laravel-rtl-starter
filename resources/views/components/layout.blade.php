@props([
    'title' => null,
    'font' => null,
    'weights' => null,
])

@php
    $locale = app()->getLocale();
    $fontKey = $font ?? config('rtl-starter.font.key');
    $customFamily = config('rtl-starter.font.family');
    $cssUrl = config('rtl-starter.font.css_url');
    $weights = $weights ?? (array) config('rtl-starter.font.weights', [400, 600]);
    $family = $customFamily ?: ($fontKey ? \MohamedHaroun\RtlStarter\Fonts::family($fontKey) : null);
    $stack = config('rtl-starter.font.stack') ?: \MohamedHaroun\RtlStarter\Fonts::stackFor($family);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ \MohamedHaroun\RtlStarter\Direction::dir($locale) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @if ($cssUrl)
        <link rel="stylesheet" href="{{ $cssUrl }}">
    @elseif ($fontKey)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="{{ \MohamedHaroun\RtlStarter\Fonts::cssUrl($fontKey, $weights) }}" rel="stylesheet">
    @endif
    <style>
        :root { --app-font: {!! $stack !!}; }
        body { font-family: var(--app-font); }
    </style>
    {{ $head ?? '' }}
</head>
<body>
    {{ $slot }}
</body>
</html>
