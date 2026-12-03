<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RekapService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RekapExportController extends Controller
{
    public function download(
        Request $request,
        RekapService $rekapService
    ) {
        /*
        |--------------------------------------------------------------------------
        | Filter
        |--------------------------------------------------------------------------
        */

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
| Filter presensi berdasarkan penugasan resmi
|--------------------------------------------------------------------------
*/

$filterAbsensiResmi = function ($query) use (
    $tanggalMulai,
    $tanggalSelesai
) {
    return $query
        ->whereBetween('absensi.tanggal', [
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
        | Data rekap per intern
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
            ->where('absensi.status', 'hadir');
    },

    'absensi as jumlah_terlambat' => function ($query) use (
        $filterAbsensiResmi
    ) {
        $filterAbsensiResmi($query)
            ->where('absensi.status', 'terlambat');
    },

    'absensi as jumlah_izin' => function ($query) use (
        $filterAbsensiResmi
    ) {
        $filterAbsensiResmi($query)
            ->where('absensi.status', 'izin');
    },

    'absensi as jumlah_tidak_hadir' => function ($query) use (
        $filterAbsensiResmi
    ) {
        $filterAbsensiResmi($query)
            ->where('absensi.status', 'tidak_hadir');
    },

])
->withSum([

    'absensi as total_menit_terlambat' => function ($query) use (
        $filterAbsensiResmi
    ) {
        $filterAbsensiResmi($query)
            ->where('absensi.status', 'terlambat');
    },

], 'menit_terlambat')

            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Hitung jadwal
        |--------------------------------------------------------------------------
        */

        $dataJadwal = $rekapService->hitungRekapJadwal(
            $tanggalMulai,
            $tanggalSelesai,
            $userId ? (int) $userId : null
        );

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
        | Buat Spreadsheet
        |--------------------------------------------------------------------------
        */

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Rekap Presensi');

        /*
        |--------------------------------------------------------------------------
        | Judul
        |--------------------------------------------------------------------------
        */

        $sheet->mergeCells('A1:K1');

        $sheet->setCellValue(
            'A1',
            'REKAP PRESENSI INTERN'
        );

        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(28);

        /*
        |--------------------------------------------------------------------------
        | Periode
        |--------------------------------------------------------------------------
        */

        $periode = Carbon::parse($tanggalMulai)
            ->translatedFormat('d F Y')
            . ' - ' .
            Carbon::parse($tanggalSelesai)
                ->translatedFormat('d F Y');

        $sheet->mergeCells('A2:K2');

        $sheet->setCellValue(
            'A2',
            'Periode: ' . $periode
        );

        $sheet->getStyle('A2')->applyFromArray([
            'font' => [
                'italic' => true,
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Header tabel
        |--------------------------------------------------------------------------
        */

        $headerRow = 4;

        $headers = [
            'Nama Intern',
            'Periode',
            'Jadwal Seharusnya',
            'Sudah Lewat',
            'Hadir',
            'Terlambat',
            'Izin',
            'Tidak Hadir',
            'Belum Presensi',
            'Jadwal Mendatang',
            'Total Menit Terlambat',
        ];

        foreach ($headers as $index => $header) {
            $column = chr(65 + $index);

            $sheet->setCellValue(
                $column . $headerRow,
                $header
            );
        }

        $sheet->getStyle(
            "A{$headerRow}:K{$headerRow}"
        )->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF',
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '111827',
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'rgb' => 'D1D5DB',
                    ],
                ],
            ],
        ]);

        $sheet->getRowDimension($headerRow)->setRowHeight(35);

        /*
        |--------------------------------------------------------------------------
        | Isi data
        |--------------------------------------------------------------------------
        */

        $row = 5;

        foreach ($rekap as $item) {

            $sheet->setCellValue(
                "A{$row}",
                $item->name
            );

            $sheet->setCellValue(
                "B{$row}",
                $periode
            );

            $sheet->setCellValue(
                "C{$row}",
                $item->jumlah_jadwal
            );

            $sheet->setCellValue(
                "D{$row}",
                $item->jumlah_jadwal_selesai
            );

            $sheet->setCellValue(
                "E{$row}",
                $item->jumlah_hadir
            );

            $sheet->setCellValue(
                "F{$row}",
                $item->jumlah_terlambat
            );

            $sheet->setCellValue(
                "G{$row}",
                $item->jumlah_izin
            );

            $sheet->setCellValue(
                "H{$row}",
                $item->jumlah_tidak_hadir
            );

            $sheet->setCellValue(
                "I{$row}",
                $item->jumlah_belum_absen
            );

            $sheet->setCellValue(
                "J{$row}",
                $item->jumlah_jadwal_mendatang
            );

            $sheet->setCellValue(
                "K{$row}",
                $item->total_menit_terlambat ?? 0
            );

            $row++;
        }

        /*
        |--------------------------------------------------------------------------
        | Styling isi tabel
        |--------------------------------------------------------------------------
        */

        if ($row > 5) {
            $sheet->getStyle(
                "A5:K" . ($row - 1)
            )->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => [
                            'rgb' => 'E5E7EB',
                        ],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet->getStyle(
                "C5:K" . ($row - 1)
            )->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        /*
        |--------------------------------------------------------------------------
        | Lebar kolom
        |--------------------------------------------------------------------------
        */

        $widths = [
            'A' => 28,
            'B' => 27,
            'C' => 20,
            'D' => 16,
            'E' => 12,
            'F' => 14,
            'G' => 12,
            'H' => 16,
            'I' => 16,
            'J' => 18,
            'K' => 22,
        ];

        foreach ($widths as $column => $width) {
            $sheet
                ->getColumnDimension($column)
                ->setWidth($width);
        }

        /*
        |--------------------------------------------------------------------------
        | Freeze header
        |--------------------------------------------------------------------------
        */

        $sheet->freezePane('A5');

        /*
        |--------------------------------------------------------------------------
        | Buat file sementara
        |--------------------------------------------------------------------------
        */

        $filename =
            'rekap-presensi-' .
            $tanggalMulai .
            '-sampai-' .
            $tanggalSelesai .
            '.xlsx';

        $directory = storage_path('app/temp');

        File::ensureDirectoryExists($directory);

        $path = $directory . '/' . $filename;

        /*
        |--------------------------------------------------------------------------
        | Simpan Excel
        |--------------------------------------------------------------------------
        */

        $writer = new Xlsx($spreadsheet);

        $writer->save($path);

        /*
        |--------------------------------------------------------------------------
        | Download
        |--------------------------------------------------------------------------
        */

        return response()
    ->download(
        $path,
        $filename,
        [
            'Content-Type' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]
    )
    ->deleteFileAfterSend(true);
    }
}