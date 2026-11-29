<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Orang Tua') — Golden Combat Sports</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FCFBE7; color: #111111; }
        .font-display { font-family: 'Oswald', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen flex">

    <!-- Sidebar Hitam -->
    <aside class="w-60 bg-[#0B0B0B] text-white flex flex-col justify-between p-6 shrink-0">
        <div>
            <a href="{{ route('home') }}" class="font-display text-lg font-bold tracking-wider uppercase text-[#F5EB18] block">
                GOLDEN COMBAT SPORTS
            </a>
            <span class="text-[10px] text-gray-500 uppercase tracking-widest block mt-1 mb-8">AREA ORANG TUA</span>

            <nav class="space-y-2 text-xs font-medium">
                <a href="{{ route('dashboard.index') }}"
                   class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard.index') ? 'text-[#F5EB18] border-l-2 border-[#F5EB18] bg-white/5 font-bold' : 'text-gray-300 hover:text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('dashboard.students') }}"
                   class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard.students*') ? 'text-[#F5EB18] border-l-2 border-[#F5EB18] bg-white/5 font-bold' : 'text-gray-300 hover:text-white' }}">
                    Data Anak
                </a>
                <a href="{{ route('dashboard.payments') }}"
                   class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard.payments') ? 'text-[#F5EB18] border-l-2 border-[#F5EB18] bg-white/5 font-bold' : 'text-gray-300 hover:text-white' }}">
                    Pembayaran
                </a>
                <a href="{{ route('dashboard.schedules') }}"
                   class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard.schedules') ? 'text-[#F5EB18] border-l-2 border-[#F5EB18] bg-white/5 font-bold' : 'text-gray-300 hover:text-white' }}">
                    Jadwal
                </a>
                <a href="{{ route('dashboard.invoices') }}"
                   class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard.invoices') ? 'text-[#F5EB18] border-l-2 border-[#F5EB18] bg-white/5 font-bold' : 'text-gray-300 hover:text-white' }}">
                    Invoice & Bukti
                </a>
                <a href="{{ route('dashboard.settings') }}"
                   class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard.settings') ? 'text-[#F5EB18] border-l-2 border-[#F5EB18] bg-white/5 font-bold' : 'text-gray-300 hover:text-white' }}">
                    Pengaturan
                </a>

                @if(auth()->user()?->role === 'admin')
                    <div class="pt-4 mt-4 border-t border-white/10">
                        <a href="{{ route('admin.dashboard') }}"
                           class="block px-3 py-2.5 rounded-lg bg-[#F5EB18] text-black font-bold text-center hover:brightness-95 transition">
                            ← Panel Admin Mitra
                        </a>
                    </div>
                @endif
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 text-xs text-gray-300 hover:text-[#F5EB18] flex items-center gap-2">
                <span>↪</span> Keluar
            </button>
        </form>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header Putih -->
        <header class="bg-white border-b border-gray-200 px-8 h-16 flex items-center justify-between">
            <h1 class="font-display text-2xl font-bold tracking-wide uppercase">@yield('page_title')</h1>
            <div class="flex items-center gap-3">
                <span class="text-[10px] border border-gray-300 px-3 py-1 rounded-full font-bold tracking-wider uppercase">
                    {{ auth()->user()?->role === 'admin' ? 'ADMIN (PREVIEW)' : 'ORANG TUA' }}
                </span>
                <div class="w-8 h-8 rounded-full bg-[#F5EB18] text-black flex items-center justify-center text-xs font-bold">👤</div>
                <span class="text-xs font-semibold text-gray-700">{{ auth()->user()?->name ?? 'Budi Santoso' }}</span>
            </div>
        </header>

        <main class="p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-xs font-medium">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-xs font-medium">
                    ✕ {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>