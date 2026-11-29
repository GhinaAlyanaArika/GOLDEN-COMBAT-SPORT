@extends('layouts.app')

@section('title', 'Free Trial — Golden Combat Sports')

@section('content')
<section class="bg-gcs-dark text-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center gap-2 text-gcs-yellow text-xs font-bold uppercase tracking-widest mb-4">
            <span class="w-5 h-[2px] bg-gcs-yellow"></span> FREE TRIAL • SILAT
        </div>
        <h1 class="font-display text-5xl sm:text-6xl font-bold leading-snug">
            Kenali Silat<br>
            <span class="text-gcs-yellow">Sebelum Memulai.</span>
        </h1>
        <p class="text-xs text-gray-400 mt-4 max-w-lg">
            Kenali pelatih, lingkungan, dan metode latihan Silat untuk menilai kecocokan program[cite: 6].
        </p>
        <div class="mt-8">
            <a href="{{ route('register.form', ['type' => 'trial']) }}" class="inline-flex items-center gap-2 bg-gcs-yellow text-black font-semibold text-xs px-6 py-3 rounded-full hover:brightness-95 transition">
                Daftar Free Trial <span>↗</span>
            </a>
        </div>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
        @foreach([
            ['title' => 'Kenali Pelatih & Lingkungan', 'desc' => 'Bertemu langsung dengan pelatih dan melihat suasana tempat berlatih, sehingga Anda dan anak merasa yakin sejak hari pertama.'],
            ['title' => 'Kenali Metode Latihan', 'desc' => 'Rasakan cara kami mengajarkan gerakan dasar Silat dengan bertahap, disiplin, dan tetap menyenangkan bagi pemula.'],
            ['title' => 'Nilai Kecocokan Program', 'desc' => 'Orang tua dapat menilai apakah program ini sesuai dengan kebutuhan, minat, dan kenyamanan anak sebelum memilih paket.'],
        ] as $benefit)
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h3 class="font-display text-xl font-bold mb-2">{{ $benefit['title'] }}</h3>
            <p class="text-xs text-gray-600 leading-relaxed">{{ $benefit['desc'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="border-t border-gray-200 pt-14">
        <p class="text-[11px] font-bold uppercase tracking-widest text-gray-500 mb-2">LANGKAH PERTAMA ANDA</p>
        <h2 class="font-display text-4xl font-bold mb-10">Mulai dengan Tiga Langkah.</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <span class="bg-gcs-yellow text-black font-display font-bold text-xs px-2.5 py-1 rounded">01</span>
                <h3 class="font-display text-xl font-bold mt-4 mb-2">Isi formulir</h3>
                <p class="text-xs text-gray-600">Lengkapi data singkat pendaftar melalui formulir Free Trial[cite: 6].</p>
            </div>
            <div>
                <span class="bg-gcs-yellow text-black font-display font-bold text-xs px-2.5 py-1 rounded">02</span>
                <h3 class="font-display text-xl font-bold mt-4 mb-2">Tunggu konfirmasi admin</h3>
                <p class="text-xs text-gray-600">Admin akan menghubungi Anda untuk mengonfirmasi jadwal dan informasi latihan[cite: 6].</p>
            </div>
            <div>
                <span class="bg-gcs-yellow text-black font-display font-bold text-xs px-2.5 py-1 rounded">03</span>
                <h3 class="font-display text-xl font-bold mt-4 mb-2">Ikuti latihan sesuai jadwal</h3>
                <p class="text-xs text-gray-600">Datang pada jadwal yang sudah dikonfirmasi dan rasakan langsung pengalaman berlatih[cite: 6].</p>
            </div>
        </div>
    </div>
</section>
@endsection