@extends('layouts.admin')
@section('page_title', 'CATAT PEMBAYARAN')

@section('content')
<div class="max-w-2xl bg-white border border-gray-200 rounded-2xl p-6 sm:p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="font-display text-2xl font-bold">FORM CATAT PEMBAYARAN</h2>
        <a href="{{ route('admin.payments') }}" class="text-xs font-bold underline">← Kembali</a>
    </div>

    <form action="{{ route('admin.payments.store') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        <div>
            <label class="block font-bold mb-1.5">Pilih Siswa Pendaftar *</label>
            <select name="student_id" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white">
                @foreach($students as $s)
                    <option value="{{ $s->id }}">{{ $s->registration_number }} — {{ $s->full_name }} ({{ $s->package }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold mb-1.5">Metode Pembayaran *</label>
                <select name="method" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white">
                    <option>Tunai (Cash On Site)</option>
                    <option>Transfer Bank (BCA)</option>
                    <option>Virtual Account</option>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1.5">Jumlah Diterima *</label>
                <input type="text" value="Rp 300.000" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm font-bold">
            </div>
        </div>
        <div>
            <label class="block font-bold mb-1.5">Catatan Admin</label>
            <textarea rows="3" placeholder="Contoh: Diterima tunai di dojo saat sesi latihan..." class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm"></textarea>
        </div>
        <div class="pt-3 flex justify-end gap-3">
            <a href="{{ route('admin.payments') }}" class="border border-gray-300 px-6 py-2.5 rounded-full font-bold">Batal</a>
            <button type="submit" class="bg-[#F5EB18] text-black font-bold px-8 py-2.5 rounded-full">SIMPAN & KONFIRMASI ↗</button>
        </div>
    </form>
</div>
@endsection
