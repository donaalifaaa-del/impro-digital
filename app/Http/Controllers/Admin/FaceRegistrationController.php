<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaceRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FaceRegistrationController extends Controller
{
    // Menampilkan daftar pendaftaran wajah
    public function index()
    {
        $pendaftaran = FaceRegistration::with('user', 'verifier')
            ->orderByRaw("
                CASE
                    WHEN status = 'pending' THEN 0
                    ELSE 1
                END
            ")
            ->latest()
            ->paginate(10);

        return view('admin.face-registration.index', compact(
            'pendaftaran'
        ));
    }

    // Menampilkan detail pendaftaran
    public function show(FaceRegistration $faceRegistration)
    {
        $faceRegistration->load('user', 'verifier');

        return view('admin.face-registration.show', compact(
            'faceRegistration'
        ));
    }

    // Menampilkan foto dari storage privat
    public function photo(FaceRegistration $faceRegistration)
    {
        $path = $faceRegistration->foto_wajah;

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404
        );

        $file = Storage::disk('local')->path($path);

        return response()->file($file, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // Menyetujui pendaftaran wajah
    public function approve(FaceRegistration $faceRegistration)
    {
        if ($faceRegistration->status !== 'pending') {
            return back()->withErrors([
                'status' => 'Pendaftaran ini sudah diperiksa.',
            ]);
        }

        $faceRegistration->update([
            'status' => 'approved',
            'catatan_admin' => null,
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_pada' => now(),
        ]);

        return redirect()
            ->route('admin.face-registration.show', $faceRegistration)
            ->with('success', 'Pendaftaran wajah berhasil disetujui.');
    }

    // Menolak pendaftaran wajah
    public function reject(
        Request $request,
        FaceRegistration $faceRegistration
    ) {
        $validated = $request->validate([
            'catatan_admin' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        if ($faceRegistration->status !== 'pending') {
            return back()->withErrors([
                'status' => 'Pendaftaran ini sudah diperiksa.',
            ]);
        }

        $faceRegistration->update([
            'status' => 'rejected',
            'catatan_admin' => $validated['catatan_admin'],
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_pada' => now(),
        ]);

        return redirect()
            ->route('admin.face-registration.show', $faceRegistration)
            ->with('success', 'Pendaftaran wajah berhasil ditolak.');
    }
}
