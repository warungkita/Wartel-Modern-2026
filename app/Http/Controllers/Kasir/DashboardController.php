<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Santri;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        
        $myTransactions = Transaction::with(['voucher', 'santri'])
            ->where('user_id', auth()->id())
            ->whereDate('created_at', $today)
            ->latest()
            ->get();
            
        $totalRevenueToday = $myTransactions->sum('amount');
        $totalVouchersToday = $myTransactions->count();

        return view('kasir.dashboard', compact('myTransactions', 'totalRevenueToday', 'totalVouchersToday'));
    }
}
