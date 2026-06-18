<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Exports\TransactionExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'santri', 'voucher'])->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('santri', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('voucher', function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(20);
        $totalRevenue = $query->sum('amount');
        $totalTransactions = $query->count();

        return view('admin.transactions.index', compact('transactions', 'totalRevenue', 'totalTransactions'));
    }

    public function export(Request $request)
    {
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        $search = $request->search;

        $filename = 'transaksi';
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
            new TransactionExport($dateFrom, $dateTo, $search, auth()->user()->name),
            $filename
        );
    }
}
