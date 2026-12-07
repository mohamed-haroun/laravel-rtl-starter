@props(['title' => config('app.name')])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="@dir">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', system-ui, sans-serif; }
    </style>
    {{ $head ?? '' }}
</head>
<body>
    {{ $slot }}
</body>
</html>
