<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use App\Models\JadwalIntern;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();

        // Total peserta magang
        $totalIntern = User::where('peran', 'intern')->count();

        // Statistik absensi hari ini
        $hadir = Absensi::whereDate('tanggal', $hariIni)
            ->where('status', 'hadir')
            ->whereHas('user', function ($query) {
                $query->where('peran', 'intern');
            })
            ->count();

        $terlambat = Absensi::whereDate('tanggal', $hariIni)
            ->where('status', 'terlambat')
            ->whereHas('user', function ($query) {
                $query->where('peran', 'intern');
            })
            ->count();

        $izin = Absensi::whereDate('tanggal', $hariIni)
            ->where('status', 'izin')
            ->whereHas('user', function ($query) {
                $query->where('peran', 'intern');
            })
            ->count();

        $tidakHadir = Absensi::whereDate('tanggal', $hariIni)
            ->where('status', 'tidak_hadir')
            ->whereHas('user', function ($query) {
                $query->where('peran', 'intern');
            })
            ->count();
        
// Peserta yang belum presensi berdasarkan jadwal_intern
$sekarang = now();

$belumAbsen = \Illuminate\Support\Facades\DB::table('jadwal_intern as ji')
    ->join('jadwal as j', 'j.id', '=', 'ji.jadwal_id')
    ->join('users as u', 'u.id', '=', 'ji.user_id')
    ->leftJoin('absensi as a', function ($join) {
        $join->on('a.user_id', '=', 'ji.user_id')
            ->on('a.jadwal_id', '=', 'ji.jadwal_id')
            ->on('a.tanggal', '=', 'ji.tanggal');
    })
    ->where('u.peran', 'intern')
    ->whereDate('ji.tanggal', $hariIni->toDateString())
    ->whereTime('j.jam_selesai', '<=', $sekarang->format('H:i:s'))
    ->whereNull('a.id')
    ->count();



        // Performa kedatangan hari ini
        $queryPerforma = Absensi::with(['user', 'jadwal'])
            ->whereDate('tanggal', $hariIni)
            ->whereNotNull('jam_masuk')
            ->whereIn('status', ['hadir', 'terlambat'])
            ->whereHas('user', function ($query) {
                $query->where('peran', 'intern');
            });

        // Performa presensi hari ini
// Urut dari peserta yang datang paling awal


$performaPresensi = (clone $queryPerforma)
    ->orderBy('jam_masuk', 'asc')
    ->orderBy('id', 'asc')
    ->get();

// Ambil jadwal penugasan masing-masing intern hari ini
$jadwalPenugasanHariIni = \App\Models\JadwalIntern::with('jadwal')
    ->whereDate('tanggal', $hariIni->toDateString())
    ->get()
    ->keyBy('user_id');

// Sesuaikan shift yang ditampilkan dengan jadwal penugasan
$performaPresensi->each(function ($item) use ($jadwalPenugasanHariIni) {

    $penugasan = $jadwalPenugasanHariIni->get($item->user_id);

    if ($penugasan && $penugasan->jadwal) {
        $item->setRelation('jadwal', $penugasan->jadwal);
    }

});

        // Absensi terbaru
        $absensiTerbaru = Absensi::with(['user', 'jadwal'])
            ->whereHas('user', function ($query) {
                $query->where('peran', 'intern');
            })
            ->latest('tanggal')
            ->latest('jam_masuk')
            ->take(8)
            ->get();

        // Peserta yang belum memiliki catatan absensi hari ini
        $internBelumAbsen = User::where('peran', 'intern')
            ->whereDoesntHave('absensi', function ($query) use ($hariIni) {
                $query->whereDate('tanggal', $hariIni);
            })
            ->orderBy('name')
            ->take(8)
            ->get();

            // Permohonan presensi pulang yang menunggu verifikasi
$menungguVerifikasiPulang = Absensi::where(
    'status_verifikasi_pulang',
    'menunggu'
)
    ->whereNotNull('jam_pulang')
    ->whereHas('user', function ($query) {
        $query->where('peran', 'intern');
    })
    ->count();

    // Ambil 3 permohonan pulang terbaru
