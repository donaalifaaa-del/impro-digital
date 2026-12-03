<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\JadwalIntern;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class RekapService
{
    /**
     * Menghitung rekap jadwal berdasarkan penugasan
     * masing-masing intern pada tabel jadwal_intern.
     */
    public function hitungRekapJadwal(
        string $tanggalMulai,
        string $tanggalSelesai,
        ?int $userId = null
    ): Collection {

        $mulai = Carbon::parse($tanggalMulai)->toDateString();
        $selesai = Carbon::parse($tanggalSelesai)->toDateString();

        // Ambil daftar intern
        $intern = User::where('peran', 'intern')
            ->when(
                $userId !== null,
                fn ($query) => $query->where('id', $userId)
            )
            ->orderBy('name')
            ->get();

        if ($intern->isEmpty()) {
            return collect();
        }

        $internIds = $intern->pluck('id')->all();

        // Siapkan hasil awal setiap intern
        $hasil = [];

        foreach ($intern as $user) {
            $hasil[$user->id] = [
                'user' => $user,
                'jumlah_jadwal' => 0,
                'jumlah_jadwal_selesai' => 0,
                'jumlah_belum_absen' => 0,
                'jumlah_jadwal_mendatang' => 0,
            ];
        }

        // Ambil seluruh jadwal yang ditugaskan
        $penugasan = JadwalIntern::with('jadwal')
            ->whereIn('user_id', $internIds)
            ->whereBetween('tanggal', [
                $mulai,
                $selesai,
            ])
            ->orderBy('tanggal')
            ->get();

        // Ambil seluruh presensi dalam periode
        $absensi = Absensi::whereIn('user_id', $internIds)
            ->whereBetween('tanggal', [
                $mulai,
                $selesai,
            ])
            ->get([
                'user_id',
                'jadwal_id',
                'tanggal',
            ]);

        // Buat indeks presensi agar pencarian lebih efisien
        $indeksAbsensi = [];

        foreach ($absensi as $item) {

            $tanggal = Carbon::parse(
                $item->tanggal
            )->toDateString();

            $kunci = $item->user_id
                . '|' . $tanggal
                . '|' . $item->jadwal_id;

            $indeksAbsensi[$kunci] = true;
        }

        $sekarang = now();

        // Hitung setiap penugasan jadwal
        foreach ($penugasan as $item) {

            $idIntern = $item->user_id;

            if (!isset($hasil[$idIntern])) {
                continue;
            }

            $hasil[$idIntern]['jumlah_jadwal']++;

            if (!$item->jadwal) {
                continue;
            }

            $tanggal = Carbon::parse(
                $item->tanggal
            )->toDateString();

            // Tentukan waktu selesai shift
            $waktuSelesai = Carbon::parse(
                $tanggal . ' ' . $item->jadwal->jam_selesai
            );

            // Periksa apakah jadwal sudah selesai
            if ($waktuSelesai->lte($sekarang)) {

                $hasil[$idIntern]['jumlah_jadwal_selesai']++;

                $kunci = $idIntern
                    . '|' . $tanggal
                    . '|' . $item->jadwal_id;

                // Jadwal selesai tetapi tidak ada presensi
                if (!isset($indeksAbsensi[$kunci])) {
                    $hasil[$idIntern]['jumlah_belum_absen']++;
                }

            } else {

                // Jadwal masih berlangsung atau belum dimulai
                $hasil[$idIntern]['jumlah_jadwal_mendatang']++;
            }
        }

        return collect(array_values($hasil));
    }

    /**
     * Menghitung seluruh penugasan jadwal dalam periode.
     */
    public function jumlahJadwalIntern(
        string $tanggalMulai,
        string $tanggalSelesai,
        ?int $userId = null
    ): int {

        return JadwalIntern::query()
            ->whereBetween('tanggal', [
                Carbon::parse($tanggalMulai)->toDateString(),
                Carbon::parse($tanggalSelesai)->toDateString(),
            ])
            ->when(
                $userId !== null,
                fn ($query) => $query->where('user_id', $userId)
            )
            ->count();
    }
}
