<?php

namespace App\Services;

use App\Models\Voucher;
use Illuminate\Support\Str;

class VoucherService
{
    /**
     * Generate a unique voucher code
     */
    public function generateCode(int $length = 6): string
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (Voucher::where('code', $code)->exists());

        return $code;
    }

    /**
     * Create a single voucher
     */
    public function createVoucher(int $durationMinutes, int $price = 0): Voucher
    {
        return Voucher::create([
            'code' => $this->generateCode(),
            'total_duration_minutes' => $durationMinutes,
            'price' => $price,
            'status' => 'active',
        ]);
    }

    /**
     * Generate vouchers in batch
     */
    public function generateBatch(int $count, int $durationMinutes, int $price = 0): array
    {
        $vouchers = [];

        for ($i = 0; $i < $count; $i++) {
            $vouchers[] = $this->createVoucher($durationMinutes, $price);
        }

        return $vouchers;
    }

    /**
     * Validate a voucher code and return voucher if usable
     */
    public function validateCode(string $code): ?Voucher
    {
        $voucher = Voucher::where('code', strtoupper($code))->first();

        if (!$voucher) {
            return null;
        }

        if (!$voucher->isUsable()) {
            return null;
        }

        return $voucher;
    }
}