$daftarMenungguVerifikasiPulang = Absensi::with([
    'user',
    'jadwal',
])
    ->where('status_verifikasi_pulang', 'menunggu')
    ->whereNotNull('jam_pulang')
    ->whereHas('user', function ($query) {
        $query->where('peran', 'intern');
    })
    ->latest('tanggal')
    ->latest('jam_pulang')
    ->take(3)
    ->get();

        return view('admin.dashboard', compact(
            'totalIntern',
            'hadir',
            'terlambat',
            'izin',
            'tidakHadir',
            'belumAbsen',
            'absensiTerbaru',
            'internBelumAbsen',
            'performaPresensi',
            'menungguVerifikasiPulang',
            'daftarMenungguVerifikasiPulang'
        ));
    }

    public function hadir()
    {
        $hariIni = Carbon::today();

        $absensiHadir = Absensi::with([
            'user',
            'jadwal',
        ])
            ->whereDate('tanggal', $hariIni)
            ->where('status', 'hadir')
            ->whereHas('user', function ($query) {
                $query->where('peran', 'intern');
            })
            ->latest('jam_masuk')
            ->get();

        return view('admin.dashboard.hadir', compact(
            'absensiHadir',
            'hariIni'
        ));
    }

    public function terlambat()
{
    $hariIni = Carbon::today();

    $absensiTerlambat = Absensi::with([
        'user',
        'jadwal',
    ])
        ->whereDate('tanggal', $hariIni)
        ->where('status', 'terlambat')
        ->whereHas('user', function ($query) {
            $query->where('peran', 'intern');
        })
        ->orderByDesc('menit_terlambat')
        ->latest('jam_masuk')
        ->get();

    return view('admin.dashboard.terlambat', compact(
        'absensiTerlambat',
        'hariIni'
    ));

}

public function izin()
{
    $hariIni = Carbon::today();

    $absensiIzin = Absensi::with([
        'user',
        'jadwal',
    ])
        ->whereDate('tanggal', $hariIni)
        ->where('status', 'izin')
        ->whereHas('user', function ($query) {
            $query->where('peran', 'intern');
        })
        ->latest('tanggal')
        ->get();

    return view('admin.dashboard.izin', compact(
        'absensiIzin',
        'hariIni'
    ));
}

public function tidakHadir()
{
    $hariIni = Carbon::today();

    $absensiTidakHadir = Absensi::with([
        'user',
        'jadwal',
    ])
        ->whereDate('tanggal', $hariIni)
        ->where('status', 'tidak_hadir')
        ->whereHas('user', function ($query) {
            $query->where('peran', 'intern');
        })
        ->latest('tanggal')
        ->get();

    return view('admin.dashboard.tidak-hadir', compact(
        'absensiTidakHadir',
        'hariIni'
    ));
}

public function belumAbsen()
{
    $sekarang = now();
    $hariIni = Carbon::today();

    // Ambil penugasan jadwal intern untuk hari ini
    $penugasanHariIni = \App\Models\JadwalIntern::with([
        'user',
        'jadwal',
    ])
        ->whereDate('tanggal', $hariIni->toDateString())
        ->whereHas('user', function ($query) {
            $query->where('peran', 'intern');
        })
        ->whereHas('jadwal')
        ->get();

    $belumAbsen = collect();

    foreach ($penugasanHariIni as $penugasan) {

        $user = $penugasan->user;
        $jadwal = $penugasan->jadwal;

        // Pastikan data penugasan lengkap
        if (!$user || !$jadwal) {
            continue;
        }

        // Hitung waktu selesai shift
        $waktuSelesai = Carbon::parse(
            $hariIni->toDateString() . ' ' . $jadwal->jam_selesai
        );

        // Shift belum selesai
        if ($sekarang->lt($waktuSelesai)) {
            continue;
        }

        // Periksa apakah sudah ada catatan presensi
        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->where('jadwal_id', $jadwal->id)
            ->whereDate('tanggal', $hariIni->toDateString())
            ->exists();

        if ($sudahAbsen) {
            continue;
        }

        // Masukkan peserta yang belum presensi
        $belumAbsen->push([
            'user' => $user,
            'jadwal' => $jadwal,
        ]);
    }

    return view('admin.dashboard.belum-absen', compact(
        'belumAbsen',
        'hariIni'
    ));
}


private function namaHariIndonesia(int $hari): string
{
    return match ($hari) {
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    };
}
}