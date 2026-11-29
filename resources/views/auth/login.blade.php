<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Orang Tua — Golden Combat Sports</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#FCFBE7] text-[#111111] min-h-screen flex flex-col justify-between p-6 font-['Plus_Jakarta_Sans']">

    <!-- Top Brand -->
    <div class="max-w-7xl w-full mx-auto">
        <a href="{{ route('home') }}" class="font-['Oswald'] text-lg font-bold tracking-wider uppercase">
            GOLDEN COMBAT SPORTS
        </a>
    </div>

    <!-- Login Card -->
    <div class="w-full max-w-md mx-auto my-8">
        <div class="bg-white border border-[#F5EB18] rounded-3xl p-8 sm:p-10 shadow-sm">
            <div class="text-center mb-6">
                <h1 class="font-['Oswald'] text-2xl sm:text-3xl font-bold tracking-wide uppercase">MASUK ORANG TUA</h1>
                <p class="text-xs text-gray-600 mt-2 leading-relaxed">
                    Masuk untuk melihat status pendaftaran, jadwal latihan, dan pembayaran anak.
                </p>
            </div>

            @if($errors->any())
            <div class="bg-red-50 border border-red-300 rounded-xl p-3.5 mb-5 text-xs text-red-700">
                <p class="font-bold flex items-center gap-1.5">⚠️ Autentikasi gagal.</p>
                <p class="mt-0.5 text-red-600">Email atau password tidak sesuai. Silakan periksa kembali akun Anda.</p>
            </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1.5">EMAIL ORANG TUA</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="budisantoso@gmail.com"
                        class="w-full bg-white border {{ $errors->any() ? 'border-red-500' : 'border-[#F5EB18]' }} rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#F5EB18]">
                    @error('email')
                        <p class="text-[11px] text-red-500 mt-1">ⓘ {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-700 mb-1.5">PASSWORD</label>
                    <input type="password" name="password" required placeholder="••••••••••••"
                        class="w-full bg-white border border-[#F5EB18] rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#F5EB18]">
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer font-medium text-gray-700">
                        <input type="checkbox" name="remember" class="w-4 h-4 accent-[#F5EB18] rounded"> Ingat saya
                    </label>
                    <a href="https://wa.me/6281807851183" target="_blank" class="text-gray-400 hover:text-black">Lupa password?</a>
                </div>

                <button type="submit" class="w-full bg-[#F5EB18] hover:brightness-95 text-black font-bold text-xs py-3.5 rounded-full transition flex items-center justify-center gap-2 mt-2">
                    Masuk <span>→</span>
                </button>
            </form>

            <div class="border-t border-gray-100 mt-6 pt-5 text-center">
                <p class="text-[11px] text-gray-500">
                    Butuh bantuan akses akun? <a href="https://wa.me/6281807851183" target="_blank" class="text-black font-semibold hover:underline">Hubungi Admin via WhatsApp.</a>
                </p>
            </div>
        </div>

        <p class="text-center text-[11px] text-gray-500 mt-6">© {{ date('Y') }} Golden Combat Sports</p>
    </div>

    <div></div>
</body>
</html>