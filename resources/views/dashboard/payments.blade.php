@extends('layouts.dashboard')
@section('page_title', 'PEMBAYARAN')

@section('content')
<!-- Filter Bar Atas -->
<div class="bg-white border border-gray-200 rounded-2xl p-4 mb-6">
    <form method="GET" action="{{ route('dashboard.payments') }}" class="flex flex-wrap items-center gap-3">
        <select name="status" class="border border-[#F5EB18] rounded-xl px-4 py-2 text-xs bg-white focus:outline-none">
            <option value="">Semua Status</option>
            <option value="Terkonfirmasi">Terkonfirmasi</option>
            <option value="Menunggu review">Menunggu review</option>
            <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
        </select>

        <select name="type" class="border border-[#F5EB18] rounded-xl px-4 py-2 text-xs bg-white focus:outline-none">
            <option value="">Semua Jenis Pembayaran</option>
            <option value="Registrasi">Registrasi + Iuran Bulan Pertama</option>
            <option value="Iuran">Iuran Bulan Berikutnya</option>
        </select>

        <select name="method" class="border border-[#F5EB18] rounded-xl px-4 py-2 text-xs bg-white focus:outline-none">
            <option value="">Semua Metode</option>
            <option value="VA">Virtual Account</option>
            <option value="Transfer">Transfer Bank</option>
            <option value="Tunai">Tunai</option>
        </select>

        <button type="submit" class="bg-[#F5EB18] hover:brightness-95 text-black font-bold px-5 py-2 rounded-full text-xs">Terapkan</button>
        <a href="{{ route('dashboard.payments') }}" class="border border-gray-300 px-4 py-2 rounded-full text-xs font-semibold hover:bg-gray-50">Reset</a>
    </form>
</div>

<!-- 4 Kartu Ringkasan Tagihan -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-[10px] uppercase text-gray-300">
            <span>TOTAL TAGIHAN</span>
            <span class="w-2 h-2 rounded-full bg-[#F5EB18]"></span>
        </div>
        <div class="font-display text-3xl font-bold text-[#F5EB18] my-2">Rp850.000</div>
        <p class="text-[10px] text-gray-400">2 tagihan tercatat</p>
    </div>

    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-[10px] uppercase text-gray-300">
            <span>SUDAH DIBAYAR</span>
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        </div>
        <div class="font-display text-3xl font-bold text-[#F5EB18] my-2">Rp300.000</div>
        <p class="text-[10px] text-gray-400">1 transaksi berhasil</p>
    </div>

    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-[10px] uppercase text-gray-300">
            <span>MENUNGGU PEMBAYARAN</span>
            <span class="w-2 h-2 rounded-full bg-[#F5EB18]"></span>
        </div>
        <div class="font-display text-3xl font-bold text-[#F5EB18] my-2">Rp150.000</div>
        <p class="text-[10px] text-gray-400">tagihan belum dibayar</p>
    </div>

    <div class="bg-[#0B0B0B] text-white rounded-2xl p-6">
        <div class="flex justify-between items-center text-[10px] uppercase text-gray-300">
            <span>MENUNGGU KONFIRMASI</span>
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        </div>
        <div class="font-display text-3xl font-bold text-[#F5EB18] my-2">Rp400.000</div>
        <p class="text-[10px] text-gray-400">Perlu verifikasi admin</p>
    </div>
</div>

