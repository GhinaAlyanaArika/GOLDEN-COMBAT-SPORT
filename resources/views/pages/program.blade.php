@extends('layouts.app')

@section('content')
<section class="bg-gcs-dark text-white py-20 min-h-screen">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center gap-2 text-gcs-yellow text-xs font-bold tracking-widest uppercase mb-3">
            <span class="w-6 h-[2px] bg-gcs-yellow"></span> PROGRAM BELA DIRI
        </div>
        <h1 class="font-display text-5xl sm:text-6xl font-bold">Temukan Pilihan Latihanmu.</h1>
        <p class="text-xs text-gray-400 mt-2 mb-12">Mulai dengan Silat di Golden Combat Sports. Pilihan program bela diri lainnya akan hadir berikutnya.</p>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Program Aktif: Silat -->
            <div class="lg:col-span-7 relative rounded-2xl overflow-hidden border-2 border-gcs-yellow bg-zinc-900 p-8 flex flex-col justify-between min-h-[420px]">
                <img src="https://images.unsplash.com/photo-1555597673-b21d5c935865?auto=format&fit=crop&w=900&q=80" alt="Silat" class="absolute inset-0 w-full h-full object-cover opacity-55">
                <div class="relative z-10 flex justify-between items-center">
                    <span class="bg-gcs-yellow text-black text-xs font-bold px-3.5 py-1 rounded-full">● Aktif</span>
                </div>
                <div class="relative z-10 max-w-lg">
                    <h2 class="font-display text-5xl font-bold mb-2">Silat</h2>
                    <p class="text-xs text-gray-200 leading-relaxed mb-6">
                        Pencak Silat adalah seni bela diri tradisional Indonesia. Anak belajar kuda-kuda, gerakan dasar, dan etika berlatih secara bertahap.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('register.form') }}" class="bg-gcs-yellow text-black font-bold text-xs px-5 py-2.5 rounded-full hover:brightness-95 transition">
                            Daftar Program Silat ↗
                        </a>
                        <a href="{{ route('register.form', ['type' => 'trial']) }}" class="border border-white text-white font-semibold text-xs px-5 py-2.5 rounded-full hover:bg-white hover:text-black transition">
                            Coba Free Trial
                        </a>
                    </div>
                </div>
            </div>

            <!-- Program Segera Hadir -->
            <div class="lg:col-span-5 flex flex-col justify-between gap-4">
                @foreach([
                    ['name' => 'Muay Thai', 'desc' => 'Seni bela diri asal Thailand yang memakai pukulan, tendangan, siku, dan lutut. Melatih kelincahan dan kekuatan.'],
                    ['name' => 'Karate', 'desc' => 'Seni bela diri asal Jepang yang menekankan pukulan, tangkisan, tendangan, dan gerakan jurus (kata) dengan disiplin tinggi.'],
                    ['name' => 'Taekwondo', 'desc' => 'Seni bela diri asal Korea yang terkenal dengan beragam teknik tendangan. Melatih kelenturan dan keseimbangan.'],
                ] as $prog)
                <div class="bg-zinc-900/90 border border-white/15 rounded-2xl p-6">
                    <span class="inline-block border border-gcs-yellow/60 text-gcs-yellow text-[10px] font-medium px-3 py-0.5 rounded-full mb-3">Segera Hadir</span>
                    <h3 class="font-display text-2xl font-bold mb-1">{{ $prog['name'] }}</h3>
                    <p class="text-xs text-gray-400 leading-relaxed mb-3">{{ $prog['desc'] }}</p>
                    <p class="text-[11px] text-gray-500">Program ini belum tersedia</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection