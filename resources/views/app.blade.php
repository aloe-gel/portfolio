<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('portfolio-icon.svg') }}">
    @inertiaHead
    @if(empty($__inertiaSsrResponse?->head) || ! str_contains($__inertiaSsrResponse->head, '<title'))
        <title inertia>{{ isset($seo) ? ($seo['title'] === $seo['site'] ? $seo['title'] : $seo['title'].' | '.$seo['site']) : config('app.name') }}</title>
    @endif
    <meta name="robots" content="{{ ($seo['indexable'] ?? false) ? 'index, follow' : 'noindex, nofollow' }}">
    @isset($seo)
        <meta name="description" content="{{ $seo['description'] }}">
        <link rel="canonical" href="{{ $seo['canonical'] }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $seo['title'] }}">
        <meta property="og:description" content="{{ $seo['description'] }}">
        <meta property="og:url" content="{{ $seo['canonical'] }}">
        <meta property="og:site_name" content="{{ $seo['site'] }}">
        <meta property="og:image" content="{{ $seo['image'] }}">
        <meta name="twitter:card" content="summary_large_image">
    @endisset
    @if(!empty($structured))
        <script type="application/ld+json">{!! json_encode($structured, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
    @endif
    <script @if(Vite::cspNonce()) nonce="{{ Vite::cspNonce() }}" @endif>
        try {
            const theme = localStorage.getItem('portfolio-theme');
            document.documentElement.classList.toggle('dark', theme !== 'light');
        } catch {}
    </script>
    @vite('resources/js/app.ts')
</head>
<body>
    @inertia
</body>
</html>
