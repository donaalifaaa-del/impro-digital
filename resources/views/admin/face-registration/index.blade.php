<x-app-layout>

    <div class="min-h-screen bg-gray-100 text-gray-900 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    Verifikasi Wajah
                </h1>
                <p class="mt-1 text-sm text-gray-600">
                    Kelola dan periksa pendaftaran wajah peserta magang.
                </p>
            </div>

            {{-- RINGKASAN --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <p class="text-sm text-gray-500">Total Pendaftaran</p>
                    <p class="text-3xl font-bold mt-2">
                        {{ $pendaftaran->total() }}
                    </p>
                </div>

                <div class="bg-white border border-yellow-200 rounded-xl p-5">
                    <p class="text-sm text-yellow-700">Menunggu Pemeriksaan</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">
                        {{ \App\Models\FaceRegistration::where('status', 'pending')->count() }}
                    </p>
                </div>

                <div class="bg-white border border-green-200 rounded-xl p-5">
                    <p class="text-sm text-green-700">Sudah Disetujui</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">
                        {{ \App\Models\FaceRegistration::where('status', 'approved')->count() }}
                    </p>
                </div>

            </div>

            {{-- TABEL PENDAFTARAN --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

                <div class="p-5 border-b border-gray-200">
                    <h2 class="text-lg font-semibold">
                        Daftar Pendaftaran Wajah
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Periksa identitas dan status pendaftaran peserta.
                    </p>
                </div>

                @if ($pendaftaran->isEmpty())

                    <div class="p-10 text-center">
                        <p class="text-gray-500">
                            Belum ada peserta yang mendaftarkan wajah.
                        </p>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-6 py-4">No.</th>
                                    <th class="px-6 py-4">Nama Peserta</th>
                                    <th class="px-6 py-4">Email</th>
                                    <th class="px-6 py-4">Tanggal Daftar</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach ($pendaftaran as $item)

                                    <tr class="hover:bg-gray-50">

                                        <td class="px-6 py-4">
                                            {{ $pendaftaran->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold text-gray-900">
                                            {{ $item->user->name ?? 'Peserta tidak ditemukan' }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $item->user->email ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            {{ $item->created_at?->format('d-m-Y H:i') ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4">

                                            @if ($item->status === 'pending')
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                                    Menunggu
                                                </span>
                                            @elseif ($item->status === 'approved')
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                    Disetujui
                                                </span>
                                            @elseif ($item->status === 'rejected')
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-700">
                                                    {{ $item->status }}
                                                </span>
                                            @endif

                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ route('admin.face-registration.show', $item->id) }}"
                                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                                Lihat Detail
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="p-5 border-t border-gray-200">
                        {{ $pendaftaran->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>
