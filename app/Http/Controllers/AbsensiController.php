<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Lokasi;
use App\Models\FaceRegistration;
use App\Services\JadwalService;
use App\Services\FaceRecognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AbsensiController extends Controller
{

/**
 * Halaman presensi
 */
public function index(JadwalService $jadwalService)
{
    $user = auth()->user();

// Ambil status pendaftaran wajah peserta
$pendaftaranWajah = $user->faceRegistration;

// Cari jadwal yang sedang aktif
$jadwalAktif = $jadwalService->cariJadwalAktif($user->id);

    // Ambil presensi peserta untuk hari ini
    $absensiHariIni = Absensi::with('jadwal')
        ->where('user_id', $user->id)
        ->whereDate('tanggal', now()->toDateString())
        ->orderByDesc('jam_masuk')
        ->get();

    // Cari presensi untuk jadwal aktif
    $absensiJadwalAktif = null;

    if ($jadwalAktif) {
        $absensiJadwalAktif = $absensiHariIni
            ->firstWhere('jadwal_id', $jadwalAktif->id);
    }

    // Jika tidak ada jadwal aktif tetapi sudah ada
    // presensi hari ini, tampilkan presensi terakhir
    if (!$jadwalAktif && $absensiHariIni->isNotEmpty()) {
        $absensiJadwalAktif = $absensiHariIni->first();
    }

    return view('absensi.index', compact(
    'absensiHariIni',
    'jadwalAktif',
    'absensiJadwalAktif',
    'pendaftaranWajah'
));
}




    /**
     * Preview absensi
     *
     * Fungsi ini HANYA memeriksa:
     * - GPS
     * - radius
     * - jadwal
     * - keterlambatan
     * - apakah sudah absen
     *
     * Belum menyimpan data absensi.
     */
    public function preview(
        Request $request,
        JadwalService $jadwalService
    ) {
        $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'akurasi' => ['required', 'numeric'],
        ]);

        $user = auth()->user();

        // Periksa status pendaftaran wajah peserta
$pendaftaranWajah = FaceRegistration::where('user_id', $user->id)
    ->first();

if (!$pendaftaranWajah) {
    return response()->json([
        'message' => 'Kamu belum mendaftarkan wajah. Silakan lakukan pendaftaran wajah terlebih dahulu.',
        'redirect' => route('face-registration.index'),
    ], 403);
}

