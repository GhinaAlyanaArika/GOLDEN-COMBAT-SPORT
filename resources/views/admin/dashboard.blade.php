@extends('layouts.admin')
@section('page_title', 'DASHBOARD ADMIN')

@section('content')
<!-- 4 Kartu Statistik Hitam + Teks Kuning -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-[11px] uppercase text-gray-300">
            <span>SISWA AKTIF</span><span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        </div>
        <div class="font-display text-4xl font-bold text-[#F5EB18] my-2">{{ $stats['aktif'] }}</div>
        <span class="inline-block bg-emerald-500/20 text-emerald-300 text-[10px] px-2.5 py-0.5 rounded-full">• Pendaftaran disetujui</span>
    </div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-[11px] uppercase text-gray-300">
            <span>MENUNGGU PEMBAYARAN</span><span class="w-2 h-2 rounded-full bg-[#F5EB18]"></span>
        </div>
        <div class="font-display text-4xl font-bold text-[#F5EB18] my-2">{{ $stats['menunggu'] }}</div>
        <span class="inline-block bg-amber-500/20 text-amber-300 text-[10px] px-2.5 py-0.5 rounded-full">• Perlu tindak lanjut</span>
    </div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-[11px] uppercase text-gray-300">
            <span>PEMBAYARAN TUNAI</span><span class="w-2 h-2 rounded-full bg-amber-400"></span>
        </div>
        <div class="font-display text-4xl font-bold text-[#F5EB18] my-2">{{ $stats['tunai'] }}</div>
        <span class="inline-block bg-amber-500/20 text-amber-300 text-[10px] px-2.5 py-0.5 rounded-full">• Menunggu konfirmasi</span>
    </div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-[11px] uppercase text-gray-300">
            <span>TOTAL PENDAFTAR</span><span class="w-2 h-2 rounded-full bg-white"></span>
        </div>
        <div class="font-display text-4xl font-bold text-[#F5EB18] my-2">{{ $stats['total'] }}</div>
        <span class="inline-block bg-white/10 text-gray-300 text-[10px] px-2.5 py-0.5 rounded-full">• Seluruh status</span>
    </div>
</div>

<!-- Tabel Data Pendaftar Terbaru -->
<div class="bg-white border border-gray-200 rounded-2xl p-6">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h2 class="font-display text-2xl font-bold">DATA PENDAFTAR TERBARU</h2>
            <p class="text-xs text-gray-500">Daftar pendaftaran siswa baru dan status verifikasi administrasi</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.registrations') }}" class="border border-gray-300 px-4 py-2 rounded-full text-xs font-bold hover:border-black">Filter & Cari</a>
            <button type="button" onclick="window.print()" class="bg-[#0B0B0B] text-[#F5EB18] px-4 py-2 rounded-full text-xs font-bold">Export Excel ↗</button>
        </div>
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
                    <th class="pb-3">Status</th>
                    <th class="pb-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                    <tr>
                        <td class="py-4 font-mono font-semibold">{{ $student->registration_number }}</td>
                        <td class="py-4 font-bold">{{ $student->full_name }}</td>
                        <td class="py-4 text-gray-600">{{ $student->parent_name }}</td>
                        <td class="py-4 text-gray-600">{{ $student->parent_whatsapp }}</td>
                        <td class="py-4"><span class="bg-gray-100 px-2.5 py-1 rounded text-[11px] font-semibold">{{ $student->package }}</span></td>
                        <td class="py-4">
                            @if($student->status === 'Aktif')
                                <span class="bg-emerald-600 text-white px-3 py-1 rounded-full text-[10px] font-bold">Aktif</span>
                            @else
                                <span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-bold">{{ $student->status }}</span>
                            @endif
                        </td>
                        <td class="py-4 text-right space-x-2">
                            <a href="{{ route('admin.registrations.show', $student->id) }}" class="border border-gray-300 px-3 py-1.5 rounded-full text-[11px] font-bold hover:border-black">Detail</a>
                            @if($student->status !== 'Aktif')
                                <form action="{{ route('admin.students.verify', $student->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-[#F5EB18] text-black px-3.5 py-1.5 rounded-full text-[11px] font-bold hover:brightness-95">Konfirmasi ✓</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-6 text-center text-gray-400">Belum ada data pendaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $students->links() }}</div>
</div>
@endsection
