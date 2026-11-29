@extends('layouts.admin')
@section('page_title', 'PENGATURAN PEMBAYARAN')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div>
        <h2 class="font-bold text-base">Kelola Metode Pembayaran & Rekening Mitra</h2>
        <p class="text-xs text-gray-500">Perubahan nomor rekening BCA / Virtual Account di sini otomatis tampil di halaman pembayaran Orang Tua.</p>
    </div>
    <a href="{{ route('admin.logs') }}" class="bg-[#0B0B0B] text-[#F5EB18] px-5 py-2.5 rounded-full text-xs font-bold">Riwayat Aktivitas Admin ↗</a>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
    @csrf

    <!-- Kartu 1: Pengaturan Rekening Bank, VA & QRIS -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 text-xs">
        <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-6">
            <div>
                <h3 class="font-display text-xl font-bold">PEMBAYARAN ONLINE & TRANSFER BANK</h3>
                <p class="text-gray-500 mt-0.5">Rekening tujuan resmi Golden Combat Sports</p>
            </div>
            <label class="flex items-center gap-2 font-bold cursor-pointer">
                <input type="checkbox" name="qris_active" value="1" {{ $paymentSetting->qris_active ? 'checked' : '' }} class="w-4 h-4 accent-[#F5EB18]">
                <span>Aktifkan QRIS</span>
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block font-bold mb-1.5">Nama Bank *</label>
                <input type="text" name="bank_name" value="{{ old('bank_name', $paymentSetting->bank_name) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm font-semibold">
            </div>
            <div>
                <label class="block font-bold mb-1.5">Atas Nama Pemilik Rekening *</label>
                <input type="text" name="account_holder" value="{{ old('account_holder', $paymentSetting->account_holder) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm font-semibold">
            </div>
            <div>
                <label class="block font-bold mb-1.5">Nomor Rekening Transfer Bank *</label>
                <input type="text" name="account_number" value="{{ old('account_number', $paymentSetting->account_number) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm font-mono font-bold">
            </div>
            <div>
                <label class="block font-bold mb-1.5">Nomor Virtual Account (VA) / Merchant ID *</label>
                <input type="text" name="va_number" value="{{ old('va_number', $paymentSetting->va_number) }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm font-mono font-bold">
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="bg-[#F5EB18] text-black font-bold px-8 py-3 rounded-full hover:brightness-95 transition">
                SIMPAN PERUBAHAN REKENING ↗
            </button>
        </div>
    </div>

    <!-- Kartu 2: Pembayaran Tunai & Informasi Biaya -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs">
        <div class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4">
            <div class="flex items-center gap-2">
                <h3 class="font-display text-xl font-bold">PEMBAYARAN TUNAI</h3>
                <span class="bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">AKTIF</span>
            </div>
            <div>
                <label class="block font-bold mb-1">Instruksi Pembayaran Tunai untuk Orang Tua</label>
                <input type="text" value="Silakan datang langsung ke Golden Combat Sports dan serahkan pembayaran kepada admin saat jam operasional" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-xs bg-gray-50">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold mb-1">Lokasi Dojo</label>
                    <input type="text" value="Jalan Cikini Raya No. 12, Jakarta Pusat" class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs bg-gray-50">
                </div>
                <div>
                    <label class="block font-bold mb-1">WhatsApp Admin</label>
                    <input type="text" value="0812-3456-7890" class="w-full border border-gray-200 rounded-xl px-3 py-2 text-xs bg-gray-50">
                </div>
            </div>
        </div>

        <div class="bg-[#0B0B0B] text-white rounded-2xl p-6 space-y-4">
            <h3 class="font-display text-xl font-bold text-[#F5EB18]">INFORMASI BIAYA REGULER</h3>
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-white/10 p-3 rounded-xl"><p class="text-[10px] text-gray-400">Registrasi Awal</p><p class="font-display text-lg font-bold text-[#F5EB18] mt-1">Rp 150.000</p></div>
                <div class="bg-white/10 p-3 rounded-xl"><p class="text-[10px] text-gray-400">Paket 1 (1x/Mgg)</p><p class="font-display text-lg font-bold text-[#F5EB18] mt-1">Rp 150.000</p></div>
                <div class="bg-white/10 p-3 rounded-xl"><p class="text-[10px] text-gray-400">Paket 2 (2x/Mgg)</p><p class="font-display text-lg font-bold text-[#F5EB18] mt-1">Rp 250.000</p></div>
            </div>
            <p class="text-[11px] text-gray-400 leading-relaxed">Total tagihan awal siswa baru pada saat registrasi otomatis dihitung dari biaya registrasi awal + iuran bulan pertama (Paket 1: Rp 300.000 | Paket 2: Rp 400.000).</p>
        </div>
    </div>
</form>
@endsection
