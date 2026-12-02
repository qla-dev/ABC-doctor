@php($landingBuild = is_file(public_path('landing-release/manifest.json')) ? 'landing-release' : 'landing')
<!doctype html>
<html lang="bs">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#090e1a">
        <meta name="description" content="Uči medicinu uz ABC Doctors. Čitaj priručnik, provjeri znanje i vježbaj razgovor sa simuliranim pacijentom.">
        <meta property="og:title" content="ABC Doctors · Uči klinički">
        <meta property="og:description" content="Medicinski priručnik, testovi, kartice i simulirani pacijenti.">
        <meta property="og:type" content="website">
        <link rel="icon" type="image/png" href="{{ asset($landingBuild.'/icon.png') }}">
        <title>ABC Doctors · Uči klinički</title>
        @vite('src/main.jsx', $landingBuild)
    </head>
    <body>
        <div id="root" data-admin-url="{{ route('filament.admin.pages.dashboard') }}"
            data-legal-base="{{ url('/') }}"></div>
        <noscript>Uključi JavaScript za prikaz stranice ABC Doctors. <a href="{{ route('filament.admin.pages.dashboard') }}">Administracija</a></noscript>
    </body>
</html>
