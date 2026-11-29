@extends('layouts.app')

@section('content')
<!-- HERO ABOUT -->
<section class="bg-gcs-dark text-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center gap-2 text-gcs-yellow text-xs font-bold tracking-widest uppercase mb-4">
            <span class="w-6 h-[2px] bg-gcs-yellow"></span> TENTANG KAMI • SEKOLAH BELA DIRI SILAT
        </div>
        <h1 class="font-display text-5xl sm:text-6xl font-bold leading-[1.05]">
            Mengenal<br>
            <span class="text-gcs-yellow">Golden Combat Sports</span>
        </h1>
        <div class="mt-8">
            <a href="{{ route('program') }}" class="inline-flex items-center gap-2 border border-gcs-yellow text-white text-xs font-semibold px-6 py-3 rounded-full hover:bg-gcs-yellow hover:text-black transition">
                Lihat Program Latihan <span>↗</span>
            </a>
        </div>
    </div>
</section>

<!-- PROFIL SEKOLAH -->
<section class="py-16 max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                <span class="w-5 h-[2px] bg-gcs-yellow"></span> PROFIL SEKOLAH
            </div>
            <h2 class="font-display text-4xl font-bold">Golden Combat Sports.</h2>
            <p class="text-xs text-gray-500 mt-1">Sekolah bela diri Silat</p>
        </div>
        <div class="text-sm text-gray-700 leading-relaxed space-y-4">
            <p>Golden Combat Sports adalah sekolah bela diri Silat.</p>
            <p>Golden Combat merupakan sekolah pencak silat modern yang bertujuan mencetak atlet dan generasi muda yang disiplin, sportif, dan berprestasi. Dengan menggabungkan teknik pencak silat tradisional dan metode latihan modern, Golden Combat Sport hadir untuk membangun karakter positif anak sejak dini.</p>
        </div>
    </div>
</section>

<!-- KEGIATAN LATIHAN -->
<section class="py-16 max-w-7xl mx-auto px-6 border-t border-gray-200">
    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
        <span class="w-5 h-[2px] bg-gcs-yellow"></span> KEGIATAN LATIHAN
    </div>
    <h2 class="font-display text-4xl font-bold mb-8">Ruang untuk Berlatih dan Bertumbuh.</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <span class="text-2xl">🥋</span>
            <h3 class="font-display text-xl font-bold mt-4 mb-2">Teknik Dasar & Jurus</h3>
            <p class="text-xs text-gray-600 leading-relaxed">Penguasaan kuda-kuda, pukulan, tendangan, tangkisan, serta rangkaian jurus baku pencak silat secara bertahap.</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <span class="text-2xl">🏃</span>
            <h3 class="font-display text-xl font-bold mt-4 mb-2">Fisik & Ketangkasan</h3>
            <p class="text-xs text-gray-600 leading-relaxed">Latihan kelincahan, keseimbangan, koordinasi motorik, serta daya tahan tubuh yang disesuaikan dengan usia anak.</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <span class="text-2xl">🏆</span>
            <h3 class="font-display text-xl font-bold mt-4 mb-2">Mental & Sportivitas</h3>
            <p class="text-xs text-gray-600 leading-relaxed">Menanamkan nilai rasa hormat kepada pelatih dan sesama teman, keberanian, serta kesiapan mengikuti kejuaraan.</p>
        </div>
    </div>
</section>
@endsection