
<x-app-layout>

    <div class="min-h-screen bg-gray-100 text-gray-900 py-8">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Dashboard Admin
                    </h2>
                    <h1 class="mt-1 text-sm text-gray-600">
                        Selamat datang, {{ auth()->user()->name }} 👋
                    </h1>
                </div>

                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm text-gray-700">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    Live Monitoring
                </span>
            </div>


            {{-- MONITORING PRESENSI --}}
            <div class="rounded-2xl bg-white border border-gray-200 p-6 sm:p-8">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-900">
                        Monitoring Presensi
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

                    {{-- KIRI: CHART --}}
                    <div class="flex flex-col items-center justify-center">

                        <div class="w-full text-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900">
                                Statistik Presensi
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Komposisi kehadiran peserta magang.
                            </p>
                        </div>

                        <div class="relative w-56 h-56 sm:w-64 sm:h-64">
                            <canvas id="presensiDonutChart"></canvas>
                        </div>

                        
<div class="mt-5 flex flex-wrap justify-center gap-6 text-xs text-gray-700">

    <span class="flex items-center gap-2">
        <span class="w-3 h-3 rounded-full bg-green-600"></span>
        Hadir
    </span>

    <span class="flex items-center gap-2">
        <span class="w-3 h-3 rounded-full bg-blue-600"></span>
        Izin
    </span>

    <span class="flex items-center gap-2">
        <span class="w-3 h-3 rounded-full bg-amber-500"></span>
        Terlambat
    </span>

</div>

                    </div>


                    {{-- KANAN: STATISTIK --}}
                    
