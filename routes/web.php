<?php

use App\Http\Controllers\Admin\JadwalInternController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\LaporanController;
use App\Models\Absensi;
use App\Http\Controllers\Admin\FaceRegistrationController as AdminFaceRegistrationController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\InternController;
use App\Http\Controllers\FaceRegistrationController;
use Illuminate\Support\Facades\Route;



Route::redirect('/', '/login');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'peran:intern'])
    ->name('dashboard');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'peran:admin'])
    ->name('admin.dashboard');

Route::get('/absensi', [AbsensiController::class, 'index'])
    ->middleware(['auth', 'peran:intern'])
    ->name('absensi.index');

Route::post('/absensi', [AbsensiController::class, 'store'])
    ->middleware(['auth', 'peran:intern'])
    ->name('absensi.store');

Route::post('/absensi/preview', [AbsensiController::class, 'preview'])
    ->middleware(['auth', 'peran:intern'])
    ->name('absensi.preview');

// Presensi Pulang
Route::post('/absensi/{id}/pulang', [AbsensiController::class, 'pulang'])
    ->middleware(['auth', 'peran:intern'])
    ->name('absensi.pulang');
    
Route::get('/absensi/{absensi}', function (Absensi $absensi) {
    abort_unless($absensi->user_id === auth()->id(), 403);

    return view('absensi.bukti', compact('absensi'));
})
    ->middleware(['auth', 'peran:intern'])
    ->name('absensi.bukti');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'peran:admin'])->group(function () {
    Route::get('/admin/intern', [InternController::class, 'index'])
    ->name('admin.intern.index');

Route::get('/admin/intern/tambah', [InternController::class, 'create'])
    ->name('admin.intern.create');

Route::post('/admin/intern', [InternController::class, 'store'])
    ->name('admin.intern.store');

Route::get('/admin/intern/{user}/edit', [InternController::class, 'edit'])
    ->name('admin.intern.edit');

Route::put('/admin/intern/{user}', [InternController::class, 'update'])
    ->name('admin.intern.update');

Route::delete('/admin/intern/{user}', [InternController::class, 'destroy'])
    ->name('admin.intern.destroy');

Route::get('/admin/intern/{user}', [InternController::class, 'show'])
    ->name('admin.intern.show');

    // Absensi Admin
Route::get('/admin/absensi', [AdminAbsensiController::class, 'index'])
    ->name('admin.absensi.index');

Route::get('/admin/absensi/tambah', [AdminAbsensiController::class, 'create'])
    ->name('admin.absensi.create');

Route::post('/admin/absensi/manual', [AdminAbsensiController::class, 'storeManual'])
    ->name('admin.absensi.store-manual');

Route::get('/admin/absensi/{absensi}', [AdminAbsensiController::class, 'show'])
    ->name('admin.absensi.show');

Route::put('/admin/absensi/{absensi}/status', [AdminAbsensiController::class, 'updateStatus'])
    ->name('admin.absensi.update-status');

    // Verifikasi Presensi Pulang
Route::put('/admin/absensi/{absensi}/verifikasi-pulang', [
    AdminAbsensiController::class,
    'verifikasiPulang'
])->name('admin.absensi.verifikasi-pulang');

    //jadwal admin
    Route::get('/admin/jadwal', [\App\Http\Controllers\Admin\JadwalController::class, 'index'])
    ->name('admin.jadwal.index');

Route::get('/admin/jadwal/tambah', [\App\Http\Controllers\Admin\JadwalController::class, 'create'])
    ->name('admin.jadwal.create');

Route::post('/admin/jadwal', [\App\Http\Controllers\Admin\JadwalController::class, 'store'])
    ->name('admin.jadwal.store');

Route::get('/admin/jadwal/{jadwal}/edit', [\App\Http\Controllers\Admin\JadwalController::class, 'edit'])
    ->name('admin.jadwal.edit');

Route::put('/admin/jadwal/{jadwal}', [\App\Http\Controllers\Admin\JadwalController::class, 'update'])
    ->name('admin.jadwal.update');

Route::delete('/admin/jadwal/{jadwal}', [\App\Http\Controllers\Admin\JadwalController::class, 'destroy'])
    ->name('admin.jadwal.destroy');

Route::get('/admin/rekap', [\App\Http\Controllers\Admin\RekapController::class, 'index'])
    ->name('admin.rekap.index');

Route::get('/admin/rekap/download', [\App\Http\Controllers\Admin\RekapExportController::class, 'download'])
    ->name('admin.rekap.download');

    //kelola admin
Route::get('/admin/kelola-admin', [\App\Http\Controllers\Admin\AdminController::class, 'index'])
    ->name('admin.admin.index');

Route::get('/admin/kelola-admin/tambah', [\App\Http\Controllers\Admin\AdminController::class, 'create'])
    ->name('admin.admin.create');

Route::post('/admin/kelola-admin', [\App\Http\Controllers\Admin\AdminController::class, 'store'])
    ->name('admin.admin.store');

Route::get('/admin/kelola-admin/{user}', [\App\Http\Controllers\Admin\AdminController::class, 'show'])
    ->name('admin.admin.show');

Route::get('/admin/kelola-admin/{user}/edit', [\App\Http\Controllers\Admin\AdminController::class, 'edit'])
    ->name('admin.admin.edit');

Route::put('/admin/kelola-admin/{user}', [\App\Http\Controllers\Admin\AdminController::class, 'update'])
    ->name('admin.admin.update');

Route::delete('/admin/kelola-admin/{user}', [\App\Http\Controllers\Admin\AdminController::class, 'destroy'])
    ->name('admin.admin.destroy');

Route::get('/admin/dashboard/hadir', [AdminDashboardController::class, 'hadir'])
    ->name('admin.dashboard.hadir');

Route::get('/admin/dashboard/terlambat', [AdminDashboardController::class, 'terlambat'])
    ->name('admin.dashboard.terlambat');

Route::get('/admin/dashboard/izin', [AdminDashboardController::class, 'izin'])
    ->name('admin.dashboard.izin');

Route::get('/admin/dashboard/tidak-hadir', [AdminDashboardController::class, 'tidakHadir'])
    ->name('admin.dashboard.tidak-hadir');

Route::get('/admin/dashboard/belum-absen', [AdminDashboardController::class, 'belumAbsen'])
    ->name('admin.dashboard.belum-absen');

Route::get('/admin/jadwal-intern', [JadwalInternController::class, 'index'])
    ->name('admin.jadwal-intern.index');

Route::post('/jadwal-intern', [JadwalInternController::class, 'store'])
    ->name('admin.jadwal-intern.store');

    // Verifikasi Pendaftaran Wajah
Route::get('/admin/verifikasi-wajah', [
    AdminFaceRegistrationController::class,
    'index'
])->name('admin.face-registration.index');

Route::get('/admin/verifikasi-wajah/{faceRegistration}', [
    AdminFaceRegistrationController::class,
    'show'
])->name('admin.face-registration.show');

Route::get('/admin/verifikasi-wajah/{faceRegistration}/foto', [
    AdminFaceRegistrationController::class,
    'photo'
])->name('admin.face-registration.photo');

Route::post('/admin/verifikasi-wajah/{faceRegistration}/setujui', [
    AdminFaceRegistrationController::class,
    'approve'
])->name('admin.face-registration.approve');

Route::post('/admin/verifikasi-wajah/{faceRegistration}/tolak', [
    AdminFaceRegistrationController::class,
    'reject'
])->name('admin.face-registration.reject');
});

Route::middleware(['auth', 'peran:intern'])->group(function () {

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/tambah', [LaporanController::class, 'create'])
        ->name('laporan.create');

    Route::post('/laporan', [LaporanController::class, 'store'])
        ->name('laporan.store');

    Route::get('/laporan/{laporan}/edit', [LaporanController::class, 'edit'])
        ->name('laporan.edit');

    Route::put('/laporan/{laporan}', [LaporanController::class, 'update'])
        ->name('laporan.update');

    Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])
        ->name('laporan.destroy');

        // Pendaftaran Wajah Peserta
    Route::get('/pendaftaran-wajah', [FaceRegistrationController::class, 'index'])
        ->name('face-registration.index');

    Route::post('/pendaftaran-wajah', [FaceRegistrationController::class, 'store'])
        ->name('face-registration.store');
});

require __DIR__.'/auth.php';
