@php
    use App\Support\PublicSiteLanguage;

    $language = PublicSiteLanguage::resolve($locale ?? request()->query('lang'));
    $pages = trans('legal.pages', [], $language);
    $document = $pages[$page];
    $email = 'info@qla.dev';
    $localizedRoute = fn ($name, $code) => route($name, ['locale' => PublicSiteLanguage::ROUTES[$code]]);
@endphp
<!doctype html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#090e1a">
    <meta name="description" content="{{ $document['intro'] }}">
    <link rel="canonical" href="{{ $localizedRoute('legal.localized.'.$page, $language) }}">
    @foreach (PublicSiteLanguage::NAMES as $code => $label)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ $localizedRoute('legal.localized.'.$page, $code) }}">
    @endforeach
    <link rel="icon" type="image/png" href="{{ asset('landing/icon.png') }}">
    <title>{{ $document['title'] }} · ABC Doctors</title>
    <style>
        :root { color-scheme: dark; background: #090e1a; color: #edf2ff; font: 16px/1.66 system-ui, sans-serif; }
        * { box-sizing: border-box; }
        body { max-width: 53rem; margin: auto; padding: 1.5rem clamp(1.25rem, 5vw, 3.5rem) 3rem; }
        header, nav, footer { display: flex; align-items: center; flex-wrap: wrap; gap: .7rem 1.15rem; }
        header { justify-content: space-between; padding-bottom: 1.6rem; border-bottom: 1px solid #2c3b56; }
        header > a { font-size: 1.2rem; color: #edf2ff; text-decoration: none; font-weight: 800; }
        a { color: #a4caff; text-underline-offset: .23em; }
        a:focus-visible { outline: 2px solid #a4caff; outline-offset: 4px; }
        nav a[aria-current] { color: #edf2ff; font-weight: 700; }
        main { padding-block: 2.5rem; }
        h1 { font-size: clamp(2.2rem, 7vw, 3.75rem); letter-spacing: -.045em; line-height: 1.1; margin: 0 0 1.2rem; }
        h2 { font-size: 1.35rem; margin: 2rem 0 .65rem; }
        p { color: #c6d4ec; margin: .5rem 0; }
        .action { display: inline-block; margin: 1rem 0 .4rem; padding: .7rem 1rem; border-radius: .45rem; background: #a4caff; color: #080e1b; font-weight: 800; text-decoration: none; }
        footer { border-top: 1px solid #2c3b56; padding-top: 1.3rem; }
    </style>
</head>
<body>
    <header>
        <a href="{{ $localizedRoute('landing.localized', $language) }}">ABC Doctors</a>
        <nav aria-label="{{ trans('legal.language', [], $language) }}">
            @foreach (PublicSiteLanguage::NAMES as $code => $label)
                <a lang="{{ $code }}" @if ($code === $language) aria-current="page" @endif href="{{ $localizedRoute('legal.localized.'.$page, $code) }}">{{ $label }}</a>
            @endforeach
        </nav>
    </header>
    <main>
        <h1>{{ $document['title'] }}</h1>
        <p>{{ $document['intro'] }}</p>
        @if (isset($document['action']))
            <a class="action" href="mailto:{{ $email }}?subject={{ rawurlencode($document['subject']) }}">{{ $document['action'] }}</a>
            <p>{{ $email }}</p>
        @endif
        @foreach ($document['sections'] as $heading => $paragraphs)
            <section>
                <h2>{{ $heading }}</h2>
                @foreach ($paragraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </section>
        @endforeach
        <p><a href="mailto:{{ $email }}">{{ $email }}</a></p>
        @if ($page === 'terms')
            <p><a href="https://www.apple.com/legal/internet-services/itunes/dev/stdeula/">{{ trans('legal.apple_eula', [], $language) }}</a></p>
        @elseif ($page === 'delete-account')
            <p><a href="https://account.apple.com/">{{ trans('legal.apple_account', [], $language) }}</a></p>
        @endif
    </main>
    <footer>
        <nav aria-label="ABC Doctors">
            @foreach ($pages as $name => $entry)
                <a @if ($name === $page) aria-current="page" @endif href="{{ $localizedRoute('legal.localized.'.$name, $language) }}">{{ $entry['title'] }}</a>
            @endforeach
        </nav>
    </footer>
</body>
</html>
