@extends('layouts.dashboard')
@section('page_title', 'JADWAL')

@section('content')
<div x-data="{
    selectedChild: 'all',
    selectedDate: '2026-11-28',
    agendas: {
        '2026-11-05': { label: 'Kamis, 5 November 2026', child: 'Fajar Nugraha', time: 'Kamis 16.00–18.00 WIB', status: 'Selesai' },
        '2026-11-07': { label: 'Sabtu, 7 November 2026', child: 'Ahmad Rizky Pratama', time: 'Sabtu 07.30–09.30 WIB', status: 'Selesai' },
        '2026-11-12': { label: 'Kamis, 12 November 2026', child: 'Fajar Nugraha', time: 'Kamis 16.00–18.00 WIB', status: 'Selesai' },
        '2026-11-14': { label: 'Sabtu, 14 November 2026', child: 'Nayla Putri Maharani', time: 'Sabtu 07.30–09.30 WIB', status: 'Selesai' },
        '2026-11-19': { label: 'Kamis, 19 November 2026', child: 'Fajar Nugraha', time: 'Kamis 16.00–18.00 WIB', status: 'Selesai' },
        '2026-11-21': { label: 'Sabtu, 21 November 2026', child: 'Ahmad Rizky Pratama', time: 'Sabtu 07.30–09.30 WIB', status: 'Selesai' },
        '2026-11-26': { label: 'Kamis, 26 November 2026', child: 'Fajar Nugraha', time: 'Kamis 16.00–18.00 WIB', status: 'Terjadwal' },
        '2026-11-28': { label: 'Sabtu, 28 November 2026', child: 'Ahmad Rizky Pratama', time: 'Sabtu 07.30–09.30 WIB', status: 'Terjadwal' },
    },
    formatEmptyDate(dateStr) {
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const d = new Date(dateStr);
        return days[d.getDay()] + ', ' + d.getDate() + ' November 2026';
    }
}">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="font-bold text-base">Jadwal latihan anak</h2>
            <p class="text-xs text-gray-500">Pantau agenda latihan dan sesi mendatang dalam satu tempat.</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl px-4 py-2 min-w-[200px]">
            <label class="block text-[9px] font-bold uppercase text-gray-400">ANAK</label>
            <select x-model="selectedChild" class="w-full text-xs font-semibold bg-transparent focus:outline-none">
                <option value="all">Semua anak</option>
                <option value="Ahmad Rizky Pratama">Ahmad Rizky Pratama</option>
                <option value="Nayla Putri Maharani">Nayla Putri Maharani</option>
                <option value="Fajar Nugraha">Fajar Nugraha</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <div class="lg:col-span-8 bg-white border border-gray-200 rounded-2xl p-6">
            <h3 class="font-display text-xl font-bold text-center mb-6">November 2026</h3>
            <div class="grid grid-cols-7 gap-2 text-center text-xs font-semibold text-gray-500 mb-3">
                <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
            </div>
            <div class="grid grid-cols-7 gap-2.5 text-center text-sm font-bold">
                @for($i = 0; $i < 6; $i++) <div></div> @endfor
                @for($day = 1; $day <= 30; $day++)
                    @php
                        $dateKey = '2026-11-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                        $hasAgenda = in_array($day, [5, 7, 12, 14, 19, 21, 26, 28]);
                    @endphp
                    <button type="button"
                        @click="selectedDate = '{{ $dateKey }}'"
                        :class="selectedDate === '{{ $dateKey }}'
                            ? '{{ $hasAgenda ? 'bg-[#0B0B0B] text-[#F5EB18] ring-2 ring-[#F5EB18]' : 'bg-[#FCFBE7] text-black ring-2 ring-[#F5EB18]' }}'
                            : '{{ $hasAgenda ? 'bg-[#0B0B0B] text-[#F5EB18]' : 'bg-[#FCFBE7] text-gray-700 hover:bg-gray-100' }}'"
                        class="py-3.5 rounded-xl transition">
                        {{ $day }}
                    </button>
                @endfor
            </div>
        </div>

        <div class="lg:col-span-4 bg-[#0B0B0B] text-white rounded-2xl p-6 flex flex-col justify-between">
            <template x-if="agendas[selectedDate]">
                <div>
                    <h3 class="font-display text-2xl font-bold">DETAIL AGENDA</h3>
                    <p class="text-xs font-bold text-[#F5EB18] mt-1 pb-4 border-b border-white/10" x-text="agendas[selectedDate].label"></p>
                    <div class="mt-5 space-y-4 text-xs">
                        <div><p class="text-[10px] text-gray-400 uppercase">ANAK</p><p class="font-display text-lg font-bold mt-0.5" x-text="agendas[selectedDate].child"></p></div>
                        <div><p class="text-[10px] text-gray-400 uppercase">SESI LATIHAN</p><p class="font-semibold mt-0.5" x-text="agendas[selectedDate].time"></p></div>
                        <div><p class="text-[10px] text-gray-400 uppercase">LOKASI</p><p class="font-semibold mt-0.5">Golden Combat Sports</p><p class="text-[11px] text-gray-400">Dojo utama • Jakarta</p></div>
                        <div><span :class="agendas[selectedDate].status === 'Selesai' ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-black'" class="inline-block px-4 py-1 rounded-full text-[10px] font-bold" x-text="agendas[selectedDate].status"></span></div>
                    </div>
                </div>
            </template>
            <template x-if="!agendas[selectedDate]">
                <div>
                    <h3 class="font-display text-2xl font-bold">DETAIL AGENDA</h3>
                    <p class="text-xs font-bold text-[#F5EB18] mt-1 pb-4 border-b border-white/10" x-text="formatEmptyDate(selectedDate)"></p>
                    <div class="mt-6">
                        <h4 class="font-display text-xl font-bold mb-2">TIDAK ADA AGENDA</h4>
                        <p class="text-xs text-gray-400 leading-relaxed mb-6">Tidak ada latihan pada tanggal ini. Pilih tanggal hitam untuk melihat jadwal dan detail sesi anak.</p>
                        <button type="button" @click="selectedDate = '2026-11-26'" class="w-full bg-[#F5EB18] text-black font-bold text-xs py-3 rounded-full hover:brightness-95 transition">Lihat sesi berikutnya ↗</button>
                    </div>
                </div>
            </template>
            <p class="text-[10px] text-gray-400 mt-6">Datang 15 menit sebelum latihan.</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <template x-if="agendas[selectedDate]">
            <div>
                <div class="flex justify-between items-center mb-4"><h3 class="font-display text-xl font-bold">SESI MENDATANG</h3><span class="text-xs text-gray-400">November 2026</span></div>
                <table class="w-full text-left text-xs">
                    <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200"><tr><th class="pb-3">Tanggal</th><th class="pb-3">Jam (WIB)</th><th class="pb-3">Anak</th><th class="pb-3">Status</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="py-3.5">Sabtu, 28 Nov 2026</td><td class="py-3.5">07.30–09.30</td><td class="py-3.5 font-medium">Ahmad Rizky Pratama</td><td class="py-3.5"><span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-bold">Terjadwal</span></td></tr>
                        <tr><td class="py-3.5">Sabtu, 28 Nov 2026</td><td class="py-3.5">07.30–09.30</td><td class="py-3.5 font-medium">Nayla Putri Maharani</td><td class="py-3.5"><span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-bold">Terjadwal</span></td></tr>
                        <tr><td class="py-3.5">Kamis, 26 Nov 2026</td><td class="py-3.5">16.00–18.00</td><td class="py-3.5 font-medium">Fajar Nugraha</td><td class="py-3.5"><span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-bold">Terjadwal</span></td></tr>
                        <tr><td class="py-3.5">Sabtu, 21 Nov 2026</td><td class="py-3.5">07.30–09.30</td><td class="py-3.5 font-medium">Ahmad Rizky Pratama</td><td class="py-3.5"><span class="bg-emerald-600 text-white px-3 py-1 rounded-full text-[10px] font-bold">Selesai</span></td></tr>
                    </tbody>
                </table>
            </div>
        </template>
        <template x-if="!agendas[selectedDate]">
            <div>
                <h3 class="font-display text-xl font-bold mb-6">SESI PADA TANGGAL TERPILIH</h3>
                <div class="text-center py-8"><p class="font-bold text-sm mb-1">Belum ada sesi latihan</p><p class="text-xs text-gray-500">Jadwal reguler tersedia setiap Kamis dan Sabtu.</p><p class="text-[11px] text-gray-400 mt-1">Pilih tanggal latihan di kalender untuk melanjutkan.</p></div>
            </div>
        </template>
    </div>
</div>
@endsection
