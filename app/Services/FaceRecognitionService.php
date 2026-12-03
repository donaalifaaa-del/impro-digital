<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class FaceRecognitionService
{
    /**
     * Mengirim foto referensi dan foto presensi
     * ke Python Face Recognition Service.
     */
    public function verify(
        string $registeredImagePath,
        string $attendanceImageContents,
        string $attendanceFilename = 'attendance.jpg'
    ): array {

        // Memastikan foto referensi tersedia di storage privat
        if (!Storage::disk('local')->exists($registeredImagePath)) {
            throw new RuntimeException(
                'Foto referensi wajah tidak ditemukan.'
            );
        }

        // Membaca foto referensi dari storage privat
        $registeredImageContents = Storage::disk('local')
            ->get($registeredImagePath);

        // Mengambil alamat server Python dari konfigurasi Laravel
        $pythonUrl = rtrim(
            config('services.face_recognition.url'),
            '/'
        );

        if (empty($pythonUrl)) {
            throw new RuntimeException(
                'Alamat server Face Recognition belum dikonfigurasi.'
            );
        }

        try {

            // Mengirim kedua foto ke API Python
            $response = Http::acceptJson()
                ->timeout(60)
                ->attach(
                    'registered_image',
                    $registeredImageContents,
                    basename($registeredImagePath)
                )
                ->attach(
                    'attendance_image',
                    $attendanceImageContents,
                    $attendanceFilename
                )
                ->post($pythonUrl . '/verify');

            // Memeriksa respons dari Python
            if (!$response->successful()) {

                $errorMessage = $response->json('detail')
                    ?? 'Verifikasi wajah gagal diproses.';

                throw new RuntimeException($errorMessage);
            }

            $result = $response->json();

            // Memastikan respons memiliki hasil verifikasi
            if (
                !is_array($result) ||
                !array_key_exists('verified', $result)
            ) {
                throw new RuntimeException(
                    'Respons dari Python tidak valid.'
                );
            }

            return [
                'verified' => (bool) $result['verified'],
                'distance' => $result['distance'] ?? null,
                'threshold' => $result['threshold'] ?? null,
                'message' => $result['message'] ?? '',
                'model' => $result['model'] ?? 'Facenet512',
            ];

        } catch (ConnectionException $error) {

            throw new RuntimeException(
                'Server Face Recognition tidak dapat dihubungi. '
                . 'Pastikan server Python sedang berjalan.'
            );

        }
    }
}
