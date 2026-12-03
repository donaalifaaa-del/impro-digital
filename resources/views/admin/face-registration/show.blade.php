<x-app-layout>

    <div class="min-h-screen bg-gray-100 text-gray-900 py-8">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-6">

                <a href="{{ route('admin.face-registration.index') }}"
                   class="text-sm text-blue-600 hover:text-blue-800">
                    ← Kembali ke Daftar Verifikasi
                </a>

                <h1 class="text-2xl font-bold mt-4">
                    Detail Verifikasi Wajah
                </h1>

                <p class="text-sm text-gray-600 mt-1">
                    Periksa foto dan identitas peserta sebelum memberikan keputusan.
                </p>

            </div>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- INFORMASI PESERTA --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

                <h2 class="text-lg font-semibold mb-5">
                    Informasi Peserta
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <p class="text-sm text-gray-500">Nama Peserta</p>
                        <p class="font-semibold mt-1">
                            {{ $faceRegistration->user->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-semibold mt-1">
                            {{ $faceRegistration->user->email ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">NIM / NIS</p>
                        <p class="font-semibold mt-1">
                            {{ $faceRegistration->user->nis_nim ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Asal Sekolah / Kampus</p>
                        <p class="font-semibold mt-1">
                            {{ $faceRegistration->user->asal_sekolah ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Jurusan</p>
                        <p class="font-semibold mt-1">
                            {{ $faceRegistration->user->jurusan ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Tanggal Pendaftaran</p>
                        <p class="font-semibold mt-1">
                            {{ $faceRegistration->created_at?->format('d F Y, H:i') ?? '-' }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- FOTO WAJAH --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

                <h2 class="text-lg font-semibold mb-2">
                    Foto Referensi Wajah
                </h2>

                <p class="text-sm text-gray-500 mb-5">
                    Foto yang dikirim peserta untuk keperluan verifikasi identitas.
                </p>

                <div class="flex justify-center bg-gray-50 border border-gray-200 rounded-xl p-4">

                    <img
                        src="{{ route('admin.face-registration.photo', $faceRegistration->id) }}"
                        alt="Foto wajah peserta"
                        class="max-h-96 max-w-full rounded-lg object-contain"
                    >

                </div>

            </div>

            {{-- STATUS PENDAFTARAN --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">

                <h2 class="text-lg font-semibold mb-4">
                    Status Verifikasi
                </h2>

                @if ($faceRegistration->status === 'pending')

                    <span class="inline-flex px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-700 font-semibold">
                        Menunggu Pemeriksaan
                    </span>

                @elseif ($faceRegistration->status === 'approved')

                    <span class="inline-flex px-3 py-1 rounded-full text-sm bg-green-100 text-green-700 font-semibold">
                        Disetujui
                    </span>

                @else

                    <span class="inline-flex px-3 py-1 rounded-full text-sm bg-red-100 text-red-700 font-semibold">
                        Ditolak
                    </span>

                @endif

                @if ($faceRegistration->diverifikasi_pada)

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <p class="text-sm text-gray-500">Diverifikasi Oleh</p>
                            <p class="font-semibold mt-1">
                                {{ $faceRegistration->verifier->name ?? 'Admin tidak tersedia' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Waktu Verifikasi</p>
                            <p class="font-semibold mt-1">
                                {{ $faceRegistration->diverifikasi_pada->format('d F Y, H:i') }}
                            </p>
                        </div>

                    </div>

                @endif

                @if ($faceRegistration->catatan_admin)

                    <div class="mt-5 p-4 bg-red-50 border border-red-200 rounded-lg">

                        <p class="text-sm font-semibold text-red-700">
                            Catatan Admin
                        </p>

                        <p class="text-sm text-red-700 mt-2">
                            {{ $faceRegistration->catatan_admin }}
                        </p>

                    </div>

                @endif

            </div>

            {{-- KEPUTUSAN ADMIN --}}
            @if ($faceRegistration->status === 'pending')

                <div class="bg-white border border-gray-200 rounded-xl p-6">

                    <h2 class="text-lg font-semibold mb-2">
                        Keputusan Admin
                    </h2>

                    <p class="text-sm text-gray-500 mb-5">
                        Pastikan foto dan informasi peserta sudah diperiksa.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">

                        {{-- SETUJUI --}}
                        <form
                            action="{{ route('admin.face-registration.approve', $faceRegistration->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pendaftaran wajah ini?')"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="w-full px-5 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold"
                            >
                                ✓ Setujui Pendaftaran
                            </button>

                        </form>

                        {{-- FORM TOLAK --}}
                        <button
                            type="button"
                            onclick="document.getElementById('form-penolakan').classList.toggle('hidden')"
                            class="px-5 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold"
                        >
                            Tolak Pendaftaran
                        </button>

                    </div>

                    {{-- CATATAN PENOLAKAN --}}
                    <div id="form-penolakan" class="hidden mt-6 pt-5 border-t border-gray-200">

                        <form
                            action="{{ route('admin.face-registration.reject', $faceRegistration->id) }}"
                            method="POST"
                        >

                            @csrf

                            <label class="block text-sm font-semibold mb-2">
                                Alasan Penolakan
                            </label>

                            <textarea
                                name="catatan_admin"
                                rows="4"
                                required
                                maxlength="1000"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Tuliskan alasan penolakan agar peserta mengetahui bagian yang perlu diperbaiki..."
                            >{{ old('catatan_admin') }}</textarea>

                            <button
                                type="submit"
                                onclick="return confirm('Apakah kamu yakin ingin menolak pendaftaran ini?')"
                                class="mt-4 px-5 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold"
                            >
                                Kirim Penolakan
                            </button>

                        </form>

                    </div>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
