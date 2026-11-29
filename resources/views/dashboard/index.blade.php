@extends('layouts.dashboard')
@section('page_title', 'DASHBOARD ORANG TUA')

@section('content')
<!-- 4 Kartu Status Hitam -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-xs text-gray-300">
            <span>Anak Aktif</span>
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
        </div>
        <div class="font-display text-5xl font-bold text-[#F5EB18] my-3">{{ $stats['aktif'] }}</div>
        <span class="inline-block bg-emerald-700 text-white text-[10px] font-semibold px-3 py-1 rounded-full">Sudah Aktif</span>
    </div>

    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-xs text-gray-300">
            <span>Menunggu Review</span>
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
        </div>
        <div class="font-display text-5xl font-bold text-[#F5EB18] my-3">{{ $stats['review'] }}</div>
        <span class="inline-block bg-amber-500 text-black text-[10px] font-semibold px-3 py-1 rounded-full">Diperiksa Admin</span>
    </div>

    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-xs text-gray-300">
            <span>Menunggu Pembayaran</span>
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
        </div>
        <div class="font-display text-5xl font-bold text-[#F5EB18] my-3">{{ $stats['pembayaran'] }}</div>
        <span class="inline-block bg-amber-500 text-black text-[10px] font-semibold px-3 py-1 rounded-full">Belum dibayar</span>
    </div>

    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-xs text-gray-300">
            <span>Perlu Verifikasi</span>
            <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
        </div>
        <div class="font-display text-5xl font-bold text-[#F5EB18] my-3">{{ $stats['verifikasi'] }}</div>
        <span class="inline-block bg-red-600 text-white text-[10px] font-semibold px-3 py-1 rounded-full">Pembayaran Tunai</span>
    </div>
</div>

<!-- Tabel Data Anak -->
<div class="bg-white border border-gray-200 rounded-2xl p-6">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="font-display text-xl font-bold">DATA ANAK</h2>
            <p class="text-xs text-gray-500">Daftar anak yang sudah melakukan pendaftaran dan status verifikasi</p>
        </div>
        <form method="GET" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pendaftar..."
                class="border border-[#F5EB18] rounded-xl px-4 py-2 text-xs focus:outline-none">
            <button type="submit" class="border border-gray-300 px-4 py-2 rounded-xl text-xs font-semibold hover:bg-gray-50">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200">
                <tr>
                    <th class="pb-3">Nomor Pendaftaran</th>
                    <th class="pb-3">Nama Anak</th>
                    <th class="pb-3">Orang Tua / Wali</th>
                    <th class="pb-3">WhatsApp</th>
                    <th class="pb-3">Paket</th>
                    <th class="pb-3">Jadwal</th>
                    <th class="pb-3">Status</th>
                    <th class="pb-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50/70">
                    <td class="py-4 font-mono text-gray-600">{{ $student->registration_number }}</td>
                    <td class="py-4 font-bold">{{ $student->full_name }}</td>
                    <td class="py-4 text-gray-600">{{ $student->parent_name }}</td>
                    <td class="py-4 text-gray-600">{{ $student->whatsapp }}</td>
                    <td class="py-4 font-semibold">{{ $student->package }}</td>
                    <td class="py-4 text-gray-600">{{ $student->schedule_session ?? 'Sabtu, 07.30–09.30' }}</td>
                    <td class="py-4">
                        @if($student->status === 'Aktif')
                            <span class="bg-emerald-700 text-white px-3 py-1 rounded-full text-[10px] font-semibold">Aktif</span>
                        @else
                            <span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-semibold">{{ $student->status }}</span>
                        @endif
                    </td>
                    <td class="py-4 text-right space-x-1.5">
                        <a href="{{ route('dashboard.students.show', $student->id) }}" class="border border-gray-300 hover:bg-gray-100 px-3 py-1.5 rounded-full text-[11px] font-semibold inline-block">Detail</a>
                        @if($student->status !== 'Aktif')
                        <a href="https://wa.me/6281807851183?text={{ urlencode('Halo Admin GCS, konfirmasi ' . $student->registration_number) }}" target="_blank"
                           class="border border-gray-300 hover:bg-gray-100 px-3 py-1.5 rounded-full text-[11px] font-semibold inline-block">
                            Hubungi Admin
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="py-8 text-center text-gray-400">Belum ada data anak.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection