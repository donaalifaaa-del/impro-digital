<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\User;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
   

public function index(Request $request)
{
    $validated = $request->validate([
        'bulan' => ['nullable', 'integer', 'between:1,12'],
        'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
        'tanggal' => ['nullable', 'date'],
        'user_id' => ['nullable', 'integer', 'exists:users,id'],
        'status' => ['nullable', 'in:hadir,terlambat,izin,tidak_hadir'],
        'verifikasi_pulang' => [
            'nullable',
            'in:menunggu,disetujui,ditolak,tidak_perlu'
        ],
    ]);

    // Periode aktif: bulan dan tahun sekarang
    $bulan = (int) ($validated['bulan'] ?? now()->month);
    $tahun = (int) ($validated['tahun'] ?? now()->year);

    // Query presensi beserta jadwal penugasan intern
$query = Absensi::query()
    ->leftJoin('jadwal_intern as ji', function ($join) {
        $join->on('ji.user_id', '=', 'absensi.user_id')
            ->on('ji.tanggal', '=', 'absensi.tanggal');
    })
    ->leftJoin(
        'jadwal as jadwal_tugas',
        'jadwal_tugas.id',
        '=',
        'ji.jadwal_id'
    )
    ->with([
        'user',
        'jadwal',
    ])
    ->select(
        'absensi.*',
        'ji.jadwal_id as jadwal_penugasan_id',
        'jadwal_tugas.shift as shift_penugasan',
        'jadwal_tugas.hari as hari_penugasan',
        'jadwal_tugas.jam_mulai as jam_mulai_penugasan',
        'jadwal_tugas.jam_selesai as jam_selesai_penugasan'
    )
    ->whereYear('absensi.tanggal', $tahun)
    ->whereMonth('absensi.tanggal', $bulan);

    // Filter tanggal
    if (!empty($validated['tanggal'])) {
    $query->whereDate('absensi.tanggal', $validated['tanggal']);
}

    // Filter peserta
    if (!empty($validated['user_id'])) {
    $query->where('absensi.user_id', $validated['user_id']);
}

    // Filter status kehadiran
    if (!empty($validated['status'])) {
    $query->where('absensi.status', $validated['status']);
}

    // Filter verifikasi pulang
    if (!empty($validated['verifikasi_pulang'])) {
    $query->where(
        'absensi.status_verifikasi_pulang',
        $validated['verifikasi_pulang']
    );
}

    // Pagination: 10 data per halaman
    $absensi = $query
    ->latest('absensi.tanggal')
    ->latest('absensi.jam_masuk')
    ->paginate(10)
    ->withQueryString();

    // Daftar peserta intern
    $intern = User::where('peran', 'intern')
        ->orderBy('name')
        ->get();

    // Statistik presensi hari ini (tetap dipertahankan)
    $statistik = [
        'total_hari_ini' => Absensi::whereDate(
            'tanggal',
            today()
        )->count(),

        'hadir_hari_ini' => Absensi::whereDate(
            'tanggal',
            today()
        )->where('status', 'hadir')->count(),

        'terlambat_hari_ini' => Absensi::whereDate(
            'tanggal',
            today()
        )->where('status', 'terlambat')->count(),

        'menunggu_pulang' => Absensi::where(
            'status_verifikasi_pulang',
            'menunggu'
        )->whereNotNull('jam_pulang')->count(),
    ];

    // Daftar tahun yang memiliki arsip presensi
    $tahunTersedia = Absensi::query()
        ->selectRaw('YEAR(tanggal) as tahun')
        ->distinct()
        ->orderByDesc('tahun')
        ->pluck('tahun');

    $tahunTersedia->push((int) now()->year);

    $tahunTersedia = $tahunTersedia
        ->unique()
        ->sortDesc()
        ->values();

    return view('admin.absensi.index', compact(
        'absensi',
        'intern',
        'statistik',
        'bulan',
        'tahun',
        'tahunTersedia'
    ));
}



    public function show(Absensi $absensi)
{
    $absensi->load([
        'user',
        'jadwal',
        'verifikatorPulang',
    ]);

    return view('admin.absensi.show', compact('absensi'));
}

    public function updateStatus(Request $request, Absensi $absensi)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:hadir,terlambat,izin,tidak_hadir',
            ],
        ]);

        $absensi->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.absensi.show', $absensi)
            ->with('success', 'Status presensi berhasil diperbarui.');
    }

    public function verifikasiPulang(Request $request, Absensi $absensi)
{
    $validated = $request->validate([
        'status_verifikasi_pulang' => [
            'required',
            'in:disetujui,ditolak',
        ],

        'catatan_verifikasi_pulang' => [
            'nullable',
            'string',
            'max:1000',
            'required_if:status_verifikasi_pulang,ditolak',
        ],
    ]);

    // Pastikan peserta sudah melakukan presensi pulang
    if (!$absensi->jam_pulang) {
        return back()->withErrors([
            'status_verifikasi_pulang' =>
                'Peserta belum melakukan presensi pulang.',
        ]);
    }

    // Pastikan hanya kepulangan yang menunggu
    // verifikasi yang dapat diperiksa
    if ($absensi->status_verifikasi_pulang !== 'menunggu') {
        return back()->withErrors([
            'status_verifikasi_pulang' =>
                'Presensi pulang ini sudah diperiksa sebelumnya.',
        ]);
    }

    $absensi->update([
        'status_verifikasi_pulang' =>
            $validated['status_verifikasi_pulang'],

        'diverifikasi_pulang_oleh' =>
            auth()->id(),

        'diverifikasi_pulang_pada' =>
            now(),

        'catatan_verifikasi_pulang' =>
            $validated['catatan_verifikasi_pulang'] ?? null,
    ]);

    $pesan = $validated['status_verifikasi_pulang'] === 'disetujui'
        ? 'Alasan kepulangan berhasil disetujui.'
        : 'Alasan kepulangan ditolak.';

    return redirect()
    ->route('admin.absensi.index')
    ->with('success', $pesan);
}

    public function create()
    {
        $intern = User::where('peran', 'intern')
            ->orderBy('name')
            ->get();

        $jadwal = Jadwal::orderByRaw("
            CASE hari
                WHEN 'Senin' THEN 1
                WHEN 'Selasa' THEN 2
                WHEN 'Rabu' THEN 3
                WHEN 'Kamis' THEN 4
                WHEN 'Jumat' THEN 5
                WHEN 'Sabtu' THEN 6
                WHEN 'Minggu' THEN 7
                ELSE 8
            END
        ")
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.absensi.create', compact(
            'intern',
            'jadwal'
        ));
    }

    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
            ],

            'jadwal_id' => [
                'required',
                'exists:jadwal,id',
            ],

            'tanggal' => [
                'required',
                'date',
            ],

            'status' => [
                'required',
                'in:izin,tidak_hadir',
            ],
        ]);

        // Pastikan user yang dipilih memang intern
        $user = User::where('id', $validated['user_id'])
            ->where('peran', 'intern')
            ->first();

        if (!$user) {
            return back()
                ->withInput()
                ->withErrors([
                    'user_id' => 'Data intern tidak ditemukan.',
                ]);
        }

        // Pastikan jadwal benar-benar ada
        $jadwal = Jadwal::find($validated['jadwal_id']);

        if (!$jadwal) {
            return back()
                ->withInput()
                ->withErrors([
                    'jadwal_id' => 'Jadwal tidak ditemukan.',
                ]);
        }

        // Cek apakah sudah ada absensi
        // pada tanggal + shift tersebut
        $sudahAda = Absensi::where('user_id', $user->id)
            ->where('jadwal_id', $jadwal->id)
            ->whereDate('tanggal', $validated['tanggal'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'user_id' => 'Intern tersebut sudah memiliki data presensi pada tanggal dan shift tersebut.',
                ]);
        }

        // Simpan absensi manual
        Absensi::create([
            'user_id' => $user->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => $validated['tanggal'],
            'jam_masuk' => null,
            'foto' => null,
            'latitude' => null,
            'longitude' => null,
            'akurasi' => null,
            'menit_terlambat' => 0,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.absensi.index')
            ->with('success', 'Presensi manual berhasil dicatat.');
    }
}