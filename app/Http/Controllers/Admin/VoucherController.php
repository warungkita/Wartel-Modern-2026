<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Services\VoucherService;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function __construct(
        private VoucherService $voucherService
    ) {}

    public function index(Request $request)
    {
        $query = Voucher::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->search . '%');
        }

        $vouchers = $query->paginate(20);

        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:single,batch',
            'duration_minutes' => 'required|integer|min:1',
            'price' => 'required|integer|min:0',
            'count' => 'required_if:mode,batch|integer|min:1|max:100',
        ]);

        if ($request->mode === 'batch') {
            $vouchers = $this->voucherService->generateBatch(
                $request->count,
                $request->duration_minutes,
                $request->price
            );
            return redirect()->route('admin.vouchers.index')
                ->with('success', "Berhasil membuat {$request->count} voucher.");
        }

        $voucher = $this->voucherService->createVoucher(
            $request->duration_minutes,
            $request->price
        );

        return redirect()->route('admin.vouchers.index')
            ->with('success', "Voucher {$voucher->code} berhasil dibuat.");
    }

    public function toggleStatus(Voucher $voucher)
    {
        $newStatus = $voucher->status === 'disabled' ? 'active' : 'disabled';

        // Prevent re-enabling depleted vouchers
        if ($voucher->status === 'depleted') {
            return back()->with('error', 'Voucher yang sudah habis tidak bisa diaktifkan kembali.');
        }

        $voucher->update(['status' => $newStatus]);

        return back()->with('success', "Voucher {$voucher->code} status diubah ke {$newStatus}.");
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return back()->with('success', "Voucher {$voucher->code} berhasil dihapus.");
    }
}
