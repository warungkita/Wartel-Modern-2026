<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallSession;
use App\Exports\SessionExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $query = CallSession::with(['voucher', 'device', 'santri'])->latest('started_at');

        if ($request->filled('device_id')) {
            $query->where('device_id', $request->device_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('started_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('started_at', '<=', $request->date_to);
        }

        $sessions = $query->paginate(20);

        return view('admin.sessions.index', compact('sessions'));
    }

    public function export(Request $request)
    {
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        $deviceId = $request->device_id;

        $filename = 'sesi_panggilan';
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
            new SessionExport($dateFrom, $dateTo, $deviceId),
            $filename
        );
    }
}