if ($pendaftaranWajah->status !== 'approved') {

    $pesan = match ($pendaftaranWajah->status) {
        'pending' => 'Pendaftaran wajah kamu masih menunggu pemeriksaan admin.',
        'rejected' => 'Pendaftaran wajah kamu ditolak. Silakan lakukan pendaftaran ulang.',
        default => 'Pendaftaran wajah kamu belum disetujui admin.',
    };

    return response()->json([
        'message' => $pesan,
        'redirect' => route('face-registration.index'),
    ], 403);
}

        /*
        |--------------------------------------------------------------------------
        | Cek lokasi magang
        |--------------------------------------------------------------------------
        */

        $lokasi = Lokasi::first();

        if (!$lokasi) {
            return response()->json([
                'message' => '❌ Lokasi magang belum tersedia.'
            ], 404);
        }


        /*
        |--------------------------------------------------------------------------
        | Hitung jarak user dengan lokasi magang
        |--------------------------------------------------------------------------
        */

        $jarak = $this->hitungJarak(
            $request->latitude,
            $request->longitude,
            $lokasi->latitude,
            $lokasi->longitude
        );


        /*
        |--------------------------------------------------------------------------
        | Cek radius
        |--------------------------------------------------------------------------
        */

        if ($jarak > $lokasi->radius) {
            return response()->json([
                'message' =>
                    '❌ Kamu berada di luar area tempat magang. ' .
                    'Jarak kamu ' . round($jarak, 2) . ' meter.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Cari jadwal aktif
        |--------------------------------------------------------------------------
        */

        $jadwal = $jadwalService->cariJadwalAktif($user->id);

        if (!$jadwal) {
            return response()->json([
                'message' =>
                    '❌ Tidak ada jadwal presensi yang sedang aktif saat ini.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Cek apakah sudah absen
        |--------------------------------------------------------------------------
        */

        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', now()->toDateString())
            ->where('jadwal_id', $jadwal->id)
            ->exists();

        if ($sudahAbsen) {
            return response()->json([
                'message' =>
                    '❌ Kamu sudah melakukan presensi untuk jadwal ini.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Hitung keterlambatan
        |--------------------------------------------------------------------------
        */

        $keterlambatan =
            $jadwalService->hitungKeterlambatan($jadwal);


        /*
        |--------------------------------------------------------------------------
        | Kembalikan data preview
        |
        | BELUM ADA DATABASE INSERT DI SINI
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'message' => '✅ Data presensi berhasil diperiksa.',

            'data' => [

                'nama' => $user->name,

                'tanggal' =>
                    now()->format('Y-m-d'),

                'tanggal_formatted' =>
                    now()->translatedFormat('d F Y'),

                'jam' =>
                    now()->format('H:i:s'),

                'shift' =>
                    $jadwal->shift,

                'jam_mulai' =>
                    $jadwal->jam_mulai,

                'jam_selesai' =>
                    $jadwal->jam_selesai,

                'status' =>
                    $keterlambatan['status'],

                'menit_terlambat' =>
                    $keterlambatan['menit_terlambat'],

                'latitude' =>
                    $request->latitude,

                'longitude' =>
                    $request->longitude,

                'akurasi' =>
                    $request->akurasi,

                'jarak' =>
                    round($jarak, 2),

                'lokasi' =>
                    $lokasi->nama,

                'alamat' =>
                    $lokasi->alamat,

            ]
        ]);
    }


    /**
     * Simpan absensi
     *
     * Fungsi ini BARU dipanggil ketika user menekan tombol KIRIM.
     */
    public function store(
        Request $request,
        JadwalService $jadwalService,
        FaceRecognitionService $faceRecognitionService
    ) { 
        $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'akurasi' => ['required', 'numeric'],
            'foto' => ['required', 'string'],
        ]);

        $user = auth()->user();

        // Periksa status pendaftaran wajah peserta
$pendaftaranWajah = FaceRegistration::where('user_id', $user->id)
    ->first();  

if (!$pendaftaranWajah) {
    return response()->json([
        'message' => 'Kamu belum mendaftarkan wajah. Silakan lakukan pendaftaran wajah terlebih dahulu.',
        'redirect' => route('face-registration.index'),
    ], 403);
}

if ($pendaftaranWajah->status !== 'approved') {

    $pesan = match ($pendaftaranWajah->status) {
        'pending' => 'Pendaftaran wajah kamu masih menunggu pemeriksaan admin.',
        'rejected' => 'Pendaftaran wajah kamu ditolak. Silakan lakukan pendaftaran ulang.',
        default => 'Pendaftaran wajah kamu belum disetujui admin.',
    };

    return response()->json([
        'message' => $pesan,
        'redirect' => route('face-registration.index'),
    ], 403);
}

        /*
        |--------------------------------------------------------------------------
        | Cek lokasi
        |--------------------------------------------------------------------------
        */

        $lokasi = Lokasi::first();

        if (!$lokasi) {
            return response()->json([
                'message' => '❌ Lokasi magang belum tersedia.'
            ], 404);
        }


        /*
        |--------------------------------------------------------------------------
        | Validasi ulang jarak
        |
        | Penting:
        | Walaupun sebelumnya sudah preview,
        | saat KIRIM kita tetap cek ulang.
        |--------------------------------------------------------------------------
        */

        $jarak = $this->hitungJarak(
            $request->latitude,
            $request->longitude,
            $lokasi->latitude,
            $lokasi->longitude
        );

        if ($jarak > $lokasi->radius) {
            return response()->json([
                'message' =>
                    '❌ Kamu berada di luar area tempat magang.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Cari jadwal aktif
        |--------------------------------------------------------------------------
        */

        $jadwal = $jadwalService->cariJadwalAktif($user->id);

        if (!$jadwal) {
            return response()->json([
                'message' =>
                    '❌ Tidak ada jadwal presensi yang sedang aktif.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Cek duplikasi absensi
        |--------------------------------------------------------------------------
        */

        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', now()->toDateString())
            ->where('jadwal_id', $jadwal->id)
            ->exists();

        if ($sudahAbsen) {
            return response()->json([
                'message' =>
                    '❌ Kamu sudah melakukan presensi untuk jadwal ini.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Hitung keterlambatan ulang
        |--------------------------------------------------------------------------
        */

        $keterlambatan =
            $jadwalService->hitungKeterlambatan($jadwal);


        /*
        |--------------------------------------------------------------------------
        | Validasi foto
        |--------------------------------------------------------------------------
        */

        $fotoBase64 = $request->foto;

        if (!preg_match(
            '/^data:image\/jpeg;base64,/',
            $fotoBase64
        )) {
            return response()->json([
                'message' => '❌ Format foto tidak valid.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Decode foto
        |--------------------------------------------------------------------------
        */

        $fotoBase64 = preg_replace(
            '/^data:image\/jpeg;base64,/',
            '',
            $fotoBase64
        );

        $fotoData =
            base64_decode(
                $fotoBase64,
                true
            );

        if ($fotoData === false) {
            return response()->json([
                'message' => '❌ Foto gagal diproses.'
            ], 422);
        }


/*
|--------------------------------------------------------------------------
| VERIFIKASI WAJAH DENGAN PYTHON DEEPFACE
|--------------------------------------------------------------------------
*/

// Bandingkan foto pendaftaran yang sudah disetujui
// dengan foto terbaru dari kamera presensi.

try {

    $hasilVerifikasi = $faceRecognitionService->verify(
        $pendaftaranWajah->foto_wajah,
        $fotoData,
        'presensi_' . $user->id . '.jpg'
    );

} catch (\RuntimeException $error) {

    $pesanError = $error->getMessage();

    $serverTidakTersedia = str_contains(
        $pesanError,
        'Server Face Recognition tidak dapat dihubungi'
    );

    return response()->json([
        'message' => $pesanError,
    ], $serverTidakTersedia ? 503 : 422);
}

// Jika wajah tidak cocok, hentikan proses presensi.
if (!$hasilVerifikasi['verified']) {

    return response()->json([
        'message' => '❌ Wajah tidak cocok dengan foto pendaftaran. Presensi ditolak.',
        'verified' => false,
    ], 422);

}



        /*
        |--------------------------------------------------------------------------
        | Buat nama file
        |--------------------------------------------------------------------------
        */

        $namaFile =
            'absensi/' .
            $user->id . '_' .
            now()->format('Ymd_His') . '_' .
            Str::random(10) .
            '.jpg';


        
/*
|--------------------------------------------------------------------------
| SIMPAN FOTO DAN DATA ABSENSI
|--------------------------------------------------------------------------
*/

try {

    // 1. Simpan foto ke storage
    $fotoTersimpan = Storage::disk('public')->put(
        $namaFile,
        $fotoData
    );

    // 2. Pastikan foto berhasil disimpan
    if (!$fotoTersimpan) {
        throw new \RuntimeException(
            'Foto presensi gagal disimpan.'
        );
    }

    // 3. Simpan data absensi menggunakan transaksi database
    $absensi = DB::transaction(function () use (
        $user,
        $jadwal,
        $request,
        $keterlambatan,
        $namaFile
    ) {

        return Absensi::create([

            'user_id' =>
                $user->id,

            'jadwal_id' =>
                $jadwal->id,

            'tanggal' =>
                now()->toDateString(),

            'jam_masuk' =>
                now()->format('H:i:s'),

            'foto' =>
                $namaFile,

            'latitude' =>
                $request->latitude,

            'longitude' =>
                $request->longitude,

            'akurasi' =>
                $request->akurasi,

            'menit_terlambat' =>
                $keterlambatan['menit_terlambat'],

            'status' =>
                $keterlambatan['status'],

        ]);

    });


} catch (\Illuminate\Database\QueryException $e) {

    // Hapus foto jika database gagal menyimpan
    Storage::disk('public')->delete($namaFile);

    // Periksa apakah penyebabnya duplicate entry MySQL
    if (($e->errorInfo[1] ?? null) == 1062) {

        return response()->json([
            'message' => 'Kamu sudah melakukan presensi untuk jadwal ini.'
        ], 422);

    }

    // Catat kesalahan database lainnya
    report($e);

    return response()->json([
        'message' => 'Terjadi kesalahan saat menyimpan presensi. Silakan coba kembali.'
    ], 500);

} catch (\Throwable $e) {

    // Bersihkan foto jika terjadi kegagalan lainnya
    Storage::disk('public')->delete($namaFile);

    report($e);

    return response()->json([
        'message' => 'Terjadi kesalahan saat menyimpan presensi. Silakan coba kembali.'
    ], 500);

}


        /*
        |--------------------------------------------------------------------------
        | Response berhasil
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'message' =>
                '✅ Presensi berhasil dikirim.',

            'data' => [

                'id' =>
                    $absensi->id,

                'nama' =>
                    $user->name,

                'tanggal' =>
                    $absensi->tanggal,

                'jam_masuk' =>
                    $absensi->jam_masuk,

                'shift' =>
                    $jadwal->shift,

                'jam_mulai' =>
                    $jadwal->jam_mulai,

                'jam_selesai' =>
                    $jadwal->jam_selesai,

                'foto' =>
                    $absensi->foto,

                'menit_terlambat' =>
                    $absensi->menit_terlambat,

                'status' =>
                    $absensi->status,

            ]

        ]);
    }


    /**
     * Menghitung jarak dua titik koordinat menggunakan Haversine.
     */
    
/**
 * Menyimpan presensi pulang peserta magang.
 */
public function pulang(
    Request $request,
    int $id,
    FaceRecognitionService $faceRecognitionService
)                
{
    $request->validate([
        'latitude_pulang' => ['required', 'numeric', 'between:-90,90'],
        'longitude_pulang' => ['required', 'numeric', 'between:-180,180'],
        'akurasi_pulang' => ['required', 'numeric', 'min:0'],
        'foto_pulang' => ['required', 'string'],
        'alasan_pulang' => ['required', 'string', 'max:100'],
        'keterangan_pulang' => ['nullable', 'string', 'max:1000'],
    ]);

    $user = auth()->user();

    // Periksa pendaftaran wajah peserta
$pendaftaranWajah = FaceRegistration::where(
    'user_id',
    $user->id
)->first();

if (!$pendaftaranWajah || $pendaftaranWajah->status !== 'approved') {
    return response()->json([
        'message' => 'Pendaftaran wajah belum disetujui admin.'
    ], 403);
}

    // Cari presensi milik peserta yang sedang login
    $absensi = Absensi::with('jadwal')
        ->where('id', $id)
        ->where('user_id', $user->id)
        ->first();

    if (!$absensi) {
        return response()->json([
            'message' => 'Data presensi tidak ditemukan.'
        ], 404);
    }

    // Presensi pulang hanya untuk presensi hari ini
    if ($absensi->tanggal->format('Y-m-d') !== now()->toDateString()) {
        return response()->json([
            'message' => 'Presensi pulang hanya dapat dilakukan untuk presensi hari ini.'
        ], 422);
    }

    // Cegah presensi pulang berulang
    if ($absensi->jam_pulang !== null) {
        return response()->json([
            'message' => 'Kamu sudah melakukan presensi pulang.'
        ], 422);
    }

    if (!$absensi->jadwal) {
        return response()->json([
            'message' => 'Jadwal presensi tidak ditemukan.'
        ], 422);
    }

    // Periksa lokasi magang
    $lokasi = Lokasi::first();

    if (!$lokasi) {
        return response()->json([
            'message' => 'Lokasi magang belum tersedia.'
        ], 404);
    }

    // Hitung jarak peserta dengan lokasi magang
    $jarak = $this->hitungJarak(
        $request->latitude_pulang,
        $request->longitude_pulang,
        $lokasi->latitude,
        $lokasi->longitude
    );

    if ($jarak > $lokasi->radius) {
        return response()->json([
            'message' => 'Kamu berada di luar area tempat magang. Jarak kamu ' .
                round($jarak, 2) . ' meter.'
        ], 422);
    }

    // Validasi format foto
    $fotoBase64 = $request->foto_pulang;

    if (!preg_match(
        '/^data:image\/jpeg;base64,/',
        $fotoBase64
    )) {
        return response()->json([
            'message' => 'Format foto pulang tidak valid.'
        ], 422);
    }

    // Decode foto
    $fotoBase64 = preg_replace(
        '/^data:image\/jpeg;base64,/',
        '',
        $fotoBase64
    );

    $fotoData = base64_decode($fotoBase64, true);

    if ($fotoData === false) {
        return response()->json([
            'message' => 'Foto pulang gagal diproses.'
        ], 422);
    }


/*
|--------------------------------------------------------------------------
| VERIFIKASI WAJAH PRESENSI PULANG
|--------------------------------------------------------------------------
*/

try {

    $hasilVerifikasi = $faceRecognitionService->verify(
        $pendaftaranWajah->foto_wajah,
        $fotoData,
        'presensi_pulang_' . $user->id . '.jpg'
    );

} catch (\RuntimeException $error) {

    $pesanError = $error->getMessage();

    $serverTidakTersedia = str_contains(
        $pesanError,
        'Server Face Recognition tidak dapat dihubungi'
    );

    return response()->json([
        'message' => $pesanError,
    ], $serverTidakTersedia ? 503 : 422);
}

// Tolak jika wajah tidak cocok
if (!$hasilVerifikasi['verified']) {

    return response()->json([
        'message' => 'Wajah tidak cocok dengan foto pendaftaran. Presensi pulang ditolak.',
        'verified' => false,
    ], 422);

}


    // Tentukan apakah peserta pulang lebih awal
    $jamSelesai = \Illuminate\Support\Carbon::parse(
        $absensi->tanggal->format('Y-m-d') . ' ' .
        $absensi->jadwal->jam_selesai
    );

    $pulangLebihAwal = now()->lt($jamSelesai);

    $statusPulang = $pulangLebihAwal
        ? 'lebih_awal'
        : 'normal';

    $statusVerifikasi = $pulangLebihAwal
        ? 'menunggu'
        : 'tidak_perlu';

    // Buat nama file foto
    $namaFile = 'absensi/pulang/' .
        $user->id . '_' .
        now()->format('Ymd_His') . '_' .
        Str::random(10) . '.jpg';

    
try {

    // Simpan foto ke storage
    $fotoTersimpan = Storage::disk('public')->put(
        $namaFile,
        $fotoData
    );

    // Pastikan foto benar-benar berhasil disimpan
    if (!$fotoTersimpan) {
        return response()->json([
            'message' => 'Foto presensi pulang gagal disimpan.'
        ], 500);
    }

    // Simpan data presensi menggunakan transaksi database
    DB::transaction(function () use (
        $absensi,
        $namaFile,
        $request,
        $statusPulang,
        $statusVerifikasi
    ) {

        // Kunci data agar tidak terjadi presensi ganda
        $data = Absensi::where('id', $absensi->id)
            ->lockForUpdate()
            ->first();

        if (!$data || $data->jam_pulang !== null) {
            throw new \RuntimeException(
                'Presensi pulang sudah tercatat.'
            );
        }

        $data->update([
            'jam_pulang' => now()->format('H:i:s'),
            'foto_pulang' => $namaFile,
            'latitude_pulang' => $request->latitude_pulang,
            'longitude_pulang' => $request->longitude_pulang,
            'akurasi_pulang' => $request->akurasi_pulang,
            'alasan_pulang' => $request->alasan_pulang,
            'keterangan_pulang' => $request->keterangan_pulang,
            'status_pulang' => $statusPulang,
            'status_verifikasi_pulang' => $statusVerifikasi,
        ]);

    });

} catch (\RuntimeException $e) {

    // Hapus foto jika transaksi gagal
    Storage::disk('public')->delete($namaFile);

    return response()->json([
        'message' => $e->getMessage()
    ], 422);

} catch (\Throwable $e) {

    // Bersihkan foto jika terjadi kegagalan lainnya
    Storage::disk('public')->delete($namaFile);

    // Catat detail kesalahan ke log Laravel
    report($e);

    return response()->json([
        'message' => 'Terjadi kesalahan saat menyimpan presensi pulang. Silakan coba kembali.'
    ], 500);
}


    return response()->json([
    'message' => 'Presensi pulang berhasil dicatat.',
    'data' => [
        'jam_pulang' => now()->format('H:i:s'),
        'status_pulang' => $statusPulang,
        'status_verifikasi_pulang' => $statusVerifikasi,
        'alasan_pulang' => $request->alasan_pulang,
        'jarak' => round($jarak, 2),
    ]
]);
}

    private function hitungJarak(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {

        $radiusBumi = 6371000;

        $dLat =
            deg2rad($lat2 - $lat1);

        $dLon =
            deg2rad($lon2 - $lon1);

        $a =
            sin($dLat / 2) *
            sin($dLat / 2) +

            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) *
            sin($dLon / 2);

        $c =
            2 * atan2(
                sqrt($a),
                sqrt(1 - $a)
            );

        return $radiusBumi * $c;
    }
}