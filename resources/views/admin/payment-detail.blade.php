@extends('layouts.admin')
@section('page_title', 'DETAIL PEMBAYARAN')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="font-display text-3xl font-bold">{{ $student->registration_number }}</h2>
        <p class="text-xs text-gray-500">Detail transaksi pembayaran registrasi dan iuran siswa</p>
    </div>
    <a href="{{ route('admin.payments') }}" class="bg-white border border-black px-5 py-2 rounded-full text-xs font-bold">← Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 bg-white border border-gray-200 rounded-2xl p-6 space-y-4 text-xs">
        <h3 class="font-display text-xl font-bold border-b border-gray-100 pb-3">INFORMASI PEMBAYARAN</h3>
        <div class="flex justify-between"><span class="text-gray-400">Nama Atlet</span><span class="font-bold">{{ $student->full_name }}</span></div>
        <div class="flex justify-between"><span class="text-gray-400">Orang Tua / Wali</span><span class="font-bold">{{ $student->parent_name }}</span></div>
        <div class="flex justify-between"><span class="text-gray-400">Paket Dipilih</span><span class="font-bold">{{ $student->package }}</span></div>
        <div class="flex justify-between"><span class="text-gray-400">Status Validasi</span><span class="bg-emerald-600 text-white px-3 py-0.5 rounded-full text-[10px] font-bold">{{ $student->payment_status ?? 'Terkonfirmasi' }}</span></div>
        <div class="bg-[#FCFBE7] p-4 rounded-xl flex justify-between items-center mt-4">
            <span class="font-bold">TOTAL DIBAYAR</span>
            <span class="font-display text-2xl font-bold">Rp{{ number_format($student->total_fee ?? 300000, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="lg:col-span-5 bg-[#0B0B0B] text-white rounded-2xl p-6 text-xs space-y-4">
        <h3 class="font-display text-xl font-bold text-[#F5EB18]">KUITANSI RESMI</h3>
        <div class="bg-white/10 rounded-xl p-4 space-y-2">
            <p class="text-gray-400">Diterima Dari</p>
            <p class="font-bold text-sm">{{ $student->parent_name }}</p>
            <p class="text-gray-400 pt-2">Untuk Siswa</p>
            <p class="font-bold text-sm">{{ $student->full_name }}</p>
        </div>
        <button type="button" onclick="window.print()" class="w-full bg-[#F5EB18] text-black font-bold py-2.5 rounded-full">Cetak Kuitansi ↗</button>
    </div>
</div>
@endsection
