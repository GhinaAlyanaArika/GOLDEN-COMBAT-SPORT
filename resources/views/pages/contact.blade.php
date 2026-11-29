@extends('layouts.app')

@section('title', 'Contact — Golden Combat Sports')

@section('content')
<section class="py-16 max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Form Pesan -->
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                <span class="w-5 h-[2px] bg-gcs-yellow"></span> CONTACT
            </div>
            <h1 class="font-display text-5xl font-bold leading-snug mb-3">
                Hubungi<br>
                <span class="bg-gcs-yellow px-3 py-0.5 inline-block mt-1">Golden Combat Sports</span>
            </h1>
            <p class="text-xs text-gray-600 mb-8">Tanya langsung lewat WhatsApp, atau tulis pesan di bawah ini dan admin kami akan membalasnya.</p>

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Nama lengkap Anda" class="w-full bg-white border border-gcs-yellow rounded-lg px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Email</label>
                        <input type="email" name="email" required placeholder="Alamat email Anda" class="w-full bg-white border border-gcs-yellow rounded-lg px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Nomor WhatsApp/Telepon</label>
                    <input type="text" name="whatsapp" required placeholder="Nomor WhatsApp / telepon Anda" class="w-full bg-white border border-gcs-yellow rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Subjek</label>
                    <input type="text" name="subject" required placeholder="Subjek pesan Anda" class="w-full bg-white border border-gcs-yellow rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Isi Pesan</label>
                    <textarea name="message" rows="4" required placeholder="Tulis pesan Anda di sini" class="w-full bg-white border border-gcs-yellow rounded-lg px-3.5 py-2.5 text-sm"></textarea>
                </div>
                <button type="submit" class="bg-gcs-yellow text-black font-semibold text-xs px-6 py-3 rounded-full hover:brightness-95 transition">
                    Kirim Pesan ↗
                </button>
            </form>
        </div>

        <!-- Informasi Kontak & Peta -->
        <div>
            <h2 class="font-display text-2xl font-bold mb-6">Informasi Kontak</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div class="bg-white border border-gcs-yellow rounded-xl p-4">
                    <p class="font-bold text-xs mb-1">📍 Alamat</p>
                    <p class="text-xs text-gray-600">Jl. Bintaro Raya No.16, RT.2/RW.10</p>
                </div>
                <div class="bg-white border border-gcs-yellow rounded-xl p-4">
                    <p class="font-bold text-xs mb-1">🕒 Jam Operasional</p>
                    <p class="text-xs text-gray-600">Sabtu: 07.30 - 09.30 WIB<br>Kamis: 16.00 - 18.00 WIB</p>
                </div>
                <div class="bg-white border border-gcs-yellow rounded-xl p-4">
                    <p class="font-bold text-xs mb-1">✉️ Email Admin</p>
                    <p class="text-xs text-gray-600 break-all">isaacabdikadeviraldy@gmail.com</p>
                </div>
                <div class="bg-white border border-gcs-yellow rounded-xl p-4">
                    <p class="font-bold text-xs mb-1">💬 WhatsApp</p>
                    <p class="text-xs text-gray-600">+62 818-0785-1183</p>
                </div>
            </div>

            <!-- Google Maps Embed Bintaro Raya -->
            <div class="rounded-2xl overflow-hidden border border-gcs-yellow h-64">
                <iframe src="https://maps.google.com/maps?q=Jl.%20Bintaro%20Raya%20No.16,%20Jakarta%20Selatan&t=&z=15&ie=UTF8&iwloc=&output=embed" class="w-full h-full border-0" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection