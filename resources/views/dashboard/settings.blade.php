@extends('layouts.dashboard')
@section('page_title', 'PENGATURAN')

@section('content')
<div x-data="{ tab: 'profil' }">
    <div class="mb-5"><h2 class="font-bold text-base">Akun & preferensi</h2><p class="text-xs text-gray-500">Kelola informasi pribadi, keamanan, dan notifikasi akun Anda.</p></div>

    <div class="bg-white border border-gray-200 rounded-2xl p-2 mb-6 flex gap-2">
        <button type="button" @click="tab = 'profil'" :class="tab === 'profil' ? 'bg-[#0B0B0B] text-[#F5EB18]' : 'text-gray-700 hover:bg-gray-100'" class="px-8 py-2.5 rounded-full text-xs font-bold transition">Profil</button>
        <button type="button" @click="tab = 'keamanan'" :class="tab === 'keamanan' ? 'bg-[#0B0B0B] text-[#F5EB18]' : 'text-gray-700 hover:bg-gray-100'" class="px-8 py-2.5 rounded-full text-xs font-bold transition">Keamanan</button>
        <button type="button" @click="tab = 'notifikasi'" :class="tab === 'notifikasi' ? 'bg-[#0B0B0B] text-[#F5EB18]' : 'text-gray-700 hover:bg-gray-100'" class="px-8 py-2.5 rounded-full text-xs font-bold transition">Notifikasi</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <div class="lg:col-span-8 bg-white border border-gray-200 rounded-2xl p-6 sm:p-8">
            <div x-show="tab === 'profil'">
                <h3 class="font-display text-2xl font-bold">PROFIL ORANG TUA</h3>
                <p class="text-xs text-gray-400 mb-6">Informasi ini digunakan untuk komunikasi seputar latihan anak.</p>
                <form action="{{ route('dashboard.settings.profile') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div><label class="block font-bold mb-1.5">Nama lengkap</label><input type="text" name="name" value="{{ $user?->name ?? 'Budi Santoso' }}" class="w-full border border-[#F5EB18] rounded-xl px-4 py-2.5 text-sm"></div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div><label class="block font-bold mb-1.5">Email</label><input type="email" name="email" value="{{ $user?->email ?? 'budi.santoso@email.com' }}" class="w-full border border-[#F5EB18] rounded-xl px-4 py-2.5 text-sm"></div>
                        <div><label class="block font-bold mb-1.5">Nomor WhatsApp</label><input type="text" name="whatsapp" value="0812-3456-7890" class="w-full border border-[#F5EB18] rounded-xl px-4 py-2.5 text-sm"></div>
                    </div>
                    <div><label class="block font-bold mb-1.5">Instagram</label><input type="text" name="instagram" value="@budisantoso" class="w-full border-2 border-[#F5EB18] rounded-xl px-4 py-2.5 text-sm"><p class="text-[10px] text-gray-400 mt-1">Gunakan nama pengguna Instagram Anda.</p></div>
                    <div class="pt-3"><button type="submit" class="bg-[#F5EB18] text-black font-bold px-6 py-3 rounded-full hover:brightness-95 transition">Simpan perubahan ↗</button></div>
                </form>
            </div>

            <div x-show="tab === 'keamanan'" x-data="{ showOld: false, showNew: false, showConfirm: false }">
                <h3 class="font-display text-2xl font-bold">KEAMANAN AKUN</h3>
                <p class="text-xs text-gray-400 mb-6">Gunakan password unik untuk melindungi akun Anda.</p>
                <form action="{{ route('dashboard.settings.password') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div><label class="block font-bold mb-1.5">Password lama</label><div class="relative"><input :type="showOld ? 'text' : 'password'" name="current_password" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm"><button type="button" @click="showOld = !showOld" class="absolute right-4 top-3 text-gray-500 font-semibold">Lihat</button></div></div>
                    <div><label class="block font-bold mb-1.5">Password baru</label><div class="relative"><input :type="showNew ? 'text' : 'password'" name="new_password" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm"><button type="button" @click="showNew = !showNew" class="absolute right-4 top-3 text-gray-500 font-semibold">Lihat</button></div></div>
                    <div><label class="block font-bold mb-1.5">Konfirmasi password baru</label><div class="relative"><input :type="showConfirm ? 'text' : 'password'" name="new_password_confirmation" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm"><button type="button" @click="showConfirm = !showConfirm" class="absolute right-4 top-3 text-gray-500 font-semibold">Lihat</button></div>@error('new_password') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror</div>
                    <div class="pt-3"><button type="submit" class="bg-[#F5EB18] text-black font-bold px-6 py-3 rounded-full hover:brightness-95 transition">Perbarui password ↗</button></div>
                </form>
            </div>

            <div x-show="tab === 'notifikasi'">
                <h3 class="font-display text-2xl font-bold">NOTIFIKASI</h3>
                <p class="text-xs text-gray-400 mb-6">Pilih pembaruan yang ingin Anda terima melalui WhatsApp.</p>
                <form action="{{ route('dashboard.settings.notifications') }}" method="POST" class="space-y-5 text-xs">
                    @csrf
                    <div class="flex justify-between items-center pb-4 border-b border-gray-100"><div><p class="font-bold text-sm">Pengingat jadwal</p><p class="text-gray-400 text-[11px]">Pengingat 1 hari sebelum sesi latihan anak.</p></div><input type="checkbox" checked class="w-5 h-5 accent-[#F5EB18]"></div>
                    <div class="flex justify-between items-center pb-4 border-b border-gray-100"><div><p class="font-bold text-sm">Tagihan & pembayaran</p><p class="text-gray-400 text-[11px]">Invoice baru, jatuh tempo, dan konfirmasi pembayaran.</p></div><input type="checkbox" checked class="w-5 h-5 accent-[#F5EB18]"></div>
                    <div class="flex justify-between items-center pb-4"><div><p class="font-bold text-sm">Status pendaftaran</p><p class="text-gray-400 text-[11px]">Perubahan status verifikasi dan pendaftaran anak.</p></div><input type="checkbox" class="w-5 h-5 accent-[#F5EB18]"></div>
                    <button type="submit" class="bg-[#F5EB18] text-black font-bold px-6 py-3 rounded-full hover:brightness-95 transition">Simpan preferensi ↗</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="bg-[#0B0B0B] text-white rounded-2xl p-6"><p class="font-display text-lg font-bold">AKUN ORANG TUA</p><p class="font-display text-3xl font-bold text-[#F5EB18] mt-1">{{ $user?->name ?? 'Budi Santoso' }}</p><p class="text-xs text-gray-400 mt-1 pb-4 border-b border-white/10">Satu akun untuk seluruh aktivitas anak.</p><div class="pt-4"><p class="font-bold text-sm">{{ $childrenCount ?? 3 }} anak terdaftar</p><p class="text-[11px] text-gray-400">Golden Combat Sports</p></div></div>
            <div class="bg-white border border-gray-200 rounded-2xl p-6"><p class="font-display text-lg font-bold mb-1">DATA ANDA TETAP AMAN</p><p class="text-xs text-gray-500 leading-relaxed">Perubahan profil tidak mengubah data pendaftaran anak atau riwayat pembayaran.</p></div>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-wrap justify-between items-center gap-4">
        <div><p class="font-display text-lg font-bold">SESI AKUN</p><p class="text-xs text-gray-500">Keluar dari area Orang Tua di perangkat ini.</p></div>
        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="border border-red-400 text-red-600 hover:bg-red-50 font-bold text-xs px-8 py-2.5 rounded-full transition">Keluar</button></form>
    </div>
</div>
@endsection
