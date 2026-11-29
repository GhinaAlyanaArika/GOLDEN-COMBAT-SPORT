<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Golden Combat Sports</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FCFBE7; color: #111111; }
        .font-display { font-family: 'Oswald', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between p-6">

    <div class="max-w-6xl w-full mx-auto pt-2 flex justify-between items-center">
        <a href="{{ route('home') }}" class="font-display text-xl font-bold tracking-wider uppercase">GOLDEN COMBAT SPORTS</a>
        <a href="{{ route('login') }}" class="text-xs font-semibold text-gray-500 hover:text-black">Login Orang Tua →</a>
    </div>

    <div class="max-w-md w-full mx-auto bg-white border-2 border-[#0B0B0B] rounded-3xl p-8 sm:p-10 shadow-sm my-8">
        <div class="text-center mb-6">
            <span class="inline-block bg-[#0B0B0B] text-[#F5EB18] text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-3">
                PANEL MITRA & PENGELOLA
            </span>
            <h1 class="font-display text-3xl font-bold uppercase">MASUK ADMIN</h1>
            <p class="text-xs text-gray-500 mt-2">Masuk untuk mengelola pendaftaran dan pembayaran Golden Combat Sports.</p>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-300 rounded-xl p-3.5 text-xs text-red-700">
                <p class="font-bold flex items-center gap-1.5">⚠ Autentikasi gagal.</p>
                <p class="mt-0.5 text-red-600">{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider mb-1.5">EMAIL ADMIN</label>
                <input type="email" name="email" value="{{ old('email', 'admin@goldencombat.com') }}" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black">
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider mb-1.5">PASSWORD</label>
                <input type="password" name="password" required placeholder="••••••••••"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black">
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 accent-[#F5EB18]">
                    <span>Ingat saya</span>
                </label>
                <a href="#" class="text-gray-500 hover:text-black">Lupa password?</a>
            </div>

            <button type="submit" class="w-full bg-[#F5EB18] text-black font-bold text-sm py-3.5 rounded-full hover:brightness-95 transition mt-2">
                Masuk →
            </button>
        </form>

        <p class="text-[11px] text-center text-gray-400 mt-6 pt-5 border-t border-gray-100 leading-relaxed">
            Akses terbatas hanya untuk Pemilik, Manajer, dan Admin resmi Golden Combat Sports.
        </p>
    </div>

    <div class="text-center text-[11px] text-gray-400 pb-2">
        © 2026 Golden Combat Sports
    </div>
</body>
</html>