<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\VoucherService;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function __construct(
        private VoucherService $voucherService
    ) {}

    /**
     * Validate a voucher code from tablet
     */
    public function validate(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'santri_id' => 'required|exists:santris,id',
        ]);

        $voucher = $this->voucherService->validateCode($request->code);

        if (!$voucher) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode voucher tidak valid atau sudah habis',
            ], 404);
        }

        // Check ownership
        if ((int) $voucher->santri_id !== (int) $request->santri_id) {
            return response()->json([
                'valid' => false,
                'message' => 'Voucher ini bukan milik Anda',
            ], 403);
        }

        return response()->json([
            'valid' => true,
            'voucher' => [
                'id' => $voucher->id,
                'code' => $voucher->code,
                'total_duration_minutes' => $voucher->total_duration_minutes,
                'remaining_seconds' => $voucher->remaining_seconds,
                'used_duration_seconds' => $voucher->used_duration_seconds,
            ],
        ]);
    }
}