<!-- TAGIHAN AKTIF (Interaktif 4 Metode Pembayaran dengan Alpine.js) -->
<div class="bg-[#0B0B0B] text-white rounded-2xl p-6 sm:p-8 mb-8" x-data="{ method: 'va' }">
    <div class="border-b border-white/10 pb-4 mb-6">
        <h2 class="font-display text-2xl font-bold">TAGIHAN AKTIF</h2>
        <p class="text-xs text-gray-400">Tagihan yang perlu dibayarkan</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <!-- Rincian Tagihan Kiri -->
        <div class="flex items-start gap-5">
            <div class="w-16 h-20 bg-white text-black rounded-xl flex items-center justify-center text-3xl shrink-0">📄</div>
            <div class="flex-1 text-xs space-y-2">
                <p class="font-bold text-sm">Fajar Nugraha • <span class="font-mono text-gray-400">PYM-2026-000199</span></p>
                <span class="inline-block bg-amber-500 text-black text-[10px] font-bold px-2.5 py-0.5 rounded-full">Diskon Prestasi 20%</span>
                
                <div class="pt-3 border-t border-white/10 space-y-1.5">
                    <div class="flex justify-between text-gray-300">
                        <span>Iuran bulan berikutnya</span>
                        <span>Rp 150.000</span>
                    </div>
                    <div class="flex justify-between text-gray-300">
                        <span>Diskon Prestasi (20%)</span>
                        <span>-Rp 30.000</span>
                    </div>
                    <div class="flex justify-between font-bold text-sm pt-2 border-t border-white/10 text-[#F5EB18]">
                        <span>Total Tagihan</span>
                        <span>Rp 120.000</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Pilih Metode Pembayaran Kanan -->
        <div>
            <div class="grid grid-cols-4 gap-1.5 mb-3 text-[10px] font-bold">
                <button type="button" @click="method = 'qris'" :class="method === 'qris' ? 'bg-[#F5EB18] text-black' : 'bg-white/10 text-gray-300'" class="py-1.5 px-2 rounded transition">QRIS</button>
                <button type="button" @click="method = 'va'" :class="method === 'va' ? 'bg-[#F5EB18] text-black' : 'bg-white/10 text-gray-300'" class="py-1.5 px-2 rounded transition">Virtual Account</button>
                <button type="button" @click="method = 'transfer'" :class="method === 'transfer' ? 'bg-[#F5EB18] text-black' : 'bg-white/10 text-gray-300'" class="py-1.5 px-2 rounded transition">Transfer Bank</button>
                <button type="button" @click="method = 'tunai'" :class="method === 'tunai' ? 'bg-[#F5EB18] text-black' : 'bg-white/10 text-gray-300'" class="py-1.5 px-2 rounded transition">Tunai/Tempat</button>
            </div>

            <!-- Konten 1: QRIS -->
            <div x-show="method === 'qris'" class="bg-white text-black rounded-xl p-6 text-center">
                @if($paymentSetting->qris_active)
                    <p class="font-bold text-xs mb-2">Scan QRIS Golden Combat Sports</p>
                    <div class="w-32 h-32 mx-auto bg-gray-100 border border-gray-300 rounded-lg flex items-center justify-center text-xs font-mono">
                        [QRIS AKTIF]
                    </div>
                    <p class="text-[11px] text-gray-600 mt-2">a.n. {{ $paymentSetting->account_holder }}</p>
                @else
                    <div class="w-10 h-10 rounded-full border-2 border-black mx-auto flex items-center justify-center font-bold mb-2">✕</div>
                    <p class="font-bold text-xs">QRIS saat ini belum tersedia untuk mitra kami.</p>
                    <p class="text-[11px] text-gray-500 mt-1">Silahkan pilih metode lain.</p>
                @endif
            </div>

            <!-- Konten 2: Virtual Account (Dinamis dari Database) -->
            <div x-show="method === 'va'" class="bg-white text-black rounded-xl p-5 text-center">
                <p class="text-[11px] text-gray-500">Nomor Virtual Account</p>
                <p class="font-display text-2xl font-bold tracking-wider my-1 text-blue-900">
                    {{ $paymentSetting->bank_name }} <span class="text-black">{{ $paymentSetting->va_number }}</span>
                </p>
                <p class="text-xs font-semibold text-gray-600">{{ $paymentSetting->account_holder }}</p>
                <div class="bg-[#FCFBE7] text-[10px] text-gray-700 py-1.5 px-3 rounded mt-3">
                    ⓘ Lakukan pembayaran melalui mobile banking atau ATM {{ $paymentSetting->bank_name }}
                </div>
            </div>

            <!-- Konten 3: Transfer Bank + Upload Bukti (Dinamis dari Database) -->
            <div x-show="method === 'transfer'" class="bg-white text-black rounded-xl p-5">
                <div class="text-center mb-3">
                    <p class="text-[11px] text-gray-500">Transfer ke Rekening Berikut</p>
                    <p class="font-display text-2xl font-bold tracking-wider text-blue-900">
                        {{ $paymentSetting->bank_name }} <span class="text-black">{{ $paymentSetting->account_number }}</span>
                    </p>
                    <p class="text-xs font-semibold text-gray-600">{{ $paymentSetting->account_holder }}</p>
                </div>
                <form action="{{ route('dashboard.payments.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                    @csrf
                    <input type="file" name="proof_file" required class="block w-full text-[11px] border border-gray-300 rounded-lg p-1.5">
                    <button type="submit" class="w-full bg-[#F5EB18] text-black font-bold text-xs py-2.5 rounded-full hover:brightness-95 transition">
                        Upload Bukti Transfer →
                    </button>
                </form>
            </div>

            <!-- Konten 4: Tunai / Bayar di Tempat -->
            <div x-show="method === 'tunai'" class="space-y-2.5 text-black">
                <div class="bg-white rounded-xl p-4 flex items-center gap-3">
                    <span class="text-2xl">💵</span>
                    <div>
                        <p class="font-bold text-xs">Bayar Tunai</p>
                        <p class="text-[11px] text-gray-600">Datang langsung ke lokasi latihan untuk melakukan pembayaran.</p>
                    </div>
                </div>
                <div class="bg-[#FCFBE7] rounded-xl p-4 flex items-center gap-3">
                    <span class="text-xl">ⓘ</span>
                    <div>
                        <p class="font-bold text-xs">Informasi Penting:</p>
                        <p class="text-[11px] text-gray-700">Tunjukkan nomor invoice ini kepada admin saat melakukan pembayaran.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-[#FCFBE7] text-black text-[11px] font-medium px-4 py-2.5 rounded-xl mt-6">
        📅 Batas Pembayaran: 26 Okt 2026, 23:59 WIB
    </div>
</div>

<!-- DAFTAR PEMBAYARAN -->
<div class="bg-white border border-gray-200 rounded-2xl p-6">
    <h2 class="font-display text-xl font-bold mb-1">DAFTAR PEMBAYARAN</h2>
    <p class="text-xs text-gray-500 mb-5">Rekapitulasi transaksi pembayaran</p>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200">
                <tr>
                    <th class="pb-3">Nomor Pembayaran</th>
                    <th class="pb-3">Nomor Pendaftaran</th>
                    <th class="pb-3">Nama Anak</th>
                    <th class="pb-3">Jenis Pembayaran</th>
                    <th class="pb-3">Metode</th>
                    <th class="pb-3">Jumlah</th>
                    <th class="pb-3">Tanggal</th>
                    <th class="pb-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr>
                    <td class="py-4 font-mono">PYM-2026-000201</td>
                    <td class="py-4 font-mono text-gray-500">GCS-2026-000151</td>
                    <td class="py-4 font-bold">Ahmad Rizky Pratama</td>
                    <td class="py-4">Registrasi + Iuran Bulan Pertama</td>
                    <td class="py-4">● Tunai</td>
                    <td class="py-4 font-bold">Rp300.000</td>
                    <td class="py-4 text-gray-500">26 Okt 2026</td>
                    <td class="py-4"><span class="bg-emerald-700 text-white px-3 py-1 rounded-full text-[10px] font-semibold">Terkonfirmasi</span></td>
                </tr>
                <tr>
                    <td class="py-4 font-mono">PYM-2026-000200</td>
                    <td class="py-4 font-mono text-gray-500">GCS-2026-000150</td>
                    <td class="py-4 font-bold">Nayla Putri Maharani</td>
                    <td class="py-4">Registrasi + Iuran Bulan Pertama</td>
                    <td class="py-4">● Tunai</td>
                    <td class="py-4 font-bold">Rp400.000</td>
                    <td class="py-4 text-gray-500">26 Okt 2026</td>
                    <td class="py-4"><span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-semibold">Menunggu review</span></td>
                </tr>
                <tr>
                    <td class="py-4 font-mono">PYM-2026-000199</td>
                    <td class="py-4 font-mono text-gray-500">GCS-2026-000149</td>
                    <td class="py-4 font-bold">Fajar Nugraha</td>
                    <td class="py-4">Iuran Bulan Berikutnya</td>
                    <td class="py-4">● Tunai</td>
                    <td class="py-4 font-bold">Rp150.000</td>
                    <td class="py-4 text-gray-500">25 Okt 2026</td>
                    <td class="py-4"><span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-semibold">Menunggu Konfirmasi</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection