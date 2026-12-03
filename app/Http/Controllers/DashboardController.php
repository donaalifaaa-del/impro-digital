<?php

namespace App\Http\Controllers;


use App\Models\Absensi;
use App\Models\Laporan;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $hariIni = Carbon::today();

        $hadir = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->where('status', 'hadir')
            ->count();

        $terlambat = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->where('status', 'terlambat')
            ->count();

        $izin = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->where('status', 'izin')
            ->count();

        $tidakHadir = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->where('status', 'tidak_hadir')
            ->count();

        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->first();

        $laporanTerbaru = Laporan::where('user_id', $user->id)
            ->latest('tanggal')
            ->take(5)
            ->get();

        // Riwayat absensi
        $riwayatAbsensi = Absensi::with('jadwal')
            ->where('user_id', $user->id)
            ->latest('tanggal')
            ->latest('jam_masuk')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'hadir',
            'terlambat',
            'izin',
            'tidakHadir',
            'absensiHariIni',
            'laporanTerbaru',
            'riwayatAbsensi'
        ));
    }
}