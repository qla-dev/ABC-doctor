@php($landingBuild = is_file(public_path('landing-release/manifest.json')) ? 'landing-release' : 'landing')
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f6f9fd">
        <meta name="description" content="Study medicine with ABC Doctor. Explore the handbook, test your knowledge, and practice clinical reasoning with Mark.">
        <meta property="og:title" content="ABC Doctor · Learn medicine by doing">
        <meta property="og:description" content="A medical handbook, active recall, and simulated patients in one study app.">
        <meta property="og:type" content="website">
        <link rel="icon" type="image/png" href="{{ asset($landingBuild.'/icon.png') }}">
        <title>ABC Doctor · Learn medicine by doing</title>
        @vite('src/main.jsx', $landingBuild)
    </head>
    <body>
        <div id="root" data-admin-url="{{ route('filament.admin.pages.dashboard') }}"></div>
        <noscript>Enable JavaScript to explore ABC Doctor. <a href="{{ route('filament.admin.pages.dashboard') }}">Admin panel</a></noscript>
    </body>
</html>
