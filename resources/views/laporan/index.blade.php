<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Laporan Kerja
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Catat dan kelola kegiatan magang kamu.
                </p>

            </div>


            <a
                href="{{ route('laporan.create') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 !text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition shadow-sm"
            >
                + Tambah Laporan
            </a>

        </div>

    </x-slot>


    <div class="py-8">

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- HEADER HALAMAN --}}

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>

                        <h1 class="text-2xl font-bold text-gray-800">
                            Laporan Kegiatan
                        </h1>

                        <p class="text-sm text-gray-500 mt-1">
                            Dokumentasikan kegiatan yang kamu lakukan selama magang.
                        </p>

                    </div>


                    <div>

                        <span class="inline-flex px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-semibold">
                            {{ $laporan->count() }} Laporan
                        </span>

                    </div>

                </div>

            </div>



            {{-- PESAN SUKSES --}}

            @if (session('success'))

                <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">

                    <div class="flex items-center gap-3">

                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold">
                            ✓
                        </div>

                        <p class="text-sm font-semibold text-green-700">
                            {{ session('success') }}
                        </p>

                    </div>

                </div>

            @endif



            {{-- DAFTAR LAPORAN --}}

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">


                {{-- HEADER LIST --}}

                <div class="p-6 border-b border-gray-100">

                    <h2 class="text-lg font-bold text-gray-800">
                        Semua Laporan
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Riwayat kegiatan magang kamu.
                    </p>

                </div>



                @forelse ($laporan as $item)

                    <div class="p-6 border-b border-gray-100 last:border-b-0 hover:bg-gray-50 transition">

                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">


                            {{-- INFORMASI LAPORAN --}}

                            <div class="flex-1 min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="text-lg font-semibold text-gray-800">
                                        {{ $item->judul }}
                                    </h3>


                                    {{-- STATUS --}}

                                    @if ($item->status === 'selesai')

                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                            Selesai
                                        </span>

                                    @elseif ($item->status === 'dikerjakan')

                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                            Dikerjakan
                                        </span>

                                    @else

                                        <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                            Direncanakan
                                        </span>

                                    @endif

                                </div>



                                {{-- TANGGAL + DURASI --}}

                                <div class="flex flex-wrap items-center gap-3 mt-2 text-sm text-gray-500">

                                    <span>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                    </span>


                                    @if ($item->durasi !== null)

                                        <span class="text-gray-300">
                                            •
                                        </span>

                                        <span>
                                            {{ $item->durasi }} menit
                                        </span>

                                    @endif

                                </div>



                                {{-- DESKRIPSI --}}

                                @if ($item->deskripsi)

                                    <p class="text-sm text-gray-600 mt-4 leading-relaxed">
                                        {{ $item->deskripsi }}
                                    </p>

                                @else

                                    <p class="text-sm text-gray-400 mt-4 italic">
                                        Tidak ada deskripsi.
                                    </p>

                                @endif



                                {{-- FILE LAMPIRAN --}}

                                @if ($item->file)

                                    @php
                                        $fileExists = \Illuminate\Support\Facades\Storage::disk('public')->exists($item->file);
                                        $fileName = basename($item->file);
                                        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                    @endphp


                                    @if ($fileExists)

                                        <div class="mt-5 p-4 bg-gray-50 border border-gray-200 rounded-xl">

                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">


                                                {{-- INFORMASI FILE --}}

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



                                                {{-- TOMBOL LIHAT --}}

                                                <a
                                                    href="{{ asset('storage/' . $item->file) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center justify-center px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-100 transition shrink-0"
                                                >
                                                    Lihat File
                                                </a>

                                            </div>

                                        </div>

                                    @endif

                                @endif


                            </div>



                            {{-- AKSI --}}

                            <div class="flex items-center gap-2 lg:pt-1">

                                {{-- SEMENTARA DISABLED --}}

                                <a
                                href="{{ route('laporan.edit', $item) }}"
                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200 transition"
                                >
                                    Edit
                                </a>


                                <form
                                    method="POST"
                                    action="{{ route('laporan.destroy', $item) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus laporan ini? File lampiran juga akan dihapus.');">
                                    
                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="px-4 py-2 bg-red-50 text-red-600 rounded-lg text-sm font-semibold hover:bg-red-100 transition"
                                    >
                                        Hapus
                                    </button>

                                </form>
                            </div>

                        </div>

                    </div>


                @empty


                    {{-- EMPTY STATE --}}

                    <div class="p-10 text-center">

                        <div class="w-16 h-16 mx-auto rounded-2xl bg-indigo-50 flex items-center justify-center text-3xl">
                            📝
                        </div>


                        <h3 class="mt-5 text-lg font-bold text-gray-800">
                            Belum Ada Laporan
                        </h3>


                        <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                            Kamu belum memiliki laporan kegiatan.
                            Tambahkan kegiatan magang pertama kamu.
                        </p>


                        <a
                            href="{{ route('laporan.create') }}"
                            class="inline-flex items-center justify-center mt-5 px-5 py-3 bg-indigo-600 !text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition"
                        >
                            + Tambah Laporan
                        </a>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>