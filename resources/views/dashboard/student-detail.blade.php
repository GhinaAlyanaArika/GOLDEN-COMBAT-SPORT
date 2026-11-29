@extends('layouts.dashboard')
@section('page_title', 'DETAIL ANAK')

@section('content')
<!-- Breadcrumb & Header -->
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <div>
        <p class="text-[11px] text-gray-500 mb-1">Dashboard / Data Anak / <span class="text-black font-semibold">{{ $student->registration_number }}</span></p>
        <div class="flex items-center gap-3">
            <h2 class="font-display text-3xl font-bold uppercase">{{ $student->full_name }}</h2>
            <span class="bg-emerald-700 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase">● {{ $student->status }}</span>
        </div>
        <p class="text-[11px] text-gray-500 mt-1">ID Pendaftaran: <span class="font-mono bg-white border px-2 py-0.5 rounded">{{ $student->registration_number }}</span> • Dibuat: {{ $student->created_at->format('d M Y') }}</p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('dashboard.students') }}" class="bg-white border border-gray-300 px-4 py-2 rounded-full text-xs font-semibold hover:bg-gray-50">Kembali</a>
        <a href="https://wa.me/6281807851183?text={{ urlencode('Halo Admin GCS, konfirmasi data ' . $student->full_name) }}" target="_blank" class="bg-white border border-gray-300 px-4 py-2 rounded-full text-xs font-semibold hover:bg-gray-50">Konfirmasi via WhatsApp</a>
        <a href="{{ route('dashboard.payments') }}" class="bg-[#F5EB18] px-4 py-2 rounded-full text-xs font-bold hover:brightness-95">Catat Pembayaran</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri (Data Anak, Ortu, Jadwal & Paket, Riwayat Pembayaran) -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Data Anak -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3 mb-4">
                <h3 class="font-display text-lg font-bold">DATA ANAK</h3>
                <span class="text-[10px] text-gray-400 uppercase font-bold">IDENTITAS ATLET</span>
            </div>
            <div class="grid grid-cols-2 gap-4 text-xs">
                <div>
                    <p class="text-gray-400">Nama Lengkap</p>
                    <p class="font-bold mt-0.5">{{ $student->full_name }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Jenis Kelamin</p>
                    <p class="font-bold mt-0.5">{{ $student->gender }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Tempat & Tanggal Lahir</p>
                    <p class="font-bold mt-0.5">{{ $student->birth_place }}, {{ \Carbon\Carbon::parse($student->birth_date)->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Alamat Rumah</p>
                    <p class="font-bold mt-0.5">{{ $student->street_address }} No. {{ $student->house_number }}, {{ $student->city }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-gray-400 mb-1">Riwayat Kesehatan</p>
                    <span class="inline-block bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-[11px]">{{ $student->medical_history ?: 'Tidak ada riwayat cedera / alergi medis' }}</span>
                </div>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3 mb-4">
                <h3 class="font-display text-lg font-bold">DATA ORANG TUA</h3>
                <span class="text-[10px] text-gray-400 uppercase font-bold">WALI SAH</span>
            </div>
            <div class="grid grid-cols-2 gap-4 text-xs">
                <div>
                    <p class="text-gray-400">Nama Orang Tua</p>
                    <p class="font-bold mt-0.5">{{ $student->parent_name }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Nomor WhatsApp</p>
                    <p class="font-bold mt-0.5">{{ $student->whatsapp }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Instagram</p>
                    <p class="font-bold mt-0.5">{{ $student->instagram ?: '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Jadwal & Paket -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3 mb-4">
                <h3 class="font-display text-lg font-bold">JADWAL & PAKET</h3>
                <span class="bg-emerald-700 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">AKTIF</span>
            </div>
            <div class="grid grid-cols-2 gap-4 text-xs mb-5">
                <div>
                    <p class="text-gray-400">Program Dipilih</p>
                    <p class="font-bold mt-0.5">{{ $student->package }} — {{ $student->package === 'Paket 2' ? 'Rp250.000' : 'Rp150.000' }} / bulan</p>
                </div>
                <div>
                    <p class="text-gray-400">Sesi Latihan Mingguan</p>
                    <p class="font-bold mt-0.5">{{ $student->schedule_session ?? 'Kamis, 16.30–18.00 WIB' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Biaya Registrasi Awal</p>
                    <p class="font-bold mt-0.5">Rp150.000</p>
                </div>
            </div>

            <div class="bg-[#0B0B0B] text-white rounded-xl p-4 flex justify-between items-center">
                <div>
                    <p class="text-[10px] text-gray-400 uppercase">TOTAL PEMBAYARAN PERTAMA</p>
                    <p class="font-display text-2xl font-bold text-[#F5EB18]">{{ $student->package === 'Paket 2' ? 'Rp400.000' : 'Rp300.000' }}</p>
                </div>
                <span class="bg-emerald-700 text-white text-[10px] font-bold px-3 py-1 rounded-full">LUNAS</span>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Riwayat Aktivitas -->
    <div>
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3 mb-4">
                <h3 class="font-display text-lg font-bold">RIWAYAT AKTIVITAS</h3>
                <span class="text-[10px] text-gray-400 uppercase font-bold">AUDIT LOG</span>
            </div>
            <ul class="space-y-4 text-xs">
                <li class="flex gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 mt-1 shrink-0"></span>
                    <div>
                        <p class="text-[10px] text-gray-400">{{ $student->updated_at->format('d M Y, H:i') }}</p>
                        <p class="font-semibold">Status pendaftaran: {{ $student->status }}</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F5EB18] mt-1 shrink-0"></span>
                    <div>
                        <p class="text-[10px] text-gray-400">{{ $student->created_at->format('d M Y, H:i') }}</p>
                        <p class="font-semibold">Pendaftaran dibuat oleh {{ $student->parent_name }}</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection