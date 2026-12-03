<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\RekapService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RekapController extends Controller
{
    public function index(
        Request $request,
        RekapService $rekapService
    ) {
        $tanggalMulai = $request->input(
            'tanggal_mulai',
            Carbon::now()->startOfMonth()->format('Y-m-d')
        );

        $tanggalSelesai = $request->input(
            'tanggal_selesai',
            Carbon::now()->endOfMonth()->format('Y-m-d')
        );

        $userId = $request->input('user_id');

        /*
        |--------------------------------------------------------------------------
        | Filter presensi yang sesuai penugasan resmi
        |--------------------------------------------------------------------------
        */

        $filterAbsensiResmi = function ($query) use (
            $tanggalMulai,
            $tanggalSelesai
        ) {
            return $query
                ->whereBetween('tanggal', [
                    $tanggalMulai,
                    $tanggalSelesai,
                ])
                ->whereExists(function ($subquery) {
                    $subquery
                        ->selectRaw('1')
                        ->from('jadwal_intern as ji')
                        ->whereColumn(
                            'ji.user_id',
                            'absensi.user_id'
                        )
                        ->whereColumn(
                            'ji.tanggal',
                            'absensi.tanggal'
                        )
                        ->whereColumn(
                            'ji.jadwal_id',
                            'absensi.jadwal_id'
                        );
                });
        };

        /*
        |--------------------------------------------------------------------------
        | Query presensi resmi
        |--------------------------------------------------------------------------
        */

        $query = $filterAbsensiResmi(
            \App\Models\Absensi::query()
        );

        if ($userId) {
            $query->where('user_id', $userId);
        }

        /*
        |--------------------------------------------------------------------------
        | Ringkasan presensi
        |--------------------------------------------------------------------------
        */

        $ringkasan = [
            'hadir' => (clone $query)
                ->where('status', 'hadir')
                ->count(),

            'terlambat' => (clone $query)
                ->where('status', 'terlambat')
                ->count(),

            'izin' => (clone $query)
                ->where('status', 'izin')
                ->count(),

            'tidak_hadir' => (clone $query)
                ->where('status', 'tidak_hadir')
                ->count(),

            'total_terlambat' => (clone $query)
                ->where('status', 'terlambat')
                ->sum('menit_terlambat'),
        ];

        /*
        |--------------------------------------------------------------------------
        | Rekap presensi per intern
        |--------------------------------------------------------------------------
        */

        $rekap = User::where('peran', 'intern')
            ->when($userId, function ($query) use ($userId) {
                $query->where('id', $userId);
            })
            ->withCount([

                'absensi as jumlah_hadir' => function ($query) use (
                    $filterAbsensiResmi
                ) {
                    $filterAbsensiResmi($query)
                        ->where('status', 'hadir');
                },

                'absensi as jumlah_terlambat' => function ($query) use (
                    $filterAbsensiResmi
                ) {
                    $filterAbsensiResmi($query)
                        ->where('status', 'terlambat');
                },

                'absensi as jumlah_izin' => function ($query) use (
                    $filterAbsensiResmi
                ) {
                    $filterAbsensiResmi($query)
                        ->where('status', 'izin');
                },

                'absensi as jumlah_tidak_hadir' => function ($query) use (
                    $filterAbsensiResmi
                ) {
                    $filterAbsensiResmi($query)
                        ->where('status', 'tidak_hadir');
                },

            ])
            ->withSum([

                'absensi as total_menit_terlambat' => function ($query) use (
                    $filterAbsensiResmi
                ) {
                    $filterAbsensiResmi($query)
                        ->where('status', 'terlambat');
                },

            ], 'menit_terlambat')
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Hitung jadwal berdasarkan jadwal_intern
        |--------------------------------------------------------------------------
        */

        $dataJadwal = $rekapService->hitungRekapJadwal(
            $tanggalMulai,
            $tanggalSelesai,
            $userId ? (int) $userId : null
        );

        /*
        |--------------------------------------------------------------------------
        | Gabungkan data jadwal dengan rekap presensi
        |--------------------------------------------------------------------------
        */

        $rekap = $rekap->map(function ($user) use ($dataJadwal) {

            $jadwal = $dataJadwal
                ->firstWhere('user.id', $user->id);

            $user->jumlah_jadwal =
                $jadwal['jumlah_jadwal'] ?? 0;

            $user->jumlah_jadwal_selesai =
                $jadwal['jumlah_jadwal_selesai'] ?? 0;

            $user->jumlah_belum_absen =
                $jadwal['jumlah_belum_absen'] ?? 0;

            $user->jumlah_jadwal_mendatang =
                $jadwal['jumlah_jadwal_mendatang'] ?? 0;

            return $user;
        });

        /*
        |--------------------------------------------------------------------------
        | Daftar intern untuk filter
        |--------------------------------------------------------------------------
        */

        $intern = User::where('peran', 'intern')
            ->orderBy('name')
            ->get();

        return view('admin.rekap.index', compact(
            'rekap',
            'intern',
            'ringkasan',
            'tanggalMulai',
            'tanggalSelesai',
            'userId'
        ));
    }
}
