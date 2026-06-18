<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Exports\KasirTransactionExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        // Only fetch transactions for the currently authenticated Kasir
        $query = Transaction::with(['user', 'santri', 'voucher'])
            ->where('user_id', auth()->id())
            ->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('santri', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('voucher', function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%");
                });
            });
        }

        $transactions = $query->paginate(20);
        
        // Calculate total revenue from the filtered results, cloning to avoid impacting pagination
        $totalRevenue = (clone $query)->sum('amount');

        return view('kasir.transactions.index', compact('transactions', 'totalRevenue'));
    }

    public function export(Request $request)
    {
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        $search = $request->search;

        $filename = 'penjualan_kasir';
        if ($dateFrom && $dateTo) {
            $filename .= "_{$dateFrom}_sd_{$dateTo}";
        } elseif ($dateFrom) {
            $filename .= "_dari_{$dateFrom}";
        } elseif ($dateTo) {
            $filename .= "_sampai_{$dateTo}";
        } else {
            $filename .= '_semua_' . now()->format('Y-m-d');
        }
        $filename .= '.xlsx';

        return Excel::download(
            new KasirTransactionExport(auth()->id(), $dateFrom, $dateTo, $search, auth()->user()->name),
            $filename
        );
    }

    public function print(Transaction $transaction)
    {
        // Ensure kasir can only print their own transactions
        abort_if((int) $transaction->user_id !== (int) auth()->id(), 403, 'Unauthorized access to transaction.');

        $transaction->load(['santri', 'voucher']);
        
        return view('kasir.print', compact('transaction'));
    }
}
