<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CallSession;
use App\Models\Voucher;
use App\Services\TimerService;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function __construct(
        private TimerService $timerService
    ) {}

    /**
     * Start a new call session
     */
    public function start(Request $request)
    {
        $request->validate([
            'voucher_id' => 'required|exists:vouchers,id',
            'santri_id' => 'required|exists:santris,id',
        ]);

        $device = $request->attributes->get('device');
        $voucher = Voucher::findOrFail($request->voucher_id);

        // Check voucher is still usable
        if (!$voucher->isUsable()) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher sudah habis atau tidak aktif',
            ], 422);
        }

        // Check device not already in use
        if ($device->activeSession()) {
            return response()->json([
                'success' => false,
                'message' => 'Device sedang digunakan',
            ], 422);
        }

        $session = $this->timerService->startSession($voucher, $device, $request->santri_id);

        return response()->json([
            'success' => true,
            'session' => [
                'id' => $session->id,
                'room_code' => $session->room_code,
                'status' => $session->status_panggilan,
                'remaining_seconds' => $session->remaining_seconds,
                'started_at' => $session->started_at->toISOString(),
            ],
        ], 201);
    }

    /**
     * Session heartbeat - sync timer with server
     */
    public function heartbeat(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:call_sessions,id',
        ]);

        $session = CallSession::findOrFail($request->session_id);

        if (!$session->isActive()) {
            return response()->json([
                'remaining_seconds' => 0,
                'status' => 'ended',
            ]);
        }

        $result = $this->timerService->processHeartbeat($session);

        return response()->json($result);
    }

    /**
     * End a session
     */
    public function end(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:call_sessions,id',
            'reason' => 'required|in:user_stop,admin_stop,time_up,error',
        ]);

        $session = CallSession::findOrFail($request->session_id);

        if (!$session->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Session sudah berakhir',
            ], 422);
        }

        $session = $this->timerService->endSession($session, $request->reason);

        return response()->json([
            'success' => true,
            'session' => [
                'id' => $session->id,
                'duration_seconds' => $session->duration_seconds,
                'end_reason' => $session->end_reason,
                'voucher_remaining_seconds' => $session->voucher->remaining_seconds,
            ],
        ]);
    }

    /**
     * Get remaining time for active session
     */
    public function remaining(CallSession $session)
    {
        return response()->json([
            'session_id' => $session->id,
            'remaining_seconds' => $this->timerService->getRemainingSeconds($session),
            'status' => $session->isActive() ? 'active' : 'ended',
        ]);
    }

    /**
     * Webhook when the receiver joins the Jitsi room
     */
    public function receiverJoined(Request $request, $roomCode)
    {
        $session = CallSession::where('room_code', $roomCode)
            ->where('status_panggilan', 'waiting')
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Session not found or already connected'
            ], 404);
        }

        $session = $this->timerService->receiverJoined($session);

        return response()->json([
            'success' => true,
            'status' => $session->status_panggilan,
        ]);
    }

    /**
     * Get call history for a Santri
     */
    public function history(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'voucher_id' => 'nullable|exists:vouchers,id',
        ]);

        $query = CallSession::with('voucher')
            ->where('santri_id', $request->santri_id)
            ->whereNotNull('ended_at')
            ->orderBy('created_at', 'desc');

        if ($request->has('voucher_id')) {
            $query->where('voucher_id', $request->voucher_id);
        }

        $history = $query->paginate(20)->through(function ($session) {
            return [
                'id' => $session->id,
                'voucher_code' => $session->voucher->code,
                'status' => $session->status_panggilan,
                'duration_seconds' => $session->duration_seconds,
                'end_reason' => $session->end_reason,
                'started_at' => $session->started_at->toISOString(),
                'ended_at' => $session->ended_at->toISOString(),
            ];
        });

        return response()->json([
            'success' => true,
            'history' => $history->items(),
            'pagination' => [
                'current_page' => $history->currentPage(),
                'last_page' => $history->lastPage(),
                'total' => $history->total()
            ]
        ]);
    }
}
