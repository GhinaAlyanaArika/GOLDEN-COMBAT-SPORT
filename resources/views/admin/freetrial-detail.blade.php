@extends('layouts.admin')
@section('page_title', 'DETAIL FREE TRIAL')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="font-display text-3xl font-bold">{{ $student->full_name }}</h2>
        <p class="text-xs text-gray-500">Kode Referensi: {{ $student->registration_number }} • Alokasi Program: 3 Sesi Penuh</p>
    </div>
    <a href="{{ route('admin.freetrials') }}" class="bg-white border border-black px-5 py-2 rounded-full text-xs font-bold">← Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white border border-gray-200 rounded-2xl p-6 text-xs">
        <h3 class="font-display text-xl font-bold mb-4">RIWAYAT PERTEMUAN (3 SESI UJI COBA)</h3>
        <table class="w-full text-left">
            <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200">
                <tr><th class="pb-3">Pertemuan</th><th class="pb-3">Jadwal</th><th class="pb-3">Status</th><th class="pb-3">Catatan</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr><td class="py-3.5 font-bold">Pertemuan 1</td><td class="py-3.5">{{ $student->schedule }}</td><td class="py-3.5"><span class="bg-emerald-600 text-white px-3 py-0.5 rounded-full text-[10px] font-bold">SELESAI</span></td><td class="py-3.5 text-gray-600">Anak antusias dan mengikuti latihan dengan baik</td></tr>
                <tr><td class="py-3.5 font-bold">Pertemuan 2</td><td class="py-3.5">{{ $student->schedule }}</td><td class="py-3.5"><span class="bg-amber-500 text-black px-3 py-0.5 rounded-full text-[10px] font-bold">TERJADWAL</span></td><td class="py-3.5 text-gray-400">—</td></tr>
                <tr><td class="py-3.5 font-bold">Pertemuan 3</td><td class="py-3.5">{{ $student->schedule }}</td><td class="py-3.5"><span class="bg-gray-200 text-gray-700 px-3 py-0.5 rounded-full text-[10px] font-bold">BELUM DIJADWALKAN</span></td><td class="py-3.5 text-gray-400">—</td></tr>
            </tbody>
        </table>
    </div>

    <div class="lg:col-span-4 bg-[#0B0B0B] text-white rounded-2xl p-6 text-xs space-y-4">
        <h3 class="font-display text-xl font-bold text-[#F5EB18]">TINDAKAN ADMIN</h3>
        <p class="text-gray-400">Kelola progres kehadiran sesi trial calon siswa.</p>
        <form action="{{ route('admin.freetrials.update', $student->id) }}" method="POST" class="space-y-3">
            @csrf
            <button type="submit" name="action" value="add" class="w-full bg-[#F5EB18] text-black font-bold py-3 rounded-full">Tambah Pertemuan +1</button>
            <button type="submit" name="action" value="finish" class="w-full border border-white/30 text-white font-bold py-3 rounded-full hover:border-[#F5EB18]">Tandai Selesai & Lanjut Reguler</button>
        </form>
    </div>
</div>
@endsection