{{-- KANAN: EMPAT KARTU STATISTIK --}}
<div class="space-y-4">

    {{-- TOTAL PESERTA --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <p class="text-sm font-medium text-gray-500">
            Total Peserta
        </p>
        <p class="mt-2 text-3xl font-bold text-gray-900">
            {{ $totalIntern }}
        </p>
    </div>

    {{-- HADIR --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <p class="text-sm font-medium text-gray-500">
            Hadir
        </p>
        <p class="mt-2 text-3xl font-bold text-green-600">
            {{ $hadir }}
        </p>
    </div>

    {{-- IZIN --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <p class="text-sm font-medium text-gray-500">
            Izin
        </p>
        <p class="mt-2 text-3xl font-bold text-blue-600">
            {{ $izin }}
        </p>
    </div>

    {{-- TERLAMBAT --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5">
        <p class="text-sm font-medium text-gray-500">
            Terlambat
        </p>
        <p class="mt-2 text-3xl font-bold text-amber-600">
            {{ $terlambat }}
        </p>
    </div>

</div>


                </div>
            </div>


          {{-- GRID PERFORMA DAN PERSETUJUAN --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">  
{{-- PERFORMA PRESENSI --}}
<div class="lg:col-span-2 min-w-0 rounded-2xl bg-white border border-gray-200 p-6 sm:p-8">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h3 class="text-lg font-bold text-gray-900">
                Performa Presensi
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Urutan kedatangan peserta hari ini
            </p>
        </div>

        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
            Hari Ini
        </span>

    </div>

    {{-- TABEL --}}
    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead>
                <tr class="border-b border-gray-200 text-gray-500">

                    <th class="py-4 px-3 font-semibold">No.</th>

                    <th class="py-4 px-3 font-semibold">
                        Nama Peserta
                    </th>

                    <th class="py-4 px-3 font-semibold">
                        Shift
                    </th>

                    <th class="py-4 px-3 font-semibold">
                        Jam Masuk
                    </th>

                    <th class="py-4 px-3 font-semibold">
                        Status
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($performaPresensi as $index => $item)

                    <tr class="hover:bg-gray-50 transition">

                        <td class="py-4 px-3 text-gray-500">
                            {{ $index + 1 }}
                        </td>

                        <td class="py-4 px-3">
                            <p class="font-semibold text-gray-800">
                                {{ $item->user->name ?? '-' }}
                            </p>
                        </td>

                        <td class="py-4 px-3 text-gray-600">
                            {{ $item->jadwal->shift ?? '-' }}
                        </td>

                        <td class="py-4 px-3 font-semibold text-gray-800">
                            {{ \Carbon\Carbon::parse($item->jam_masuk)->format('H:i:s') }}
                        </td>

                        <td class="py-4 px-3">

                            @if ($item->status === 'terlambat')

                                <span class="inline-flex px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                    Terlambat {{ $item->menit_terlambat }} menit
                                </span>

                            @else

                                <span class="inline-flex px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                    Tepat Waktu
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="py-12 text-center">

                            <div class="flex flex-col items-center gap-2">

                                <p class="font-semibold text-gray-700">
                                    Belum ada data presensi
                                </p>

                                <p class="text-sm text-gray-400">
                                    Data peserta akan muncul setelah melakukan presensi hari ini.
                                </p>

                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div> {{-- PENUTUP KARTU PERFORMA PRESENSI --}}

{{-- KARTU PERSETUJUAN PRESENSI PULANG --}}
<div class="min-w-0 rounded-2xl bg-white border border-gray-200 p-6">

    {{-- HEADER --}}
    <div class="flex items-start justify-between gap-3 mb-6">

        <div>
            <h3 class="text-lg font-bold text-gray-900">
                Persetujuan Pulang
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Permohonan yang perlu diperiksa
            </p>
        </div>

        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-50 text-amber-600">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-5 h-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4-5.7V5a2 2 0 0 0-4 0v.3A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 0 1-6 0v-1m6 0H9"/>
            </svg>
        </div>

    </div>

    {{-- JUMLAH MENUNGGU --}}
    <div class="flex items-center justify-between rounded-xl bg-amber-50 border border-amber-100 p-4 mb-5">

        <div>
            <p class="text-sm text-amber-700 font-medium">
                Menunggu persetujuan
            </p>

            <p class="text-3xl font-bold text-amber-700 mt-1">
                {{ $menungguVerifikasiPulang }}
            </p>
        </div>

        <span class="text-xs font-semibold text-amber-700 bg-white px-3 py-1.5 rounded-full">
            Permohonan
        </span>

    </div>

    {{-- DAFTAR PERMOHONAN --}}
    <div class="space-y-4">

        @forelse ($daftarMenungguVerifikasiPulang as $item)

            <div class="border border-gray-100 rounded-xl p-4 hover:border-amber-200 transition">

                <div class="flex items-start justify-between gap-2">

                    <div class="min-w-0">

                        <p class="font-semibold text-gray-800 text-sm">
                            {{ $item->user->name ?? '-' }}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                            ·
                            {{ \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') }} WIB
                        </p>

                    </div>

                    <span class="shrink-0 text-xs font-semibold text-amber-700 bg-amber-50 px-2 py-1 rounded-full">
                        Menunggu
                    </span>

                </div>

                <div class="mt-3">

                    <p class="text-xs text-gray-500">
                        Alasan kepulangan
                    </p>

                    <p class="text-sm text-gray-700 mt-1 font-medium">
                        {{ $item->alasan_pulang ?? '-' }}
                    </p>

                    @if ($item->keterangan_pulang)
                        <p class="text-xs text-gray-500 mt-2 break-words">
                            {{ $item->keterangan_pulang }}
                        </p>
                    @endif

                </div>

                <div class="mt-4">

                    <a href="{{ route('admin.absensi.show', $item) }}"
                        class="inline-flex items-center justify-center w-full gap-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold py-2.5 px-4 transition">

                        Periksa Permohonan

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 5l7 7-7 7"/>
                        </svg>

                    </a>

                </div>

            </div>

        @empty

            <div class="py-10 text-center">

                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 13l4 4L19 7"/>
                    </svg>

                </div>

                <p class="font-semibold text-gray-700 text-sm">
                    Tidak ada permohonan tertunda
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    Semua permohonan sudah diperiksa.
                </p>

            </div>

        @endforelse

    </div>

</div>

{{-- PENUTUP GRID --}}
</div>

</div>


        </div>
    </div>


    {{-- CHART JS --}}
    
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('presensiDonutChart');

    if (!canvas) return;

    const hadir = {{ (int) $hadir }};
    const izin = {{ (int) $izin }};
    const terlambat = {{ (int) $terlambat }};

    const dataValues = [hadir, izin, terlambat];

    const total = dataValues.reduce((a, b) => a + b, 0);

    new Chart(canvas.getContext('2d'), {

        type: 'doughnut',

        data: {
            labels: ['Hadir', 'Izin', 'Terlambat'],

            datasets: [{
                data: total === 0 ? [1] : dataValues,

                backgroundColor: total === 0
                    ? ['#e5e7eb']
                    : ['#16a34a', '#2563eb', '#f59e0b'],

                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 5
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    enabled: total > 0
                }
            }
        }
    });

});
</script>


</x-app-layout>
