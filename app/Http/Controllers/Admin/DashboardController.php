<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Voucher;
use App\Models\CallSession;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        app(\App\Services\TimerService::class)->cleanOrphanedSessions();

        $devices = Device::with(['sessions' => function ($q) {
            $q->whereNull('ended_at')->with(['voucher', 'santri']);
        }])->get();

        $stats = [
            'total_vouchers' => Voucher::count(),
            'active_vouchers' => Voucher::where('status', 'active')->count(),
            'total_sessions_today' => CallSession::whereDate('started_at', today())->count(),
            'active_sessions' => CallSession::whereNull('ended_at')->count(),
            'revenue_today' => Transaction::whereDate('created_at', today())->sum('amount'),
        ];

        return view('admin.dashboard', compact('devices', 'stats'));
    }
}
