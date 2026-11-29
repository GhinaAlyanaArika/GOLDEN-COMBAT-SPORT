@extends('layouts.admin')
@section('page_title', 'DETAIL PENDAFTARAN')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div>
        <p class="text-[11px] text-gray-400">Dashboard / Data Pendaftar / {{ $student->registration_number }}</p>
        <div class="flex items-center gap-3 mt-1">
            <h2 class="font-display text-3xl font-bold uppercase">{{ $student->full_name }}</h2>
            <span class="{{ $student->status === 'Aktif' ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-black' }} text-[10px] font-bold px-3 py-1 rounded-full">• {{ $student->status }}</span>
        </div>
    </div>
    <div class="flex gap-2 text-xs">
        <a href="{{ route('admin.registrations') }}" class="bg-white border border-gray-300 px-4 py-2 rounded-full font-bold">← Kembali</a>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $student->parent_whatsapp) }}" target="_blank" class="bg-white border border-black px-4 py-2 rounded-full font-bold">Konfirmasi via WhatsApp</a>
        <a href="{{ route('admin.payments.create') }}" class="bg-[#F5EB18] text-black px-5 py-2 rounded-full font-bold">Catat Pembayaran ↗</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-6 text-xs">
            <h3 class="font-display text-xl font-bold mb-4">DATA ANAK</h3>
            <div class="grid grid-cols-2 gap-4">
                <div><p class="text-gray-400">Nama Lengkap</p><p class="font-bold text-sm mt-0.5">{{ $student->full_name }}</p></div>
                <div><p class="text-gray-400">Jenis Kelamin</p><p class="font-bold text-sm mt-0.5">{{ $student->gender ?? 'Laki-laki' }}</p></div>
                <div><p class="text-gray-400">Umur</p><p class="font-bold text-sm mt-0.5">{{ $student->age }} Tahun</p></div>
                <div><p class="text-gray-400">Alamat Rumah</p><p class="font-bold text-sm mt-0.5">{{ $student->address ?? 'Jakarta' }}</p></div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-6 text-xs">
            <h3 class="font-display text-xl font-bold mb-4">DATA ORANG TUA</h3>
            <div class="grid grid-cols-2 gap-4">
                <div><p class="text-gray-400">Nama Orang Tua</p><p class="font-bold text-sm mt-0.5">{{ $student->parent_name }}</p></div>
                <div><p class="text-gray-400">Nomor WhatsApp</p><p class="font-bold text-sm mt-0.5 text-emerald-700">{{ $student->parent_whatsapp }}</p></div>
                <div><p class="text-gray-400">Email</p><p class="font-bold text-sm mt-0.5">{{ $student->parent_email }}</p></div>
                <div><p class="text-gray-400">Paket & Jadwal</p><p class="font-bold text-sm mt-0.5">{{ $student->package }} ({{ $student->schedule }})</p></div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-6">
        <div class="bg-[#0B0B0B] text-white rounded-2xl p-6 text-xs">
            <h3 class="font-display text-xl font-bold text-[#F5EB18] mb-2">VERIFIKASI PENDAFTARAN</h3>
            <p class="text-gray-400 mb-5">Klik tombol di bawah untuk mengaktifkan status kepesertaan siswa.</p>
            <form action="{{ route('admin.students.verify', $student->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-[#F5EB18] text-black font-bold py-3 rounded-full hover:brightness-95 transition">
                    Setujui & Aktifkan Siswa ✓
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
