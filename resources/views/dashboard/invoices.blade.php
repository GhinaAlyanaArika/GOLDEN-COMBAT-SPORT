@extends('layouts.dashboard')
@section('page_title', 'INVOICE & BUKTI')

@section('content')
<div x-data="{ openModal: false }">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div><h2 class="font-bold text-base">Arsip pembayaran keluarga</h2><p class="text-xs text-gray-500">Lihat invoice, unduh dokumen, dan simpan bukti pembayaran anak.</p></div>
        <button type="button" onclick="window.print()" class="bg-white border border-black px-5 py-2 rounded-full text-xs font-bold hover:bg-black hover:text-white transition">Export Excel ↗</button>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-4 mb-6 grid grid-cols-1 md:grid-cols-12 gap-3">
        <input type="text" placeholder="Cari no. invoice atau nama anak" class="md:col-span-5 border border-gray-200 rounded-xl px-4 py-2 text-xs">
        <select class="md:col-span-3 border border-gray-200 rounded-xl px-4 py-2 text-xs bg-white"><option>Semua status</option><option>Lunas</option><option>Belum dibayar</option></select>
        <input type="text" value="01 Nov — 30 Nov 2026" readonly class="md:col-span-2 border border-gray-200 rounded-xl px-4 py-2 text-xs bg-gray-50">
        <button type="button" class="md:col-span-2 bg-[#F5EB18] text-black font-bold text-xs py-2 rounded-full hover:brightness-95">Terapkan ↗</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="text-[10px] uppercase text-gray-300">TOTAL INVOICE</p><div class="font-display text-4xl font-bold text-[#F5EB18] my-2">Rp820.000</div><p class="text-[10px] text-gray-400">3 invoice diterbitkan</p></div>
        <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><div class="flex justify-between items-center"><p class="text-[10px] uppercase text-gray-300">LUNAS</p><span class="w-2 h-2 rounded-full bg-emerald-500"></span></div><div class="font-display text-4xl font-bold text-[#F5EB18] my-2">Rp420.000</div><p class="text-[10px] text-gray-400">2 invoice telah dibayar</p></div>
        <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><div class="flex justify-between items-center"><p class="text-[10px] uppercase text-gray-300">BELUM DIBAYAR</p><span class="w-2 h-2 rounded-full bg-amber-500"></span></div><div class="font-display text-4xl font-bold text-[#F5EB18] my-2">Rp400.000</div><p class="text-[10px] text-gray-400">1 invoice menunggu pembayaran</p></div>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-6">
        <h3 class="font-display text-xl font-bold">DAFTAR INVOICE</h3>
        <p class="text-xs text-gray-400 mb-5">Periode November 2026</p>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200"><tr><th class="pb-3">No. Invoice</th><th class="pb-3">Anak</th><th class="pb-3">Jenis</th><th class="pb-3">Jumlah</th><th class="pb-3">Tanggal</th><th class="pb-3">Status</th><th class="pb-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    <tr><td class="py-4 font-mono">INV-2026-000201</td><td class="py-4 font-bold">Ahmad Rizky Pratama</td><td class="py-4">Registrasi + iuran bulan pertama</td><td class="py-4 font-bold">Rp300.000</td><td class="py-4 text-gray-500">01 Nov 2026</td><td class="py-4"><span class="bg-emerald-600 text-white px-3 py-1 rounded-full text-[10px] font-bold">Lunas</span></td><td class="py-4 space-y-1"><button type="button" onclick="window.print()" class="block font-bold hover:underline">Unduh PDF</button><button type="button" @click="openModal = true" class="block text-gray-600 underline">Lihat Bukti</button></td></tr>
                    <tr><td class="py-4 font-mono">INV-2026-000200</td><td class="py-4 font-bold">Nayla Putri Maharani</td><td class="py-4">Registrasi + iuran bulan pertama</td><td class="py-4 font-bold">Rp400.000</td><td class="py-4 text-gray-500">01 Nov 2026</td><td class="py-4"><span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-bold">Belum dibayar</span></td><td class="py-4 space-y-1"><button type="button" onclick="window.print()" class="block font-bold hover:underline">Unduh PDF</button><span class="block text-gray-400">Belum ada bukti</span></td></tr>
                    <tr><td class="py-4 font-mono">INV-2026-000199</td><td class="py-4 font-bold">Fajar Nugraha</td><td class="py-4">Iuran November<br><span class="text-gray-500">Diskon prestasi 20%</span></td><td class="py-4 font-bold">Rp120.000</td><td class="py-4 text-gray-500">01 Nov 2026</td><td class="py-4"><span class="bg-emerald-600 text-white px-3 py-1 rounded-full text-[10px] font-bold">Lunas</span></td><td class="py-4 space-y-1"><button type="button" onclick="window.print()" class="block font-bold hover:underline">Unduh PDF</button><button type="button" @click="openModal = true" class="block text-gray-600 underline">Lihat Bukti</button></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="openModal" x-cloak class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 relative shadow-2xl">
            <div class="flex justify-between items-center mb-6"><h3 class="font-display text-2xl font-bold">DETAIL INVOICE</h3><button type="button" @click="openModal = false" class="text-gray-500 hover:text-black text-xl font-bold">✕</button></div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <div class="md:col-span-7 space-y-4 text-xs">
                    <div class="flex items-center justify-between"><div class="flex items-center gap-3"><div class="w-12 h-12 bg-[#0B0B0B] text-[#F5EB18] font-display font-bold text-xl rounded-xl flex items-center justify-center">GCS</div><div><p class="font-display font-bold text-base">GOLDEN COMBAT SPORTS</p><p class="text-[11px] text-gray-400">Invoice iuran latihan • November 2026</p></div></div><span class="bg-emerald-600 text-white text-[10px] font-bold px-3 py-1 rounded-full">LUNAS</span></div>
                    <div class="pt-3 border-t border-gray-100"><p class="font-mono font-bold">INV-2026-000199</p><p class="text-gray-400 text-[11px]">Diterbitkan 01 Nov 2026</p></div>
                    <div class="pt-3 border-t border-gray-100"><p class="text-[10px] text-gray-400 uppercase">DITAGIHKAN KEPADA</p><p class="font-bold text-sm mt-0.5">{{ auth()->user()?->name ?? 'Budi Santoso' }}</p><p class="text-gray-600">Anak: Fajar Nugraha</p><p class="text-gray-400">{{ auth()->user()?->email ?? 'budi.santoso@email.com' }}</p></div>
                    <div class="pt-3 border-t border-gray-100 space-y-2"><p class="text-[10px] text-gray-400 uppercase">RINCIAN IURAN</p><div class="flex justify-between"><span>Iuran bulan November 2026</span><span class="font-bold">Rp150.000</span></div><div class="flex justify-between items-center"><span class="bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">Diskon prestasi 20%</span><span>-Rp30.000</span></div></div>
                    <div class="pt-3 border-t border-gray-100"><p class="text-[10px] text-gray-400 uppercase">TOTAL PEMBAYARAN</p><p class="font-display text-3xl font-bold my-1">Rp120.000</p><p class="text-[11px] text-gray-400">Dibayar 02 Nov 2026 • Transfer bank</p></div>
                </div>
                <div class="md:col-span-5 bg-[#FCFBE7] rounded-2xl p-4 space-y-3 text-xs">
                    <div><p class="font-display font-bold text-base">BUKTI TRANSFER</p><p class="text-[10px] text-gray-500">Contoh pratinjau dokumen</p></div>
                    <div class="bg-white rounded-xl p-4 border border-gray-200 space-y-2"><p class="font-display font-bold text-sm">TRANSFER BERHASIL</p><p class="text-[10px] text-gray-400">02 Nov 2026 • 09.14 WIB</p><div class="pt-2"><p class="text-[10px] text-gray-400">Total transfer</p><p class="font-display text-2xl font-bold">Rp120.000</p></div><div><p class="text-[10px] text-gray-400">Penerima</p><p class="font-bold">Golden Combat Sports</p></div><p class="font-mono text-[10px] text-gray-400 pt-2">Referensi: INV-2026-000199</p></div>
                    <p class="text-[10px] text-gray-500">bukti-transfer-000199.jpg</p>
                    <button type="button" onclick="window.print()" class="w-full bg-white border border-black py-2 rounded-full font-bold hover:bg-black hover:text-white transition">Unduh bukti ↗</button>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-100 text-xs"><button type="button" @click="openModal = false" class="border border-black px-6 py-2.5 rounded-full font-bold">Tutup ↗</button><button type="button" onclick="window.print()" class="bg-[#F5EB18] text-black px-6 py-2.5 rounded-full font-bold">Unduh PDF ↗</button></div>
        </div>
    </div>
</div>
@endsection
