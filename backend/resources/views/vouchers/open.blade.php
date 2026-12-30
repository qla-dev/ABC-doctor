<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>ABC Doctors Voucher</title>
    <style>
        body { margin: 0; padding: 24px; min-height: 100vh; box-sizing: border-box; display: grid; place-items: center; background: #0d1a31; color: #f6f8fc; font: 16px/1.55 system-ui, sans-serif; }
        main { width: min(100%, 450px); }
        h1 { line-height: 1.12; }
        p { color: #bbcae2; }
        a { display: inline-block; padding: 12px 22px; margin-top: 10px; border-radius: 12px; background: #dceaff; color: #0e3471; font-weight: 700; }
    </style>
</head>
<body>
    <main>
        <h1>ABC Doctors Voucher</h1>
        <p>If ABC Doctors doesn’t open automatically, tap the button below. Sign in and confirm your voucher in the app.</p>
        <a id="open-app" href="{{ $appLink }}">Open ABC Doctors</a>
        <p>Need the app? Install it and scan the same QR code again.</p>
        <a href="https://apps.apple.com/app/id6813987364">App Store</a>
    </main>
    <script>
        const mobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent)
            || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        if (mobile && document.visibilityState === 'visible') {
            window.location.href = document.getElementById('open-app').href;
        }
    </script>
</body>
</html>
