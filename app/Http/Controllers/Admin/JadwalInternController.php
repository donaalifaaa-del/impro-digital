<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\JadwalIntern;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalInternController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', now()->format('Y-m'));

        $tanggalAwal = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $tanggalAkhir = Carbon::createFromFormat('Y-m', $bulan)->endOfMonth();

        $interns = User::where('peran', 'intern')
            ->orderBy('name')
            ->get();

        $jadwals = Jadwal::orderBy('jam_mulai')
            ->get();

        $jadwalIntern = JadwalIntern::whereBetween('tanggal', [
            $tanggalAwal->toDateString(),
            $tanggalAkhir->toDateString(),
        ])
            ->get()
            ->groupBy('user_id');

        return view('admin.jadwal-intern.index', compact(
            'bulan',
            'tanggalAwal',
            'tanggalAkhir',
            'interns',
            'jadwals',
            'jadwalIntern'
        ));
    }

        public function store(Request $request)
        {
            $validated = $request->validate([
        'bulan' => ['required', 'date_format:Y-m'],
        'jadwal' => ['nullable', 'array'],
        'jadwal.*.*' => ['nullable', 'integer', 'exists:jadwal,id'],
            ]);

    $bulan = $validated['bulan'];
    $jadwalInput = $validated['jadwal'] ?? [];

    $tanggalAwal = Carbon::createFromFormat('!Y-m', $bulan)->startOfMonth();
    $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

    $internIds = User::where('peran', 'intern')
        ->whereIn('id', array_unique(array_map(
            'intval',
            array_keys($jadwalInput)
        )))
        ->pluck('id')
        ->all();

    if (count($internIds) !== count(array_unique(array_map(
        'intval',
        array_keys($jadwalInput)
    )))) {
        throw ValidationException::withMessages([
            'jadwal' => 'Data intern tidak valid.',
        ]);
    }

    $daftarJadwal = Jadwal::all()->keyBy('id');

    foreach ($jadwalInput as $userId => $tanggalan) {
        if (!is_array($tanggalan)) {
            throw ValidationException::withMessages([
                'jadwal' => 'Format jadwal tidak valid.',
            ]);
        }

        foreach ($tanggalan as $tanggal => $jadwalId) {
            $tanggalCarbon = Carbon::createFromFormat('!Y-m-d', $tanggal);

            if (
                !$tanggalCarbon ||
                $tanggalCarbon->format('Y-m') !== $bulan ||
                $tanggalCarbon->lt($tanggalAwal) ||
                $tanggalCarbon->gt($tanggalAkhir)
            ) {
                throw ValidationException::withMessages([
                    'jadwal' => 'Ada tanggal yang tidak valid.',
                ]);
            }

            if ($jadwalId === null || $jadwalId === '') {
                continue;
            }

            $itemJadwal = $daftarJadwal->get((int) $jadwalId);

            if (!$itemJadwal) {
                throw ValidationException::withMessages([
                    'jadwal' => 'Shift yang dipilih tidak ditemukan.',
                ]);
            }

            $namaHari = [
                'Sunday' => 'Minggu',
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
            ][$tanggalCarbon->format('l')];

            if ($itemJadwal->hari !== $namaHari) {
                throw ValidationException::withMessages([
                    'jadwal' => "Shift {$itemJadwal->shift} tidak sesuai dengan hari {$namaHari}.",
                ]);
            }
        }
    }

    DB::transaction(function () use (
        $bulan,
        $tanggalAwal,
        $tanggalAkhir,
        $jadwalInput,
        $internIds
    ) {
        foreach ($internIds as $userId) {
            JadwalIntern::where('user_id', $userId)
                ->whereBetween('tanggal', [
                    $tanggalAwal->toDateString(),
                    $tanggalAkhir->toDateString(),
                ])
                ->delete();

            foreach ($jadwalInput[$userId] ?? [] as $tanggal => $jadwalId) {
                if ($jadwalId === null || $jadwalId === '') {
                    continue;
                }

                JadwalIntern::create([
                    'user_id' => $userId,
                    'jadwal_id' => $jadwalId,
                    'tanggal' => $tanggal,
                ]);
            }
        }
    });

    return redirect()
        ->route('admin.jadwal-intern.index', ['bulan' => $bulan])
        ->with('success', 'Jadwal bulanan berhasil disimpan.');
}




}