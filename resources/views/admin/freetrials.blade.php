@extends('layouts.admin')
@section('page_title', 'FREE TRIAL')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="text-[10px] uppercase text-gray-300">MENUNGGU KONFIRMASI</p><div class="font-display text-4xl font-bold text-[#F5EB18] my-2">8</div><p class="text-[10px] text-gray-400">Perlu konfirmasi WhatsApp</p></div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="text-[10px] uppercase text-gray-300">TERKONFIRMASI</p><div class="font-display text-4xl font-bold text-[#F5EB18] my-2">12</div><p class="text-[10px] text-gray-400">Jadwal telah disetujui</p></div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="text-[10px] uppercase text-gray-300">SEDANG BERJALAN</p><div class="font-display text-4xl font-bold text-[#F5EB18] my-2">5</div><p class="text-[10px] text-gray-400">Sedang mengikuti uji coba</p></div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="text-[10px] uppercase text-gray-300">SELESAI</p><div class="font-display text-4xl font-bold text-emerald-400 my-2">21</div><p class="text-[10px] text-gray-400">Telah menuntaskan uji coba</p></div>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-6">
    <h2 class="font-display text-2xl font-bold">DAFTAR PESERTA FREE TRIAL</h2>
    <p class="text-xs text-gray-500 mb-5">Kuota sesi uji coba maksimal 3 kali pertemuan per anak</p>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200">
                <tr>
                    <th class="pb-3">Kode</th>
                    <th class="pb-3">Nama Anak</th>
                    <th class="pb-3">Orang Tua</th>
                    <th class="pb-3">WhatsApp</th>
                    <th class="pb-3">Jadwal</th>
                    <th class="pb-3">Pertemuan</th>
                    <th class="pb-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($trials as $trial)
                    <tr>
                        <td class="py-4 font-mono">{{ $trial->registration_number }}</td>
                        <td class="py-4 font-bold">{{ $trial->full_name }}</td>
                        <td class="py-4">{{ $trial->parent_name }}</td>
                        <td class="py-4">{{ $trial->parent_whatsapp }}</td>
                        <td class="py-4">{{ $trial->schedule }}</td>
                        <td class="py-4"><span class="bg-[#0B0B0B] text-[#F5EB18] px-2.5 py-0.5 rounded font-bold text-[10px]">1 / 3 Sesi</span></td>
                        <td class="py-4 text-right space-x-2">
                            <a href="{{ route('admin.freetrials.show', $trial->id) }}" class="bg-[#F5EB18] text-black px-3.5 py-1.5 rounded-full text-[10px] font-bold">Detail & Tambah Pertemuan</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-6 text-center text-gray-400">Belum ada pendaftar Free Trial.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
