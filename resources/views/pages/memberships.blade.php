@extends('layouts.app')

@section('title', 'Memberships — Golden Combat Sports')

@section('content')
<section class="bg-gcs-dark text-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center gap-2 text-gcs-yellow text-xs font-bold uppercase tracking-widest mb-4">
            <span class="w-5 h-[2px] bg-gcs-yellow"></span> MEMBERSHIPS • SILAT
        </div>
        <h1 class="font-display text-5xl font-bold leading-snug mb-2">Pilih Paket Latihan<br>yang Sesuai.</h1>
        <p class="text-xs text-gray-400 mb-12">Tentukan ritme latihan Silat Anda melalui pilihan paket bulanan[cite: 6].</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border border-white/15 bg-zinc-900/70 rounded-2xl p-8">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-display text-2xl font-bold">Paket 1</h3>
                        <span class="text-xs text-gray-400">Silat</span>
                    </div>
                    <span class="text-xs text-gray-300">1 kali latihan per minggu</span>
                </div>
                <div class="font-display text-5xl font-bold mb-8">
                    Rp150.000<span class="text-sm font-sans font-normal text-gray-400">/bulan</span>
                </div>
                <a href="{{ route('register.form', ['paket' => 'Paket 1']) }}" class="inline-flex items-center gap-2 bg-gcs-yellow text-black font-semibold text-xs px-5 py-2.5 rounded-full hover:brightness-95 transition">
                    Pilih Paket 1 <span>↗</span>
                </a>
            </div>

            <div class="border border-white/15 bg-zinc-900/70 rounded-2xl p-8">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-display text-2xl font-bold">Paket 2</h3>
                        <span class="text-xs text-gray-400">Silat</span>
                    </div>
                    <span class="text-xs text-gray-300">2 kali latihan per minggu</span>
                </div>
                <div class="font-display text-5xl font-bold mb-8">
                    Rp250.000<span class="text-sm font-sans font-normal text-gray-400">/bulan</span>
                </div>
                <a href="{{ route('register.form', ['paket' => 'Paket 2']) }}" class="inline-flex items-center gap-2 bg-gcs-yellow text-black font-semibold text-xs px-5 py-2.5 rounded-full hover:brightness-95 transition">
                    Pilih Paket 2 <span>↗</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-20 max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-2">FAQ</p>
            <h2 class="font-display text-4xl font-bold leading-snug">Ragu Memilih Paket?<br>Mulai dari Sini.</h2>
        </div>
        <div class="lg:col-span-2 space-y-6">
            <div class="border-b border-gray-200 pb-5">
                <h3 class="font-display text-xl font-bold mb-2">Bagaimana cara memilih paket?</h3>
                <p class="text-xs text-gray-600 leading-relaxed">Pilih sesuai frekuensi latihan yang diinginkan[cite: 6]. Paket 1 untuk 1 kali latihan per minggu, cocok untuk pemula yang ingin mencoba dengan ritme santai[cite: 6]. Paket 2 untuk 2 kali latihan per minggu, untuk anak yang ingin berkembang lebih cepat[cite: 6]. Belum yakin? Coba Free Trial lebih dulu[cite: 6].</p>
            </div>
            <div class="border-b border-gray-200 pb-5">
                <h3 class="font-display text-xl font-bold mb-2">Bagaimana cara mendaftar?</h3>
                <p class="text-xs text-gray-600 leading-relaxed">Klik tombol "Pilih Paket" pada paket yang Anda inginkan, lalu isi formulir pendaftaran[cite: 6]. Setelah itu, admin kami akan menghubungi Anda untuk langkah selanjutnya[cite: 6].</p>
            </div>
            <div>
                <h3 class="font-display text-xl font-bold mb-2">Bagaimana konfirmasi jadwal latihan?</h3>
                <p class="text-xs text-gray-600 leading-relaxed">Setelah mendaftar, admin akan menghubungi Anda untuk memastikan jadwal[cite: 6]. Anda baru perlu hadir setelah jadwal terkonfirmasi[cite: 6].</p>
            </div>
        </div>
    </div>
</section>
@endsection