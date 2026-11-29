@extends('layouts.admin')
@section('page_title', 'RIWAYAT AKTIVITAS ADMIN')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="font-bold text-base">Audit Trail & Log Sistem</h2>
        <p class="text-xs text-gray-500">Pantau perubahan data, transaksi, dan jejak aktivitas admin secara real-time</p>
    </div>
    <a href="{{ route('admin.settings') }}" class="bg-white border border-black px-5 py-2 rounded-full text-xs font-bold">← Kembali ke Pengaturan</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="text-[10px] uppercase text-gray-300">TOTAL AKTIVITAS HARI INI</p><div class="font-display text-4xl font-bold text-[#F5EB18] my-2">24</div><p class="text-[10px] text-gray-400">Aktivitas Terarsip</p></div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="text-[10px] uppercase text-gray-300">EKSEKUSI BERHASIL</p><div class="font-display text-4xl font-bold text-emerald-400 my-2">22</div><p class="text-[10px] text-gray-400">Tercatat Tanpa Kendala</p></div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="text-[10px] uppercase text-gray-300">PERLU DITINJAU</p><div class="font-display text-4xl font-bold text-amber-400 my-2">2</div><p class="text-[10px] text-gray-400">Menunggu Konfirmasi Kasir</p></div>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-6">
    <table class="w-full text-left text-xs">
        <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200">
            <tr><th class="pb-3">Waktu</th><th class="pb-3">Admin / Operator</th><th class="pb-3">Jenis Aktivitas</th><th class="pb-3">Rincian Transaksi / Perubahan</th><th class="pb-3">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <tr><td class="py-3.5 text-gray-500">26 Okt 2026, 14.20 WIB</td><td class="py-3.5 font-bold">Admin Mitra GCS</td><td class="py-3.5"><span class="bg-gray-100 px-2.5 py-1 rounded">Konfirmasi Pembayaran</span></td><td class="py-3.5">Pembayaran tunai Rp300.000 dikonfirmasi</td><td class="py-3.5"><span class="bg-emerald-600 text-white px-3 py-0.5 rounded-full text-[10px] font-bold">BERHASIL</span></td></tr>
            <tr><td class="py-3.5 text-gray-500">26 Okt 2026, 13.05 WIB</td><td class="py-3.5 font-bold">Admin Mitra GCS</td><td class="py-3.5"><span class="bg-gray-100 px-2.5 py-1 rounded">Ubah Rekening</span></td><td class="py-3.5">Memperbarui nomor rekening BCA mitra</td><td class="py-3.5"><span class="bg-emerald-600 text-white px-3 py-0.5 rounded-full text-[10px] font-bold">BERHASIL</span></td></tr>
            <tr><td class="py-3.5 text-gray-500">26 Okt 2026, 12.40 WIB</td><td class="py-3.5 font-bold">Sistem</td><td class="py-3.5"><span class="bg-gray-100 px-2.5 py-1 rounded">Pendaftaran Baru</span></td><td class="py-3.5">Pendaftaran dibuat oleh Budi Santoso</td><td class="py-3.5"><span class="bg-emerald-600 text-white px-3 py-0.5 rounded-full text-[10px] font-bold">BERHASIL</span></td></tr>
        </tbody>
    </table>
</div>
@endsection
