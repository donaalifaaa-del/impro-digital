<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Jadwal Intern
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Atur shift kerja setiap peserta magang berdasarkan tanggal.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi error --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-semibold mb-1">Jadwal gagal disimpan.</p>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Pilih bulan --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
                <form method="GET" action="{{ route('admin.jadwal-intern.index') }}">
                    <div class="flex flex-wrap items-end gap-4">
                        <div>
                            <label for="bulan"
                                class="block text-sm font-semibold text-gray-700 mb-2">
                                Pilih Bulan
                            </label>
                            <input
                                type="month"
                                id="bulan"
                                name="bulan"
                                value="{{ $bulan }}"
                                required
                                class="rounded-xl border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                            >
                        </div>

                        <button type="submit"
                            class="px-4 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800">
                            Tampilkan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Form simpan jadwal --}}
            <form method="POST" action="{{ route('admin.jadwal-intern.store') }}">
                @csrf
                <input type="hidden" name="bulan" value="{{ $bulan }}">

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-6">
                    <div class="px-5 sm:px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-gray-900">
                                Jadwal Bulan {{ $tanggalAwal->translatedFormat('F Y') }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Pilih shift untuk setiap tanggal. Pilih Libur jika tidak masuk.
                            </p>
                        </div>

                        <button type="submit"
                            onclick="return confirm('Simpan jadwal bulanan untuk semua intern yang tampil?')"
                            class="inline-flex items-center justify-center px-5 py-3 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800">
                            Simpan Jadwal
                        </button>
                    </div>

                    <div class="w-full overflow-x-auto">
                        <table class="text-sm min-w-max border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100">
                                    <th class="px-4 py-4 text-left font-semibold text-gray-600 sticky left-0 z-20 bg-gray-50 w-[220px] min-w-[220px]">
                                        Intern
                                    </th>

                                    @for (
                                        $tanggal = $tanggalAwal->copy();
                                        $tanggal->lte($tanggalAkhir);
                                        $tanggal->addDay()
                                    )
                                        <th class="px-2 py-4 text-center font-semibold text-gray-600 min-w-[100px]">
                                            <div>{{ $tanggal->format('d') }}</div>
                                            <div class="text-xs font-normal text-gray-400 mt-1">
                                                {{ $tanggal->translatedFormat('D') }}
                                            </div>
                                        </th>
                                    @endfor
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @forelse ($interns as $intern)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 sticky left-0 z-10 bg-white w-[220px] min-w-[220px]">
                                            <div class="font-semibold text-gray-900">
                                                {{ $intern->name }}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $intern->asal_sekolah }}
                                            </div>
                                        </td>

                                        @for (
                                            $tanggal = $tanggalAwal->copy();
                                            $tanggal->lte($tanggalAkhir);
                                            $tanggal->addDay()
                                        )
                                            @php
                                                $tanggalKey = $tanggal->format('Y-m-d');

                                                $namaHari = [
                                                    'Sunday' => 'Minggu',
                                                    'Monday' => 'Senin',
                                                    'Tuesday' => 'Selasa',
                                                    'Wednesday' => 'Rabu',
                                                    'Thursday' => 'Kamis',
                                                    'Friday' => 'Jumat',
                                                    'Saturday' => 'Sabtu',
                                                ][$tanggal->format('l')];

                                                $pilihanShift = $jadwals->where('hari', $namaHari);

                                                $jadwalTersimpan = $jadwalIntern
                                                    ->get($intern->id, collect())
                                                    ->first(function ($item) use ($tanggalKey) {
                                                        return $item->tanggal->format('Y-m-d') === $tanggalKey;
                                                    });

                                                $nilaiTerpilih = old(
                                                    "jadwal.{$intern->id}.{$tanggalKey}",
                                                    $jadwalTersimpan?->jadwal_id ?? ''
                                                );
                                            @endphp

                                            <td class="px-2 py-3 text-center min-w-[100px]">
                                                <select
                                                    name="jadwal[{{ $intern->id }}][{{ $tanggalKey }}]"
                                                    class="w-[94px] rounded-lg border-gray-300 text-xs focus:border-gray-500 focus:ring-gray-500"
                                                    aria-label="Shift {{ $intern->name }} tanggal {{ $tanggal->format('d-m-Y') }}"
                                                >
                                                    <option value=""
                                                        @selected($nilaiTerpilih === '' || $nilaiTerpilih === null)>
                                                        Libur
                                                    </option>

                                                    @foreach ($pilihanShift as $shift)
                                                        <option
                                                            value="{{ $shift->id }}"
                                                            @selected((string) $nilaiTerpilih === (string) $shift->id)
                                                        >
                                                            {{ $shift->shift }}
                                                            ({{ \Carbon\Carbon::parse($shift->jam_mulai)->format('H:i') }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        @endfor
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $tanggalAwal->daysInMonth + 1 }}"
                                            class="px-6 py-12 text-center text-gray-500">
                                            Belum ada peserta intern.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-5 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <p class="text-xs text-gray-500">
                            Perubahan baru berlaku setelah tombol Simpan Jadwal ditekan.
                        </p>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>