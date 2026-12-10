<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Mengambil presensi peserta untuk hari ini
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', now()->toDateString())
            ->latest('id')
            ->first();

        // Mengambil 5 laporan kerja terbaru
        $laporanTerbaru = Laporan::where('user_id', $user->id)
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'absensiHariIni',
            'laporanTerbaru'
        ));
    }
}
