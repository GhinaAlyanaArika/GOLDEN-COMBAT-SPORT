@extends('layouts.app')

@section('content')
<section class="py-16 max-w-3xl mx-auto px-6">
    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
        <span class="w-5 h-[2px] bg-gcs-yellow"></span> {{ $type === 'trial' ? 'LATIHAN GRATIS' : 'PENDAFTARAN' }}
    </div>
    <h1 class="font-display text-4xl sm:text-5xl font-bold leading-snug">
        {{ $type === 'trial' ? 'Coba Latihan Gratis' : 'Daftar Jadi Siswa' }}<br>
        <span class="bg-gcs-yellow px-3 py-0.5 inline-block mt-1">Golden Combat Sports</span>
    </h1>
    <p class="text-xs text-gray-600 mt-3 mb-8">Isi data anak dan orang tua di bawah ini. Admin akan menghubungi lewat WhatsApp.</p>

    <form action="{{ route('register.store') }}" method="POST" class="bg-white border-2 border-gcs-yellow rounded-2xl p-6 sm:p-10 shadow-sm space-y-8">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="hidden" name="package" value="{{ $selectedPackage }}">

        <!-- 01 DATA ANAK -->
        <div>
            <div class="flex items-center gap-2.5 mb-5">
                <span class="bg-gcs-yellow text-black font-display font-bold text-xs px-2 py-0.5 rounded">01</span>
                <h2 class="font-display text-xl font-bold">Data Anak</h2>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Nama lengkap anak"
                        class="w-full border {{ $errors->has('full_name') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm focus:outline-none">
                    @error('full_name') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach(['Laki-laki', 'Perempuan'] as $gender)
                        <label class="border {{ $errors->has('gender') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="gender" value="{{ $gender }}" {{ old('gender') === $gender ? 'checked' : '' }}>
                            <span>{{ $gender }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('gender') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                        <input type="text" name="birth_place" value="{{ old('birth_place') }}" placeholder="Kota kelahiran"
                            class="w-full border {{ $errors->has('birth_place') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                        @error('birth_place') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                            class="w-full border {{ $errors->has('birth_date') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                        @error('birth_date') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1">Nama Jalan <span class="text-red-500">*</span></label>
                    <input type="text" name="street_address" value="{{ old('street_address') }}" placeholder="Nama jalan"
                        class="w-full border {{ $errors->has('street_address') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    @error('street_address') <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nomor Rumah *</label>
                        <input type="text" name="house_number" value="{{ old('house_number') }}" placeholder="No. 12"
                            class="w-full border {{ $errors->has('house_number') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">RT *</label>
                        <input type="text" name="rt" value="{{ old('rt') }}" placeholder="001"
                            class="w-full border {{ $errors->has('rt') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">RW *</label>
                        <input type="text" name="rw" value="{{ old('rw') }}" placeholder="002"
                            class="w-full border {{ $errors->has('rw') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Kelurahan/Desa *</label>
                        <input type="text" name="village" value="{{ old('village') }}" placeholder="Kelurahan/Desa"
                            class="w-full border {{ $errors->has('village') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Kecamatan *</label>
                        <input type="text" name="district" value="{{ old('district') }}" placeholder="Kecamatan"
                            class="w-full border {{ $errors->has('district') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Kabupaten/Kota *</label>
                        <input type="text" name="city" value="{{ old('city') }}" placeholder="Kabupaten/Kota"
                            class="w-full border {{ $errors->has('city') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Provinsi *</label>
                        <select name="province" class="w-full border {{ $errors->has('province') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm bg-white">
                            <option value="">Pilih provinsi</option>
                            <option value="DKI Jakarta" {{ old('province') === 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                            <option value="Banten" {{ old('province') === 'Banten' ? 'selected' : '' }}>Banten</option>
                            <option value="Jawa Barat" {{ old('province') === 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                        </select>
                    </div>
                </div>

                <div class="sm:w-1/2">
                    <label class="block text-xs font-bold mb-1">Kode Pos *</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code') }}" placeholder="12345" maxlength="5"
                        class="w-full border {{ $errors->has('postal_code') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    <p class="text-[10px] text-gray-400 mt-1">5 digit angka</p>
                    @error('postal_code') <p class="text-[11px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold mb-1">Riwayat Kesehatan/Alergi <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <textarea name="medical_history" rows="3" placeholder="Riwayat kesehatan atau alergi anak"
                        class="w-full border border-gcs-yellow rounded-lg px-3.5 py-2.5 text-sm">{{ old('medical_history') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 02 DATA ORANG TUA/WALI -->
        <div class="pt-4 border-t border-gray-100">
            <div class="flex items-center gap-2.5 mb-5">
                <span class="bg-gcs-yellow text-black font-display font-bold text-xs px-2 py-0.5 rounded">02</span>
                <h2 class="font-display text-xl font-bold">Data Orang Tua/Wali</h2>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Nama *</label>
                    <input type="text" name="parent_name" value="{{ old('parent_name') }}" placeholder="Nama lengkap orang tua atau wali"
                        class="w-full border {{ $errors->has('parent_name') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Nomor WhatsApp *</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="Contoh: 081807851183"
                        class="w-full border {{ $errors->has('whatsapp') ? 'border-red-500' : 'border-gcs-yellow' }} rounded-lg px-3.5 py-2.5 text-sm">
                    <p class="text-[10px] text-gray-400 mt-1">Hanya angka, tanpa spasi atau tanda baca.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Instagram <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <input type="text" name="instagram" value="{{ old('instagram') }}" placeholder="@username"
                        class="w-full border border-gcs-yellow rounded-lg px-3.5 py-2.5 text-sm">
                </div>
            </div>
        </div>

        <!-- 03 PROGRAM DAN PERSETUJUAN -->
        <div class="pt-4 border-t border-gray-100">
            <div class="flex items-center gap-2.5 mb-5">
                <span class="bg-gcs-yellow text-black font-display font-bold text-xs px-2 py-0.5 rounded">03</span>
                <h2 class="font-display text-xl font-bold">Program dan Persetujuan</h2>
            </div>

            <div class="grid grid-cols-3 gap-3 mb-5">
                <label class="border-2 border-gcs-yellow bg-yellow-50/40 rounded-xl p-3 cursor-pointer">
                    <div class="flex items-center gap-2 font-bold text-xs">
                        <input type="radio" name="program" value="Silat" checked> Silat
                    </div>
                    <span class="text-[10px] text-gray-500 block mt-1">Terpilih</span>
                </label>

                <div class="border border-gray-200 bg-gray-100 rounded-xl p-3 opacity-60">
                    <div class="font-bold text-xs text-gray-500">Muay Thai</div>
                    <span class="text-[10px] bg-white px-2 py-0.5 rounded mt-1 inline-block">Segera hadir</span>
                </div>

                <div class="border border-gray-200 bg-gray-100 rounded-xl p-3 opacity-60">
                    <div class="font-bold text-xs text-gray-500">Karate</div>
                    <span class="text-[10px] bg-white px-2 py-0.5 rounded mt-1 inline-block">Segera hadir</span>
                </div>
            </div>

            <label class="flex items-start gap-2.5 text-xs text-gray-700 cursor-pointer mb-6">
                <input type="checkbox" name="agreement" class="mt-0.5">
                <span>Saya mengizinkan anak saya berlatih di Golden Combat Sports dan menyetujui data ini dipakai untuk pendaftaran. *</span>
            </label>

            <button type="submit" class="bg-gcs-yellow text-black font-semibold text-xs px-6 py-3 rounded-full hover:brightness-95 transition inline-flex items-center gap-2">
                Kirim Pendaftaran <span>↗</span>
            </button>
        </div>
    </form>
</section>
@endsection