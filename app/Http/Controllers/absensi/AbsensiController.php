<?php

namespace App\Http\Controllers\absensi;

use App\Http\Controllers\Controller;
use App\Models\absensi\Absensi;
use App\Models\user\Shift;
use App\Models\user\UserShift;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensi = Absensi::all();
        return response()->json([
            'success' => true,
            'message' => 'Get Data Berhasil',
            'data' => $absensi
        ]);
    }

    public function cekin()
    {
        $userId = auth()->id(); // ID user yang login
        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');

        // 1. Cek jadwal user hari ini
        $userShift = UserShift::where('user_id', $userId)
            ->whereDate('berlaku_mulai', '<=', $today)
            ->whereDate('berlaku_sampai', '>=', $today)
            ->first();

        if (!$userShift) {
            return response()->json([
                'message' => 'tidak ada jadwal hari ini'
            ], 404);
        } else {
            $shift = Shift::find($userShift->shift_id);

            if (!$shift) {
                return response()->json([
                    'message' => 'shift tidak ditemukan'
                ], 404);
            } else {
                if ($currentTime < $shift->jam_masuk) {
                    return response()->json([
                        'message' => 'berhasil melakukan absen cekin'
                    ], 200);
                } else {
                    return response()->json([
                        'message' => 'anda terlambat, tidak bisa cekin'
                    ], 400);
                }
            }
        }
    }
}
