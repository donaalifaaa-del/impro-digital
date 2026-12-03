<?php

namespace App\Http\Controllers;

use App\Models\FaceRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FaceRegistrationController extends Controller
{
    // Menampilkan halaman pendaftaran wajah
    public function index()
    {
        $user = auth()->user();

        $pendaftaranWajah = $user->faceRegistration;

        return view('face-registration.index', compact(
            'pendaftaranWajah'
        ));
    }

    // Menyimpan pendaftaran wajah
    public function store(Request $request)
    {
        $request->validate([
            'foto_wajah' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],

            'persetujuan' => [
                'required',
                'accepted',
            ],
        ], [
            'foto_wajah.required' => 'Silakan ambil foto wajah terlebih dahulu.',
            'foto_wajah.image' => 'File harus berupa gambar.',
            'foto_wajah.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto_wajah.max' => 'Ukuran foto maksimal 5 MB.',
            'persetujuan.accepted' => 'Persetujuan penggunaan data wajah wajib diberikan.',
        ]);

        $user = auth()->user();

        $pendaftaran = FaceRegistration::where('user_id', $user->id)
            ->first();

        // Cegah pendaftaran ulang saat masih menunggu atau sudah disetujui
        if ($pendaftaran && in_array(
            $pendaftaran->status,
            ['pending', 'approved']
        )) {
            return back()->withErrors([
                'foto_wajah' => 'Pendaftaran wajah kamu masih diproses atau sudah disetujui.',
            ]);
        }

        // Simpan foto pada storage privat
        $namaFile = 'wajah_' . $user->id . '_' . time() . '.' .
            $request->file('foto_wajah')->extension();

        $pathBaru = $request->file('foto_wajah')
            ->storeAs('face-registrations', $namaFile, 'local');

        if (!$pathBaru) {
            return back()->withErrors([
                'foto_wajah' => 'Foto wajah gagal disimpan. Silakan coba kembali.',
            ]);
        }

        // Hapus foto lama jika peserta mengajukan ulang
        if ($pendaftaran && $pendaftaran->foto_wajah) {
            Storage::disk('local')->delete(
                $pendaftaran->foto_wajah
            );
        }

        // Simpan atau perbarui data pendaftaran
        FaceRegistration::updateOrCreate(
            [
                'user_id' => $user->id,
            ],
            [
                'foto_wajah' => $pathBaru,
                'persetujuan_pada' => now(),
                'status' => 'pending',
                'catatan_admin' => null,
                'diverifikasi_oleh' => null,
                'diverifikasi_pada' => null,
            ]
        );

        return redirect()
            ->route('face-registration.index')
            ->with('success', 'Foto wajah berhasil dikirim dan menunggu pemeriksaan admin.');
    }
}
