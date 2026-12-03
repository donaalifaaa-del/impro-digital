<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\JadwalIntern;
use Carbon\Carbon;

class JadwalService
{
    public function cariJadwalAktif(
        int $userId,
        ?Carbon $waktu = null
    ): ?Jadwal {

        $waktu = $waktu ?? now();

        // Cari penugasan jadwal milik intern pada tanggal hari ini
        $penugasan = JadwalIntern::with('jadwal')
            ->where('user_id', $userId)
            ->whereDate('tanggal', $waktu->toDateString())
            ->first();

        // Jika tidak ada penugasan, tidak ada jadwal aktif
        if (!$penugasan || !$penugasan->jadwal) {
            return null;
        }

        $jadwal = $penugasan->jadwal;

        // Pastikan hari sesuai
        $hari = $this->namaHariIndonesia(
            $waktu->dayOfWeek
        );

        if ($jadwal->hari !== $hari) {
            return null;
        }

        $jamSekarang = $waktu->format('H:i:s');

        // Presensi dibuka satu jam sebelum jadwal mulai
        $jamBuka = Carbon::parse(
            $waktu->toDateString() . ' ' . $jadwal->jam_mulai
        )->subHour()->format('H:i:s');

        $jamSelesai = $jadwal->jam_selesai;

        // Periksa apakah masih dalam waktu presensi
        if (
            $jamSekarang < $jamBuka ||
            $jamSekarang > $jamSelesai
        ) {
            return null;
        }

        return $jadwal;
    }

    public function hitungKeterlambatan(
        Jadwal $jadwal,
        ?Carbon $waktu = null
    ): array {

        $waktu = $waktu ?? now();

        $jamMulai = Carbon::parse(
            $waktu->format('Y-m-d') . ' ' . $jadwal->jam_mulai
        );

        if ($waktu->lessThanOrEqualTo($jamMulai)) {
            return [
                'menit_terlambat' => 0,
                'status' => 'hadir',
            ];
        }

        $menitTerlambat = $jamMulai->diffInMinutes($waktu);

        return [
            'menit_terlambat' => $menitTerlambat,
            'status' => 'terlambat',
        ];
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
