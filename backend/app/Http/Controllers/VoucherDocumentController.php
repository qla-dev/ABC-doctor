<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Dompdf\Dompdf;
use Symfony\Component\HttpFoundation\Response;

class VoucherDocumentController extends Controller
{
    public function open(string $code): Response
    {
        return response()->view('vouchers.open', [
            'appLink' => 'abcdoctor://voucher?code='.rawurlencode($code),
        ], headers: ['Cache-Control' => 'no-store', 'Referrer-Policy' => 'no-referrer', 'X-Robots-Tag' => 'noindex, nofollow']);
    }

    public function pdf(Voucher $voucher): Response
    {
        $link = 'https://app.abc-doctors.com'.route('vouchers.open', ['code' => $voucher->code], false);
        $qr = (new QRCode(new QROptions(['svgUseFillAttributes' => true])))->render($link);
        $doctors = 'data:image/jpeg;base64,'.base64_encode(file_get_contents(resource_path('images/voucher-doctors.jpg')));

        $pdf = new Dompdf();
        $pdf->setPaper('A4');
        $pdf->loadHtml(view('vouchers.pdf', compact('voucher', 'qr', 'doctors', 'link'))->render(), 'UTF-8');
        $pdf->render();

        return response($pdf->output(), headers: [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="abc-doctors-voucher-'.$voucher->id.'.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
