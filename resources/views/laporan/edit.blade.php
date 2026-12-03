<x-app-layout>

    <x-slot name="header">

        <div>

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Laporan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi kegiatan magang kamu.
            </p>

        </div>

    </x-slot>


    <div class="py-8">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- HEADER --}}

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

                <div class="flex items-center gap-4">

                    <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-2xl">
                        ✏️
                    </div>

                    <div>

                        <h1 class="text-xl font-bold text-gray-800">
                            Edit Laporan Kerja
                        </h1>

                        <p class="text-sm text-gray-500 mt-1">
                            Ubah informasi laporan sesuai kebutuhan.
                        </p>

                    </div>

                </div>

            </div>



            {{-- ERROR --}}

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
                action="{{ route('laporan.update', $laporan) }}"
                enctype="multipart/form-data"
            >

                @csrf

                @method('PUT')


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
                                value="{{ old('tanggal', \Carbon\Carbon::parse($laporan->tanggal)->format('Y-m-d')) }}"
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
                                value="{{ old('judul', $laporan->judul) }}"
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
                            >{{ old('deskripsi', $laporan->deskripsi) }}</textarea>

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
                                    {{ old('status', $laporan->status) === 'direncanakan' ? 'selected' : '' }}
                                >
                                    Direncanakan
                                </option>

                                <option
                                    value="dikerjakan"
                                    {{ old('status', $laporan->status) === 'dikerjakan' ? 'selected' : '' }}
                                >
                                    Dikerjakan
                                </option>

                                <option
                                    value="selesai"
                                    {{ old('status', $laporan->status) === 'selesai' ? 'selected' : '' }}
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
                                value="{{ old('durasi', $laporan->durasi) }}"
                                min="0"
                                placeholder="Contoh: 120"
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            >

                        </div>



                        {{-- FILE LAMA --}}

                        @if ($laporan->file)

                            @php
                                $fileName = basename($laporan->file);
                                $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                            @endphp

                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    File Saat Ini
                                </label>


                                <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl">

                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                        <div class="flex items-center gap-3 min-w-0">

                                            <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center text-xl shrink-0">

                                                @if (in_array($extension, ['jpg', 'jpeg', 'png']))

                                                    🖼️

                                                @elseif ($extension === 'pdf')

                                                    📕

                                                @elseif (in_array($extension, ['doc', 'docx']))

                                                    📘

                                                @elseif (in_array($extension, ['xls', 'xlsx']))

                                                    📊

                                                @else

                                                    📄

                                                @endif

                                            </div>


                                            <div class="min-w-0">

                                                <p class="text-sm font-semibold text-gray-800 truncate">
                                                    {{ $fileName }}
                                                </p>

                                                <p class="text-xs text-gray-400 mt-1 uppercase">
                                                    File {{ $extension }}
                                                </p>

                                            </div>

                                        </div>


                                        <a
                                            href="{{ asset('storage/' . $laporan->file) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 shrink-0"
                                        >
                                            Lihat File
                                        </a>

                                    </div>


                                    <label class="flex items-center gap-2 mt-4 cursor-pointer">

                                        <input
                                            type="checkbox"
                                            name="hapus_file"
                                            value="1"
                                            class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                                        >

                                        <span class="text-sm text-red-600">
                                            Hapus file ini
                                        </span>

                                    </label>

                                </div>

                            </div>

                        @endif



                        {{-- FILE BARU --}}

                        <div>

                            <label
                                for="file"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                {{ $laporan->file ? 'Ganti File' : 'Lampiran File' }}

                                <span class="font-normal text-gray-400">
                                    (opsional)
                                </span>
                            </label>


                            <input
                                type="file"
                                id="file"
                                name="file"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-xl file:border-0
                                file:text-sm file:font-semibold
                                file:bg-indigo-50 file:text-indigo-700
                                hover:file:bg-indigo-100
                                border border-gray-300 rounded-xl"
                            >


                            <p class="text-xs text-gray-400 mt-2">
                                PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG — maksimal 20 MB.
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
                                Simpan Perubahan
                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>