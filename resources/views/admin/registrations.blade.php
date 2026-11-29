@extends('layouts.admin')
@section('page_title', 'DATA PENDAFTARAN')

@section('content')
<form method="GET" class="bg-white border border-gray-200 rounded-2xl p-4 mb-6 grid grid-cols-1 md:grid-cols-12 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, nomor pendaftaran, atau WhatsApp..." class="md:col-span-5 border border-gray-200 rounded-xl px-4 py-2 text-xs">
    <select name="status" class="md:col-span-3 border border-gray-200 rounded-xl px-4 py-2 text-xs bg-white">
        <option>Semua Status</option>
        <option {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
        <option {{ request('status') == 'Menunggu Review' ? 'selected' : '' }}>Menunggu Review</option>
        <option {{ request('status') == 'Perlu Verifikasi' ? 'selected' : '' }}>Perlu Verifikasi</option>
    </select>
    <select name="package" class="md:col-span-2 border border-gray-200 rounded-xl px-4 py-2 text-xs bg-white">
        <option>Semua Paket</option>
        <option {{ request('package') == 'Paket 1' ? 'selected' : '' }}>Paket 1</option>
        <option {{ request('package') == 'Paket 2' ? 'selected' : '' }}>Paket 2</option>
    </select>
    <div class="md:col-span-2 flex gap-2">
        <button type="submit" class="flex-1 bg-[#F5EB18] text-black font-bold text-xs py-2 rounded-full">Terapkan</button>
        <a href="{{ route('admin.registrations') }}" class="border border-gray-300 px-3 py-2 rounded-full text-xs">Reset</a>
    </div>
</form>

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
                @foreach($students as $student)
                    <tr>
                        <td class="py-4 font-mono font-semibold">{{ $student->registration_number }}</td>
                        <td class="py-4 font-bold">{{ $student->full_name }}</td>
                        <td class="py-4">{{ $student->parent_name }}</td>
                        <td class="py-4">{{ $student->parent_whatsapp }}</td>
                        <td class="py-4"><span class="bg-gray-100 px-2.5 py-1 rounded text-[11px] font-semibold">{{ $student->package }}</span></td>
                        <td class="py-4 text-gray-600">{{ $student->schedule }}</td>
                        <td class="py-4">
                            <span class="{{ $student->status === 'Aktif' ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-black' }} px-3 py-1 rounded-full text-[10px] font-bold">
                                {{ $student->status }}
                            </span>
                        </td>
                        <td class="py-4 text-right space-x-2">
                            <a href="{{ route('admin.registrations.show', $student->id) }}" class="border border-gray-300 px-3 py-1 rounded-full text-[11px] font-bold hover:border-black">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $students->links() }}</div>
</div>
@endsection
