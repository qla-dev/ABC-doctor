<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>ABC Doctors Gift Voucher</title>
    <style>
        @page { margin: 37pt; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #172944; font-size: 10pt; }
        .hero { background: #142e55; color: white; text-align: center; padding-top: 23pt; }
        .brand { color: #b5cdf8; font-size: 10pt; font-weight: bold; letter-spacing: 2pt; }
        h1 { font-size: 33pt; margin: 10pt 20pt 0; }
        .reward { color: #d7e7ff; font-size: 18pt; margin: 10pt 18pt 18pt; }
        .doctors { display: block; width: 100%; }
        .redeem { border: 1pt solid #d9e2ef; padding: 18pt; margin-top: 18pt; }
        table { width: 100%; border-collapse: collapse; }
        .text { padding-left: 14pt; }
        .qr { width: 108pt; height: 108pt; }
        h2 { font-size: 16pt; margin: 0 0 6pt; }
        p { margin: 6pt 0; line-height: 1.5; }
        a { color: #15498d; font-weight: bold; }
        .code { font-family: 'DejaVu Sans Mono', monospace; font-size: 9pt; }
        .note { color: #516681; font-size: 9pt; margin-top: 14pt; }
    </style>
</head>
<body>
    <div class="hero">
        <div class="brand">ABC DOCTORS</div>
        <h1>Gift Voucher</h1>
        <p class="reward">{{ $voucher->rewardLabel() }}</p>
        <img class="doctors" src="{{ $doctors }}" alt="Four fictional doctors">
    </div>
    <div class="redeem">
        <table><tr>
            <td style="width: 108pt;"><a href="{{ $link }}"><img class="qr" src="{{ $qr }}" alt="Voucher redemption QR code"></a></td>
            <td class="text">
                <h2>Scan to redeem</h2>
                <p>Open ABC Doctors, sign in and confirm the voucher. You can also enter the code on the voucher screen.</p>
                <p class="code">{{ strtoupper(implode('-', str_split($voucher->code, 4))) }}</p>
                <a href="{{ $link }}">Open voucher</a>
            </td>
        </tr></table>
    </div>
    <p class="note">Complimentary voucher. Redeemable once. No payment is required.
        @if ($voucher->expires_at)
            Redeem before {{ $voucher->expires_at->utc()->format('j F Y, H:i') }} UTC.
        @endif
    </p>
</body>
</html>
