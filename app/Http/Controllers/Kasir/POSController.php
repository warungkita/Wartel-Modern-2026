<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use App\Models\Voucher;
use App\Models\Transaction;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class POSController extends Controller
{
    public function index()
    {
        // Get all active santris for the dropdown
        $santris = Santri::where('status', 'active')->orderBy('name')->get();
        
        // Get all available vouchers that haven't been assigned
        $availableVouchers = Voucher::whereNull('santri_id')
            ->where('status', 'active')
            ->orderBy('created_at', 'asc')
            ->get();

        // Group vouchers into distinct packages by duration and price
        $packages = [];
        foreach ($availableVouchers as $voucher) {
            $key = $voucher->total_duration_minutes . '_' . $voucher->price;
            if (!isset($packages[$key])) {
                $packages[$key] = [
                    'id' => $key,
                    'duration' => $voucher->total_duration_minutes,
                    'price' => $voucher->price,
                    'stock' => 0,
                    'vouchers' => []
                ];
            }
            $packages[$key]['stock']++;
            $packages[$key]['vouchers'][] = $voucher->id;
        }

        // Convert grouped packages to display array and sort by duration
        $voucherPackages = array_values($packages);
        usort($voucherPackages, function($a, $b) {
            return $a['duration'] <=> $b['duration'];
        });

        // Get Session Fee from Settings (default 500)
        $sessionFeeSetting = Setting::where('key', 'session_fee')->first();
        $sessionFee = $sessionFeeSetting ? $sessionFeeSetting->value : 500;

        return view('kasir.pos', compact('santris', 'voucherPackages', 'sessionFee'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'voucher_id' => 'required|exists:vouchers,id',
        ]);

        $voucher = Voucher::where('id', $request->voucher_id)
            ->whereNull('santri_id')
            ->where('status', 'active')
            ->firstOrFail();

        // Assign to Santri
        $voucher->update([
            'santri_id' => $request->santri_id,
        ]);

        // Record Transaction
        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'santri_id' => $request->santri_id,
            'voucher_id' => $voucher->id,
            'amount' => $voucher->price ?? 0,
        ]);

        return redirect()->back()
            ->with('success', 'Voucher berhasil diserahkan ke Santri!')
            ->with('print_transaction_id', $transaction->id);
    }
}
