<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EcoVR — @yield('title', 'Deforestasi Hutan Kalimantan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'eco-bg':     '#050F07',
                        'eco-card':   '#0F1F11',
                        'eco-border': '#1A3A1D',
                        'eco-green':  '#3ECF6A',
                        'eco-muted':  '#4A5C4B',
                        'eco-text':   '#D4E8D6',
                    }
                }
            }
        }
    </script>
    <style>
        body { background: #050F07; color: #D4E8D6; font-family: sans-serif; }
        .nav-link { transition: color 0.2s; }
        .nav-link:hover { color: #3ECF6A; }
        .nav-link.active { color: #3ECF6A; font-weight: 600; }
        .card { background: #0F1F11; border: 1px solid #1A3A1D; border-radius: 16px; }
        .btn-primary { background: #3ECF6A; color: #050F07; font-weight: 700; border-radius: 10px; padding: 12px 24px; transition: opacity 0.2s; }
        .btn-primary:hover { opacity: 0.85; }
        .btn-ghost { background: #0D2410; color: #3ECF6A; border: 1px solid #1A3A1D; border-radius: 10px; padding: 10px 20px; transition: background 0.2s; }
        .btn-ghost:hover { background: #152917; }
        .badge { background: #0D2410; color: #3ECF6A; border: 1px solid #1F4D23; border-radius: 20px; padding: 4px 12px; font-size: 10px; font-weight: 700; letter-spacing: 1px; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #0F1F11; }
        ::-webkit-scrollbar-thumb { background: #1A3A1D; border-radius: 2px; }
    </style>
    @yield('styles')
</head>
<body class="min-h-screen">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 border-b border-eco-border" style="background: rgba(5,15,7,0.95); backdrop-filter: blur(10px);">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="text-2xl">🌿</span>
                <span class="font-bold text-xl"><span class="text-white">Eco</span><span class="text-eco-green">VR</span></span>
            </a>

            <!-- Desktop nav -->
            <div class="hidden md:flex items-center gap-6 text-sm text-eco-muted">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('map') }}" class="nav-link {{ request()->routeIs('map') ? 'active' : '' }}">Peta</a>
                <a href="{{ route('vr') }}" class="nav-link {{ request()->routeIs('vr') ? 'active' : '' }}">VR 360°</a>
                <a href="{{ route('ranger') }}" class="nav-link {{ request()->routeIs('ranger') ? 'active' : '' }}">Ranger AI</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
            </div>

            <!-- Mobile hamburger -->
            <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden text-eco-muted">
                ☰
            </button>
        </div>

        <!-- Mobile menu -->
        <div id="mobileMenu" class="hidden md:hidden px-4 pb-3 flex flex-col gap-3 text-sm text-eco-muted border-t border-eco-border pt-3">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">🏠 Beranda</a>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
            <a href="{{ route('map') }}" class="nav-link {{ request()->routeIs('map') ? 'active' : '' }}">🗺️ Peta</a>
            <a href="{{ route('vr') }}" class="nav-link {{ request()->routeIs('vr') ? 'active' : '' }}">🥽 VR 360°</a>
            <a href="{{ route('ranger') }}" class="nav-link {{ request()->routeIs('ranger') ? 'active' : '' }}">🌿 Ranger AI</a>
            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">ℹ️ Tentang</a>
        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-eco-border mt-16 py-8 text-center text-eco-muted text-xs">
        <p>🌿 EcoVR 2026 — Edukasi Deforestasi Hutan Kalimantan</p>
        <p class="mt-1">Data: Auriga Nusantara STADI 2025 · KLHK · Global Forest Watch · IUCN</p>
    </footer>

    @yield('scripts')
</body>
</html>