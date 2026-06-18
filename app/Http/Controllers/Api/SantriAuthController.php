<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SantriAuthController extends Controller
{
    /**
     * Login santri from tablet
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $santri = Santri::where('username', $request->username)->first();

        if (!$santri || !Hash::check($request->password, $santri->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah',
            ], 401);
        }

        if (!$santri->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Akun santri tidak aktif',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'santri' => [
                'id' => $santri->id,
                'name' => $santri->name,
                'username' => $santri->username,
                'no_wa_ortu' => $santri->no_wa_ortu,
                'kelas' => $santri->kelas,
                'kamar' => $santri->kamar,
            ],
        ]);
    }

    /**
     * Update santri password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:4',
        ]);

        $santri = Santri::find($request->santri_id);

        if (!Hash::check($request->old_password, $santri->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password lama salah',
            ], 400);
        }

        $santri->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah',
        ]);
    }
}
