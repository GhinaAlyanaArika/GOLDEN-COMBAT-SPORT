<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Golden Combat Sports — Sekolah Bela Diri Silat')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9F8F3; color: #111111; }
        .font-display { font-family: 'Oswald', sans-serif; }
        .bg-gcs-dark { background-color: #0B0B0B; }
        .bg-gcs-yellow { background-color: #F5EB18; }
        .text-gcs-yellow { color: #F5EB18; }
        .border-gcs-yellow { border-color: #F5EB18; }
    </style>
</head>
<body class="antialiased flex flex-col min-h-screen">

    <!-- Navbar -->
    <header class="bg-gcs-dark text-white sticky top-0 z-50 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="font-display text-3xl font-bold tracking-tighter text-gcs-yellow leading-none">
                    GCS
                    <span class="block text-[7px] tracking-widest text-white font-sans">GOLDEN COMBAT SPORT</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-gcs-yellow border-b-2 border-gcs-yellow pb-1' : 'text-gray-300 hover:text-white' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-gcs-yellow border-b-2 border-gcs-yellow pb-1' : 'text-gray-300 hover:text-white' }}">About Us</a>
                <a href="{{ route('program') }}" class="{{ request()->routeIs('program') ? 'text-gcs-yellow border-b-2 border-gcs-yellow pb-1' : 'text-gray-300 hover:text-white' }}">Program</a>
                <a href="{{ route('free-trial') }}" class="{{ request()->routeIs('free-trial') ? 'text-gcs-yellow border-b-2 border-gcs-yellow pb-1' : 'text-gray-300 hover:text-white' }}">Free Trial</a>
                <a href="{{ route('memberships') }}" class="{{ request()->routeIs('memberships') ? 'text-gcs-yellow border-b-2 border-gcs-yellow pb-1' : 'text-gray-300 hover:text-white' }}">Memberships</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-gcs-yellow border-b-2 border-gcs-yellow pb-1' : 'text-gray-300 hover:text-white' }}">Contact</a>
            </nav>

            <!-- CTA Buttons -->
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-xs text-gray-300 hover:text-gcs-yellow hidden sm:inline">Login Ortu</a>
                <a href="{{ route('register.form') }}" class="bg-gcs-yellow text-black font-semibold text-xs px-5 py-2.5 rounded-full hover:brightness-95 transition flex items-center gap-1.5">
                    Daftar Sekarang <span>↗</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gcs-dark text-white pt-16 pb-10 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-white/10">
            <div>
                <div class="font-display text-5xl font-bold text-gcs-yellow leading-none">GCS</div>
                <p class="text-xs text-gray-400 mt-3">Sekolah bela diri Silat.</p>
            </div>

            <div>
                <h4 class="text-gcs-yellow text-xs font-bold uppercase tracking-wider mb-4">Jelajahi</h4>
                <ul class="space-y-2 text-xs text-gray-300">
                    <li><a href="{{ route('home') }}" class="hover:text-gcs-yellow">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-gcs-yellow">About Us</a></li>
                    <li><a href="{{ route('program') }}" class="hover:text-gcs-yellow">Program</a></li>
                    <li><a href="{{ route('free-trial') }}" class="hover:text-gcs-yellow">Free Trial</a></li>
                    <li><a href="{{ route('memberships') }}" class="hover:text-gcs-yellow">Memberships</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-gcs-yellow">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-gcs-yellow text-xs font-bold uppercase tracking-wider mb-4">Hubungi Kami</h4>
                <ul class="space-y-2.5 text-xs text-gray-300">
                    <li>📍 Jl. Bintaro Raya No.16, RT.2/RW.10</li>
                    <li>📞 0818-0785-1183</li>
                    <li>✉️ isaacabdikadeviraldy@gmail.com</li>
                </ul>
            </div>

            <div>
                <h4 class="text-gcs-yellow text-xs font-bold uppercase tracking-wider mb-4">Tetap Terhubung</h4>
                <p class="text-xs text-gray-300 mb-3">@goldencombatsport.official_</p>
                <p class="text-xs text-gray-400 font-semibold">Jam latihan:</p>
                <p class="text-xs text-gray-300">Sabtu: 07.30 – 09.30 WIB</p>
                <p class="text-xs text-gray-300">Kamis: 16.00 – 18.00 WIB</p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 pt-6 text-[11px] text-gray-500">
            © {{ date('Y') }} Golden Combat Sports
        </div>
    </footer>

</body>
</html>