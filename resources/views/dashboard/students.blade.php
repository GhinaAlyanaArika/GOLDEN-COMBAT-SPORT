@extends('layouts.dashboard')
@section('page_title', 'DATA ANAK')

@section('content')
<!-- Bar Filter -->
<div class="bg-white border border-gray-200 rounded-2xl p-4 mb-6">
    <form method="GET" action="{{ route('dashboard.students') }}" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, nomor pendaftaran, atau WhatsApp..."
            class="flex-1 min-w-[240px] border border-[#F5EB18] rounded-xl px-4 py-2 text-xs focus:outline-none">

        <select name="status" class="border border-[#F5EB18] rounded-xl px-3.5 py-2 text-xs bg-white">
            <option value="">Semua Status</option>
            <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Menunggu Review" {{ request('status') === 'Menunggu Review' ? 'selected' : '' }}>Menunggu Review</option>
            <option value="Menunggu Pembayaran" {{ request('status') === 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
        </select>

        <select name="package" class="border border-[#F5EB18] rounded-xl px-3.5 py-2 text-xs bg-white">
            <option value="">Semua Paket</option>
            <option value="Paket 1" {{ request('package') === 'Paket 1' ? 'selected' : '' }}>Paket 1 (Reguler)</option>
            <option value="Paket 2" {{ request('package') === 'Paket 2' ? 'selected' : '' }}>Paket 2 (Intensif)</option>
        </select>

        <button type="submit" class="bg-[#F5EB18] hover:brightness-95 text-black font-bold px-5 py-2 rounded-full text-xs">Terapkan</button>
        <a href="{{ route('dashboard.students') }}" class="border border-gray-300 px-4 py-2 rounded-full text-xs font-semibold hover:bg-gray-50">Reset</a>
    </form>
</div>

<!-- Tabel -->
<div class="bg-white border border-gray-200 rounded-2xl p-6">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-200">
                <tr>
                    <th class="pb-3">Nomor Pendaftaran</th>
                    <th class="pb-3">Nama Atlet / Anak</th>
                    <th class="pb-3">Orang Tua / Wali</th>
                    <th class="pb-3">WhatsApp</th>
                    <th class="pb-3">Paket</th>
                    <th class="pb-3">Jadwal Sesi</th>
                    <th class="pb-3">Status</th>
                    <th class="pb-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50/70">
                    <td class="py-4 font-mono text-gray-600">{{ $student->registration_number }}</td>
                    <td class="py-4 font-bold">{{ $student->full_name }}</td>
                    <td class="py-4 text-gray-600">{{ $student->parent_name }}</td>
                    <td class="py-4 text-gray-600">{{ $student->whatsapp }}</td>
                    <td class="py-4"><span class="border border-gray-300 px-2.5 py-0.5 rounded text-[11px] font-semibold">{{ $student->package }}</span></td>
                    <td class="py-4 text-gray-600">{{ $student->schedule_session ?? 'Sabtu, 07.30–09.30' }}</td>
                    <td class="py-4">
                        @if($student->status === 'Aktif')
                            <span class="bg-emerald-700 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase">AKTIF</span>
                        @else
                            <span class="bg-amber-500 text-black px-3 py-1 rounded-full text-[10px] font-bold uppercase">{{ $student->status }}</span>
                        @endif
                    </td>
                    <td class="py-4 text-right space-x-1.5">
                        <a href="{{ route('dashboard.students.show', $student->id) }}" class="border border-gray-300 px-3 py-1 rounded-full text-[11px] font-semibold hover:bg-gray-100">Detail</a>
                        @if($student->status !== 'Aktif')
                        <a href="https://wa.me/6281807851183?text={{ urlencode('Halo Admin GCS, konfirmasi ' . $student->registration_number) }}" target="_blank"
                           class="border border-gray-300 px-3 py-1 rounded-full text-[11px] font-semibold hover:bg-gray-100">Hubungi Admin</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="py-8 text-center text-gray-400">Tidak ada data anak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $students->withQueryString()->links() }}</div>
</div>
@endsection