@extends('layouts.app')

@section('content')
@php
    $schedules = $schedules ?? [
        '2026-11-05' => ['title' => 'Latihan Silat Reguler (Kamis)', 'time' => '16.30 – 18.00 WIB'],
        '2026-11-07' => ['title' => 'Latihan Silat Semua Usia (Sabtu)', 'time' => '07.30 – 09.30 WIB'],
        '2026-11-12' => ['title' => 'Latihan Silat Reguler (Kamis)', 'time' => '16.30 – 18.00 WIB'],
        '2026-11-14' => ['title' => 'Latihan Silat Semua Usia (Sabtu)', 'time' => '07.30 – 09.30 WIB'],
        '2026-11-19' => ['title' => 'Latihan Silat Reguler (Kamis)', 'time' => '16.30 – 18.00 WIB'],
        '2026-11-21' => ['title' => 'Latihan Silat Semua Usia (Sabtu)', 'time' => '07.30 – 09.30 WIB'],
        '2026-11-26' => ['title' => 'Latihan Silat Reguler (Kamis)', 'time' => '16.30 – 18.00 WIB'],
        '2026-11-28' => ['title' => 'Latihan Silat Semua Usia (Sabtu)', 'time' => '07.30 – 09.30 WIB'],
    ];
@endphp

<!-- HERO SECTION -->
<section class="bg-gcs-dark text-white py-20 lg:py-28 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <div class="flex items-center gap-2 text-gcs-yellow text-xs font-semibold tracking-widest uppercase mb-4">
                <span class="w-6 h-[2px] bg-gcs-yellow"></span> GOLDEN COMBAT SPORTS • SILAT
            </div>
            <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold leading-[1.05] uppercase">
                Bangun Keberanian,<br>
                Disiplin, dan<br>
                <span class="text-gcs-yellow">Percaya Diri.</span>
            </h1>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('register.form') }}" class="bg-gcs-yellow text-black font-semibold text-sm px-6 py-3 rounded-full hover:brightness-95 transition flex items-center gap-2">
                    Daftar Sekarang <span>↗</span>
                </a>
                <a href="{{ route('register.form', ['type' => 'trial']) }}" class="border border-gcs-yellow text-white font-semibold text-sm px-6 py-3 rounded-full hover:bg-gcs-yellow hover:text-black transition flex items-center gap-2">
                    Coba Latihan Gratis <span>↗</span>
                </a>
            </div>
        </div>

        <!-- Emblem GCS -->
        <div class="flex justify-center lg:justify-end">
            <div class="text-center select-none">
                <div class="font-display text-[140px] sm:text-[180px] font-bold text-gcs-yellow leading-[0.82] tracking-tighter">
                    GCS
                </div>
                <div class="bg-gcs-yellow text-black font-display font-bold tracking-[0.2em] text-sm sm:text-base py-1 px-4 mt-2">
                    GOLDEN COMBAT SPORT
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LEBIH DARI SEKADAR GERAKAN -->
<section class="py-16 max-w-7xl mx-auto px-6">
    <p class="text-[11px] font-bold uppercase tracking-widest text-gray-500 mb-6">LEBIH DARI SEKADAR GERAKAN</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
            ['icon' => '🛡️', 'title' => 'Kedisiplinan'],
            ['icon' => '🎯', 'title' => 'Kemampuan Motorik'],
            ['icon' => '👤', 'title' => 'Percaya Diri'],
            ['icon' => '⚡', 'title' => 'Aktivitas Fisik Positif'],
        ] as $item)
        <div class="bg-white border border-gray-200 rounded-xl p-6 hover:border-black transition">
            <div class="text-xl mb-4">{{ $item['icon'] }}</div>
            <h3 class="font-display text-xl font-bold">{{ $item['title'] }}</h3>
        </div>
        @endforeach
    </div>
</section>

<!-- TENTANG KAMI -->
<section class="py-14 max-w-7xl mx-auto px-6 border-t border-gray-200">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                <span class="w-5 h-[2px] bg-gcs-yellow"></span> TENTANG KAMI
            </div>
            <h2 class="font-display text-4xl sm:text-5xl font-bold">Golden Combat Sports.</h2>
            <p class="text-xs text-gray-500 mt-1">Sekolah bela diri Silat</p>
        </div>
        <div>
            <p class="text-sm text-gray-700 leading-relaxed mb-6">
                Sekolah pencak silat modern untuk anak-anak yang ingin berlatih dengan disiplin, sportif, dan berani.
            </p>
            <a href="{{ route('about') }}" class="inline-flex items-center gap-2 border border-black rounded-full px-5 py-2.5 text-xs font-semibold hover:bg-black hover:text-white transition">
                Kenali Kami <span>↗</span>
            </a>
        </div>
    </div>
</section>

<!-- PROGRAM BELA DIRI -->
<section class="bg-gcs-dark text-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-wrap justify-between items-end mb-10 gap-4">
            <div>
                <div class="flex items-center gap-2 text-gcs-yellow text-xs font-bold uppercase tracking-wider mb-2">
                    <span class="w-5 h-[2px] bg-gcs-yellow"></span> PROGRAM BELA DIRI
                </div>
                <h2 class="font-display text-4xl sm:text-5xl font-bold">Temukan Pilihan Latihanmu.</h2>
            </div>
            <a href="{{ route('program') }}" class="border border-gcs-yellow text-gcs-yellow text-xs font-semibold px-5 py-2.5 rounded-full hover:bg-gcs-yellow hover:text-black transition">
                Lihat Semua Program ↗
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Silat (Aktif) -->
            <a href="{{ route('program') }}" class="group relative h-72 rounded-2xl overflow-hidden border-2 border-gcs-yellow bg-zinc-900 p-5 flex flex-col justify-between">
                <img src="https://images.unsplash.com/photo-1555597673-b21d5c935865?auto=format&fit=crop&w=600&q=80" alt="Silat" class="absolute inset-0 w-full h-full object-cover opacity-55 group-hover:scale-105 transition duration-500">
                <div class="relative z-10 flex justify-between items-center">
                    <span class="bg-gcs-yellow text-black text-[10px] font-bold px-3 py-1 rounded-full">● Aktif</span>
                    <span class="text-gcs-yellow">↗</span>
                </div>
                <div class="relative z-10">
                    <h3 class="font-display text-3xl font-bold">Silat</h3>
                    <p class="text-[11px] text-gray-300 mt-1">Pencak Silat untuk anak usia 6–15 tahun</p>
                </div>
            </a>

            <!-- Segera Hadir Cards -->
            @foreach([
                ['name' => 'Muay Thai', 'img' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?auto=format&fit=crop&w=600&q=80'],
                ['name' => 'Karate', 'img' => 'https://images.unsplash.com/photo-1514050566906-8d077bae7046?auto=format&fit=crop&w=600&q=80'],
                ['name' => 'Taekwondo', 'img' => 'https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=600&q=80'],
            ] as $prog)
            <div class="relative h-72 rounded-2xl overflow-hidden border border-white/15 bg-zinc-900 p-5 flex flex-col justify-between opacity-75">
                <img src="{{ $prog['img'] }}" alt="{{ $prog['name'] }}" class="absolute inset-0 w-full h-full object-cover opacity-35 grayscale">
                <div class="relative z-10 flex justify-between items-center">
                    <span class="border border-gcs-yellow/60 text-gcs-yellow text-[10px] font-medium px-3 py-1 rounded-full">Segera Hadir</span>
                    <span class="text-gray-400">↗</span>
                </div>
                <div class="relative z-10">
                    <h3 class="font-display text-3xl font-bold">{{ $prog['name'] }}</h3>
                    <div class="w-8 h-[2px] bg-gcs-yellow mt-2"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- PILIHAN KEANGGOTAAN -->
<section class="py-20 max-w-7xl mx-auto px-6">
    <div class="flex justify-between items-end mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                <span class="w-5 h-[2px] bg-gcs-yellow"></span> PILIHAN KEANGGOTAAN
            </div>
            <h2 class="font-display text-4xl sm:text-5xl font-bold">Pilih Ritme Latihanmu.</h2>
        </div>
        <span class="text-xs text-gray-500 hidden sm:inline">Paket latihan bulanan</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Paket 1 -->
        <div class="bg-gcs-dark text-white rounded-2xl p-8 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <span class="font-display text-xl font-bold">Paket 1</span>
                    <span class="text-gcs-yellow text-xs font-semibold">1x/minggu</span>
                </div>
                <div class="font-display text-5xl font-bold">
                    Rp150.000<span class="text-sm font-sans font-normal text-gray-400">/bulan</span>
                </div>
            </div>
            <div class="mt-8">
                <a href="{{ route('register.form', ['paket' => 'Paket 1']) }}" class="inline-flex items-center gap-2 bg-gcs-yellow text-black font-semibold text-xs px-5 py-2.5 rounded-full hover:brightness-95 transition">
                    Pilih Paket <span>↗</span>
                </a>
            </div>
        </div>

        <!-- Paket 2 -->
        <div class="bg-gcs-dark text-white rounded-2xl p-8 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <span class="font-display text-xl font-bold">Paket 2</span>
                    <span class="text-gcs-yellow text-xs font-semibold">2x/minggu</span>
                </div>
                <div class="font-display text-5xl font-bold">
                    Rp250.000<span class="text-sm font-sans font-normal text-gray-400">/bulan</span>
                </div>
            </div>
            <div class="mt-8">
                <a href="{{ route('register.form', ['paket' => 'Paket 2']) }}" class="inline-flex items-center gap-2 bg-gcs-yellow text-black font-semibold text-xs px-5 py-2.5 rounded-full hover:brightness-95 transition">
                    Pilih Paket <span>↗</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- JADWAL LATIHAN INTERAKTIF -->
<section class="py-16 max-w-7xl mx-auto px-6 border-t border-gray-200"
    x-data="{
        selectedDate: null,
        schedules: {{ json_encode($schedules) }},
        selectDay(day) {
            let key = '2026-11-' + String(day).padStart(2, '0');
            if (this.schedules[key]) {
                this.selectedDate = key;
            }
        }
    }">
    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
        <span class="w-5 h-[2px] bg-gcs-yellow"></span> JADWAL
    </div>
    <h2 class="font-display text-4xl sm:text-5xl font-bold">Jadwal Latihan.</h2>
    <p class="text-xs text-gray-500 mt-1 mb-8">Pilih tanggal latihan untuk melihat jam.</p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Kalender November 2026 -->
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h3 class="font-display text-xl font-bold text-center mb-6">November 2026</h3>
            <div class="grid grid-cols-7 gap-2 text-center text-xs font-semibold text-gray-400 mb-3">
                <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
            </div>
            <div class="grid grid-cols-7 gap-2 text-center text-sm font-semibold">
                <!-- Offset 6 hari kosong sebelum 1 Nov 2026 (Minggu) -->
                @for($i = 0; $i < 6; $i++) <div></div> @endfor

                @for($day = 1; $day <= 30; $day++)
                    @php
                        $dateKey = '2026-11-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                        $hasClass = array_key_exists($dateKey, (array) $schedules);
                    @endphp
                    <button
                        type="button"
                        @click="selectDay({{ $day }})"
                        :class="selectedDate === '{{ $dateKey }}'
                            ? 'bg-gcs-yellow text-black ring-2 ring-black'
                            : '{{ $hasClass ? 'bg-gcs-dark text-gcs-yellow hover:brightness-125 cursor-pointer' : 'bg-gray-100 text-gray-400 cursor-default' }}'"
                        class="py-3 rounded-lg transition">
                        {{ $day }}
                    </button>
                @endfor
            </div>
        </div>

        <!-- Detail Agenda -->
        <div class="bg-gcs-dark text-white rounded-2xl p-7 min-h-[220px] flex flex-col justify-between">
            <div>
                <h3 class="font-display text-2xl font-bold text-gcs-yellow mb-3">Detail Agenda</h3>
                <template x-if="selectedDate && schedules[selectedDate]">
                    <div>
                        <p class="font-semibold text-base text-white" x-text="schedules[selectedDate].title"></p>
                        <p class="text-xs text-gray-300 mt-1" x-text="schedules[selectedDate].time"></p>
                    </div>
                </template>
                <template x-if="!selectedDate">
                    <p class="text-xs text-gray-400">Pilih tanggal latihan berwarna hitam/kuning pada kalender.</p>
                </template>
            </div>
        </div>
    </div>
</section>

<!-- KENALI PELATIH KAMI -->
<section class="py-16 max-w-7xl mx-auto px-6 border-t border-gray-200">
    <div class="flex flex-col sm:flex-row items-center gap-8">
        <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=400&q=80" alt="Isaac Abdika Deviraldy" class="w-40 h-40 rounded-2xl object-cover bg-gcs-dark">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                <span class="w-5 h-[2px] bg-gcs-yellow"></span> PELATIH
            </div>
            <h2 class="font-display text-4xl font-bold">Kenali Pelatih Kami.</h2>
            <p class="font-display text-xl font-bold mt-2">Isaac Abdika Deviraldy</p>
            <p class="text-xs text-gray-500 mb-4">Pelatih dan Owner</p>
            <a href="{{ route('about') }}" class="text-xs font-bold underline hover:text-gray-600">Lihat profil lengkap →</a>
        </div>
    </div>
</section>
@endsection