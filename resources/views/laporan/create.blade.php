<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Laporan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Tambahkan kegiatan magang yang telah kamu lakukan.
            </p>
        </div>
    </x-slot>


    <div class="py-8">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

                <div class="flex items-center gap-4">

                    <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-2xl">
                        📝
                    </div>

                    <div>
                        <h1 class="text-xl font-bold text-gray-800">
                            Tambah Laporan Kerja
                        </h1>

                        <p class="text-sm text-gray-500 mt-1">
                            Dokumentasikan kegiatan yang kamu lakukan selama magang.
                        </p>
                    </div>

                </div>

            </div>


            {{-- ERROR VALIDASI --}}
            @if ($errors->any())

                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">

                    <div class="flex items-start gap-3">

                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-bold shrink-0">
                            !
                        </div>

                        <div>

                            <p class="text-sm font-semibold text-red-700">
                                Ada data yang perlu diperbaiki.
                            </p>

                            <ul class="mt-2 text-sm text-red-600 list-disc list-inside space-y-1">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>

            @endif


            {{-- FORM --}}
            <form
                method="POST"
                action="{{ route('laporan.store') }}"
                enctype="multipart/form-data"
            >

                @csrf


                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                    <div class="p-6 sm:p-8 space-y-6">


                        {{-- TANGGAL --}}
                        <div>

                            <label
                                for="tanggal"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Tanggal
                            </label>

                            <input
                                type="date"
                                id="tanggal"
                                name="tanggal"
                                value="{{ old('tanggal', date('Y-m-d')) }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            >

                        </div>


                        {{-- JUDUL --}}
                        <div>

                            <label
                                for="judul"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Judul Kegiatan
                            </label>

                            <input
                                type="text"
                                id="judul"
                                name="judul"
                                value="{{ old('judul') }}"
                                placeholder="Contoh: Membuat halaman dashboard"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            >

                        </div>


                        {{-- DESKRIPSI --}}
                        <div>

                            <label
                                for="deskripsi"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Deskripsi
                            </label>

                            <textarea
                                id="deskripsi"
                                name="deskripsi"
                                rows="5"
                                placeholder="Jelaskan kegiatan yang dikerjakan..."
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm resize-none"
                            >{{ old('deskripsi') }}</textarea>

                            <p class="text-xs text-gray-400 mt-2">
                                Jelaskan secara singkat kegiatan yang kamu lakukan.
                            </p>

                        </div>


                        {{-- STATUS --}}
                        <div>

                            <label
                                for="status"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Status
                            </label>

                            <select
                                id="status"
                                name="status"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            >

                                <option
                                    value="direncanakan"
                                    {{ old('status') === 'direncanakan' ? 'selected' : '' }}
                                >
                                    Direncanakan
                                </option>

                                <option
                                    value="dikerjakan"
                                    {{ old('status') === 'dikerjakan' ? 'selected' : '' }}
                                >
                                    Dikerjakan
                                </option>

                                <option
                                    value="selesai"
                                    {{ old('status') === 'selesai' ? 'selected' : '' }}
                                >
                                    Selesai
                                </option>

                            </select>

                        </div>


                        {{-- DURASI --}}
                        <div>

                            <label
                                for="durasi"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Durasi
                                <span class="font-normal text-gray-400">
                                    (menit)
                                </span>
                            </label>

                            <input
                                type="number"
                                id="durasi"
                                name="durasi"
                                value="{{ old('durasi') }}"
                                min="0"
                                placeholder="Contoh: 120"
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            >

                        </div>


                        {{-- UPLOAD FILE --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Lampiran File
                                <span class="font-normal text-gray-400">
                                    (opsional)
                                </span>
                            </label>


                            <div
                                id="uploadArea"
                                class="relative border-2 border-dashed border-gray-300 rounded-2xl p-6 sm:p-8 text-center hover:border-indigo-400 hover:bg-indigo-50/30 transition cursor-pointer"
                            >

                                {{-- INPUT FILE --}}
                                <input
                                    type="file"
                                    id="file"
                                    name="file"
                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                    class="hidden"
                                >


                                {{-- TAMPILAN AWAL --}}
                                <div id="uploadDefault">

                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-50 flex items-center justify-center text-3xl mb-4">
                                        📎
                                    </div>

                                    <p class="text-sm font-semibold text-gray-700">
                                        Upload file pendukung
                                    </p>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Klik di sini untuk memilih file
                                    </p>

                                    <p class="text-xs text-gray-400 mt-3">
                                        PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Maksimal 20 MB
                                    </p>

                                </div>


                                {{-- FILE TERPILIH --}}
                                <div
                                    id="fileSelected"
                                    class="hidden"
                                >

                                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">

                                        <div
                                            id="fileIcon"
                                            class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-2xl shrink-0"
                                        >
                                            📄
                                        </div>


                                        <div class="text-center sm:text-left min-w-0">

                                            <p
                                                id="fileName"
                                                class="text-sm font-semibold text-gray-800 break-all"
                                            ></p>

                                            <p
                                                id="fileSize"
                                                class="text-xs text-gray-500 mt-1"
                                            ></p>

                                            <button
                                                type="button"
                                                id="removeFile"
                                                class="mt-2 text-xs font-semibold text-red-500 hover:text-red-700"
                                            >
                                                Hapus file
                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <p class="text-xs text-gray-400 mt-2">
                                File digunakan sebagai bukti atau dokumentasi tambahan kegiatan.
                            </p>

                        </div>

                    </div>


                    {{-- BUTTON --}}
                    <div class="px-6 sm:px-8 py-5 bg-gray-50 border-t border-gray-100">

                        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                            <a
                                href="{{ route('laporan.index') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition"
                            >
                                Batal
                            </a>


                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 !text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition shadow-sm"
                            >
                                Simpan Laporan
                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- JAVASCRIPT UPLOAD FILE --}}
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('file');

            const uploadDefault = document.getElementById('uploadDefault');
            const fileSelected = document.getElementById('fileSelected');

            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const fileIcon = document.getElementById('fileIcon');

            const removeFile = document.getElementById('removeFile');


            // Klik area upload
            uploadArea.addEventListener('click', function (event) {

                if (event.target === removeFile) {
                    return;
                }

                fileInput.click();

            });


            // File dipilih
            fileInput.addEventListener('change', function () {

                if (!this.files || !this.files.length) {
                    return;
                }

                const file = this.files[0];

                // Maksimal 20 MB
                const maxSize = 20 * 1024 * 1024;

                if (file.size > maxSize) {

                    alert('Ukuran file terlalu besar. Maksimal 20 MB.');

                    this.value = '';

                    return;
                }


                fileName.textContent = file.name;

                fileSize.textContent = formatFileSize(file.size);


                // Icon berdasarkan tipe file
                const extension = file.name
                    .split('.')
                    .pop()
                    .toLowerCase();


                if (['jpg', 'jpeg', 'png'].includes(extension)) {

                    fileIcon.textContent = '🖼️';

                } else if (extension === 'pdf') {

                    fileIcon.textContent = '📕';

                } else if (['doc', 'docx'].includes(extension)) {

                    fileIcon.textContent = '📘';

                } else if (['xls', 'xlsx'].includes(extension)) {

                    fileIcon.textContent = '📊';

                } else {

                    fileIcon.textContent = '📄';

                }


                uploadDefault.classList.add('hidden');

                fileSelected.classList.remove('hidden');

            });


            // Hapus file
            removeFile.addEventListener('click', function (event) {

                event.stopPropagation();

                fileInput.value = '';

                uploadDefault.classList.remove('hidden');

                fileSelected.classList.add('hidden');

            });


            // Format ukuran file
            function formatFileSize(bytes) {

                if (bytes < 1024) {

                    return bytes + ' B';

                }

                if (bytes < 1024 * 1024) {

                    return (bytes / 1024).toFixed(1) + ' KB';

                }

                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';

            }

        });

    </script>

</x-app-layout>