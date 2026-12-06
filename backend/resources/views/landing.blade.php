@php
    use App\Support\PublicSiteLanguage;

    $landingBuild = is_file(public_path('landing-release/manifest.json')) ? 'landing-release' : 'landing';
    $requestedLanguage = $locale ?? request()->query('lang');
    $language = PublicSiteLanguage::resolve($requestedLanguage);
    $site = trans('legal.site', [], $language);
    $homeUrls = array_map(fn ($code) => route('landing.localized', ['locale' => $code]), PublicSiteLanguage::ROUTES);
@endphp
<!doctype html>
<html lang="{{ $language }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#090e1a">
        <meta name="description" content="{{ $site['description'] }}">
        <meta property="og:title" content="{{ $site['title'] }}">
        <meta property="og:description" content="{{ $site['description'] }}">
        <meta property="og:type" content="website">
        <link rel="canonical" href="{{ $homeUrls[$language] }}">
        @foreach ($homeUrls as $code => $href)
            <link rel="alternate" hreflang="{{ $code }}" href="{{ $href }}">
        @endforeach
        <link rel="icon" type="image/png" href="{{ asset($landingBuild.'/icon.png') }}">
        <title>{{ $site['title'] }}</title>
        @vite('src/main.jsx', $landingBuild)
    </head>
    <body>
        <div id="root" data-admin-url="{{ route('filament.admin.pages.dashboard') }}"
            data-language="{{ is_string($requestedLanguage) ? $language : '' }}"
            data-home-urls="{{ json_encode($homeUrls) }}"></div>
        <noscript>{{ $site['noscript'] }}
            @foreach (trans('legal.pages', [], $language) as $name => $document)
                <a href="{{ route('legal.localized.'.$name, ['locale' => PublicSiteLanguage::ROUTES[$language]]) }}">{{ $document['title'] }}</a>
            @endforeach
        </noscript>
    </body>
</html>
