<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\VoucherRedemption;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function redeem(Request $request, VoucherRedemption $vouchers): JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:64']]);
        $code = strtolower(preg_replace('/[\s-]+/', '', $data['code']));
        abort_unless(preg_match('/\A[a-f0-9]{24}\z/', $code), 422, 'Enter a valid voucher code.');

        $voucher = $vouchers->redeem($request->user(), $code);

        return ApiResponse::ok([
            'kind' => $voucher->kind,
            'plan' => $voucher->plan,
            'amount' => $voucher->amount,
            'starts_at' => $voucher->plan_starts_at?->toIso8601String(),
            'ends_at' => $voucher->plan_ends_at?->toIso8601String(),
        ], 'Voucher redeemed.');
    }
}
