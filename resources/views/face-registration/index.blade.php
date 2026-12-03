
<x-app-layout>
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    Pendaftaran Wajah
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Daftarkan foto wajah untuk keperluan verifikasi identitas saat presensi.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">

                {{-- STATUS PENDAFTARAN --}}
                <div class="mb-6 flex items-center justify-between gap-3">
                    <h3 class="font-bold text-gray-900">
                        Status Pendaftaran
                    </h3>

                    @php
                        $status = $pendaftaranWajah?->status;
                    @endphp

                    @if ($status === 'approved')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            Terverifikasi
                        </span>
                    @elseif ($status === 'pending')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                            Menunggu Pemeriksaan
                        </span>
                    @elseif ($status === 'rejected')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                            Ditolak
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                            Belum Terdaftar
                        </span>
                    @endif
                </div>

                @if ($status === 'approved')
                    <div class="rounded-xl bg-green-50 border border-green-200 p-4 text-sm text-green-800">
                        Pendaftaran wajah kamu sudah disetujui admin.
                    </div>

                @elseif ($status === 'pending')
                    <div class="rounded-xl bg-yellow-50 border border-yellow-200 p-4 text-sm text-yellow-800">
                        Foto wajah sudah dikirim dan sedang menunggu pemeriksaan admin.
                    </div>

                @elseif ($status === 'rejected')
                    <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                        Pendaftaran wajah ditolak.
                        @if ($pendaftaranWajah->catatan_admin)
                            <p class="mt-2">
                                Catatan admin:
                                {{ $pendaftaranWajah->catatan_admin }}
                            </p>
                        @endif
                    </div>
                @endif

                @if ($status !== 'approved' && $status !== 'pending')

                    <form
                        action="{{ route('face-registration.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        id="faceRegistrationForm"
                    >
                        @csrf

                        {{-- KAMERA --}}
                        <div class="mt-6">
                            <h3 class="font-semibold text-gray-900 mb-2">
                                Ambil Foto Wajah
                            </h3>

                            <p class="text-sm text-gray-500 mb-4">
                                Pastikan wajah terlihat jelas, pencahayaan cukup,
                                dan kamera berada sejajar dengan wajah.
                            </p>

                            <div class="relative overflow-hidden rounded-xl bg-gray-900 aspect-video flex items-center justify-center">
                                <video
                                    id="cameraPreview"
                                    autoplay
                                    playsinline
                                    muted
                                    class="hidden w-full h-full object-cover"
                                ></video>

                                <img
                                    id="photoPreview"
                                    class="hidden w-full h-full object-cover"
                                    alt="Preview foto wajah"
                                >

                                <div id="cameraPlaceholder"
                                    class="text-center text-white p-5">
                                    <div class="text-5xl mb-3">📷</div>
                                    <p class="text-sm">
                                        Kamera belum diaktifkan
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-3">
                                <button
                                    type="button"
                                    id="startCamera"
                                    class="px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700"
                                >
                                    Aktifkan Kamera
                                </button>

                                <button
                                    type="button"
                                    id="capturePhoto"
                                    disabled
                                    class="px-4 py-2.5 rounded-xl bg-green-600 text-white text-sm font-semibold disabled:opacity-40"
                                >
                                    Ambil Foto
                                </button>

                                <button
                                    type="button"
                                    id="retakePhoto"
                                    class="hidden px-4 py-2.5 rounded-xl bg-gray-200 text-gray-700 text-sm font-semibold"
                                >
                                    Ambil Ulang
                                </button>
                            </div>

                            <p id="cameraMessage"
                                class="mt-3 text-xs text-gray-500">
                                Izinkan akses kamera ketika browser meminta izin.
                            </p>

                            <input
                                type="file"
                                name="foto_wajah"
                                id="fotoWajah"
                                accept="image/jpeg,image/png"
                                class="hidden"
                                required
                            >
                        </div>

                        {{-- PERSETUJUAN --}}
                        <div class="mt-6 rounded-xl border border-gray-200 p-4">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="persetujuan"
                                    value="1"
                                    required
                                    class="mt-1 rounded border-gray-300 text-blue-600"
                                >

                                <span class="text-sm text-gray-700">
                                    Saya menyetujui pengambilan dan pemrosesan
                                    foto wajah saya sebagai data biometrik untuk
                                    keperluan verifikasi identitas dalam sistem
                                    presensi magang. Saya memahami tujuan
                                    penggunaan, pembatasan akses, dan
                                    penyimpanan data tersebut.
                                </span>
                            </label>
                        </div>

                        {{-- TOMBOL KIRIM --}}
                        <div class="mt-6 flex justify-end">
                            <button
                                type="submit"
                                id="submitRegistration"
                                disabled
                                class="px-6 py-3 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 disabled:opacity-40"
                            >
                                Kirim Pendaftaran
                            </button>
                        </div>

                    </form>
                @endif

            </div>
        </div>
    </div>

    {{-- JAVASCRIPT KAMERA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const video = document.getElementById('cameraPreview');
            const photoPreview = document.getElementById('photoPreview');
            const placeholder = document.getElementById('cameraPlaceholder');

            const startButton = document.getElementById('startCamera');
            const captureButton = document.getElementById('capturePhoto');
            const retakeButton = document.getElementById('retakePhoto');
            const submitButton = document.getElementById('submitRegistration');

            const fileInput = document.getElementById('fotoWajah');
            const message = document.getElementById('cameraMessage');

            if (!video) return;

            let cameraStream = null;

            function stopCamera() {
                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                    cameraStream = null;
                }

                video.srcObject = null;
            }

            startButton.addEventListener('click', async function () {
                try {
                    if (!navigator.mediaDevices?.getUserMedia) {
                        throw new Error('Browser tidak mendukung akses kamera.');
                    }

                    stopCamera();

                    cameraStream = await navigator.mediaDevices.getUserMedia({
                        audio: false,
                        video: {
                            facingMode: 'user',
                            width: { ideal: 1280 },
                            height: { ideal: 720 }
                        }
                    });

                    video.srcObject = cameraStream;
                    video.classList.remove('hidden');
                    photoPreview.classList.add('hidden');
                    placeholder.classList.add('hidden');

                    await video.play();

                    captureButton.disabled = false;
                    startButton.classList.add('hidden');

                    message.textContent = 'Kamera aktif. Posisikan wajah di tengah kamera.';

                } catch (error) {
                    message.textContent =
                        error.message || 'Kamera gagal diaktifkan. Periksa izin kamera.';
                }
            });

            captureButton.addEventListener('click', function () {

                if (!video.videoWidth || !video.videoHeight) {
                    message.textContent = 'Kamera belum siap. Silakan tunggu.';
                    return;
                }

                const canvas = document.createElement('canvas');

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;

                const context = canvas.getContext('2d');

                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                canvas.toBlob(function (blob) {

                    if (!blob) {
                        message.textContent = 'Gagal mengambil foto.';
                        return;
                    }

                    const file = new File(
                        [blob],
                        'foto-wajah.jpg',
                        { type: 'image/jpeg' }
                    );

                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);

                    fileInput.files = dataTransfer.files;

                    photoPreview.src = URL.createObjectURL(blob);
                    photoPreview.classList.remove('hidden');

                    video.classList.add('hidden');
                    placeholder.classList.add('hidden');

                    stopCamera();

                    captureButton.classList.add('hidden');
                    retakeButton.classList.remove('hidden');
                    submitButton.disabled = false;

                    message.textContent = 'Foto berhasil diambil. Silakan periksa sebelum dikirim.';

                }, 'image/jpeg', 0.90);

            });

            retakeButton.addEventListener('click', function () {

                fileInput.value = '';
                photoPreview.src = '';
                photoPreview.classList.add('hidden');

                retakeButton.classList.add('hidden');
                startButton.classList.remove('hidden');
                captureButton.classList.remove('hidden');
                captureButton.disabled = true;

                submitButton.disabled = true;

                placeholder.classList.remove('hidden');

                message.textContent = 'Silakan aktifkan kamera kembali untuk mengambil foto baru.';
            });

            document.getElementById('faceRegistrationForm')
                .addEventListener('submit', function (event) {

                    if (!fileInput.files.length) {
                        event.preventDefault();
                        message.textContent = 'Silakan ambil foto wajah terlebih dahulu.';
                        return;
                    }

                    stopCamera();
                });

            window.addEventListener('pagehide', stopCamera);

        });
    </script>
</x-app-layout>
