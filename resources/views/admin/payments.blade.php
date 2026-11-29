@extends('layouts.admin')
@section('page_title', 'PEMBAYARAN')

@section('content')
<div class="flex justify-end gap-3 mb-6">
    <a href="{{ route('admin.payments.create') }}" class="bg-[#F5EB18] text-black px-5 py-2.5 rounded-full text-xs font-bold">+ Catat Pembayaran Tunai</a>
    <button type="button" onclick="window.print()" class="bg-white border border-black px-5 py-2.5 rounded-full text-xs font-bold">Export Excel ↗</button>
</div>

<!-- 4 Kartu Ringkasan -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <p class="text-[10px] uppercase text-gray-300">TOTAL PEMBAYARAN</p>
        <div class="font-display text-3xl font-bold text-[#F5EB18] my-2">Rp22.650.000</div>
        <p class="text-[10px] text-gray-400">96 Transaksi tercatat</p>
    </div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <p class="text-[10px] uppercase text-gray-300">PEMBAYARAN TUNAI</p>
        <div class="font-display text-3xl font-bold text-[#F5EB18] my-2">Rp900.000</div>
        <p class="text-[10px] text-gray-400">Metode bayar di tempat</p>
    </div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <p class="text-[10px] uppercase text-gray-300">MENUNGGU KONFIRMASI</p>
        <div class="font-display text-3xl font-bold text-amber-400 my-2">Rp450.000</div>
        <p class="text-[10px] text-gray-400">Perlu tindakan verifikasi</p>
    </div>
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <p class="text-[10px] uppercase text-gray-300">PEMBAYARAN AKTIF</p>
        <div class="font-display text-3xl font-bold text-emerald-400 my-2">Rp21.300.000</div>
        <p class="text-[10px] text-gray-400">Lunas & terverifikasi</p>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-2xl p-6">
    <h2 class="font-display text-2xl font-bold">DAFTAR PEMBAYARAN</h2>
    <p class="text-xs text-gray-500 mb-5">Rekapitulasi transaksi pembayaran & konfirmasi bukti transfer</p>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200">
                <tr>
                    <th class="pb-3">No. Pendaftaran</th>
                    <th class="pb-3">Nama Anak</th>
                    <th class="pb-3">Paket</th>
                    <th class="pb-3">Jumlah</th>
                    <th class="pb-3">Status</th>
                    <th class="pb-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $student)
                    <tr>
                        <td class="py-4 font-mono">{{ $student->registration_number }}</td>
                        <td class="py-4 font-bold">{{ $student->full_name }}</td>
                        <td class="py-4">{{ $student->package }}</td>
                        <td class="py-4 font-bold">Rp{{ number_format($student->total_fee ?? 300000, 0, ',', '.') }}</td>
                        <td class="py-4">
                            <span class="{{ $student->payment_status === 'Terkonfirmasi' ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-black' }} px-3 py-1 rounded-full text-[10px] font-bold">
                                {{ $student->payment_status ?? 'Menunggu Konfirmasi' }}
                            </span>
                        </td>
                        <td class="py-4 text-right space-x-2">
                            @if($student->payment_status !== 'Terkonfirmasi')
                                <form action="{{ route('admin.students.verify', $student->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-[#F5EB18] text-black px-3.5 py-1.5 rounded-full text-[10px] font-bold">Terima / Konfirmasi ✓</button>
                                </form>
                            @endif
                            <a href="{{ route('admin.payments.show', $student->id) }}" class="border border-gray-300 px-3 py-1.5 rounded-full text-[10px] font-bold">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
