@extends('layouts.app')
@section('title', 'Tentang EcoVR')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="text-center py-10">
        <div class="text-6xl mb-4">🌿</div>
        <h2 class="text-4xl font-black text-white">EcoVR</h2>
        <p class="text-eco-green mt-1">Deforestasi Hutan Kalimantan</p>
        <p class="text-eco-muted text-sm mt-2">Versi 1.0 · 2026</p>
    </div>

    <!-- Tentang app -->
    <div class="card p-6 mb-6">
        <p class="text-eco-green text-xs font-bold tracking-widest mb-3">APA ITU ECOVR?</p>
        <p class="text-eco-text text-sm leading-relaxed">
            EcoVR adalah aplikasi edukasi lingkungan hidup berbasis teknologi Virtual Reality 360° yang
            dirancang untuk meningkatkan kesadaran masyarakat tentang krisis deforestasi di hutan Kalimantan.
            Melalui pengalaman immersive, pengguna dapat merasakan langsung keindahan hutan yang harus dijaga
            sekaligus menyaksikan dampak nyata dari deforestasi.
        </p>
    </div>

    <!-- Fitur -->
    <div class="card p-6 mb-6">
        <p class="text-eco-green text-xs font-bold tracking-widest mb-4">FITUR APLIKASI</p>
        @php
        $features = [
            ['icon' => '🥽', 'name' => 'VR 360°', 'desc' => '4 scene virtual reality immersive bertema deforestasi'],
            ['icon' => '🌧', 'name' => 'Cuaca Dinamis', 'desc' => 'Efek hujan, badai, kabut asap real-time di OpenGL ES'],
            ['icon' => '🔊', 'name' => 'Narasi Audio', 'desc' => 'Text-to-speech otomatis per scene berbasis Android TTS'],
            ['icon' => '🗺️', 'name' => 'Peta Interaktif', 'desc' => '16 marker titik deforestasi real di Kalimantan'],
            ['icon' => '📊', 'name' => 'Dashboard', 'desc' => 'Statistik deforestasi 2026 dengan data Auriga Nusantara'],
            ['icon' => '🌿', 'name' => 'Ranger AI', 'desc' => 'Chatbot AI berbasis Groq Llama 3 khusus lingkungan'],
        ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($features as $f)
            <div class="flex gap-3 items-start">
                <span class="text-2xl">{{ $f['icon'] }}</span>
                <div>
                    <div class="text-white font-semibold text-sm">{{ $f['name'] }}</div>
                    <div class="text-eco-muted text-xs mt-0.5">{{ $f['desc'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Data sources -->
    <div class="card p-6 mb-6">
        <p class="text-eco-green text-xs font-bold tracking-widest mb-4">SUMBER DATA</p>
        @php
        $sources = [
            'Auriga Nusantara — STADI 2025 (dirilis 31 Maret 2026)',
            'Kementerian Lingkungan Hidup dan Kehutanan (KLHK)',
            'Global Forest Watch — globalforestwatch.org',
            'IUCN Red List of Threatened Species',
            'Badan Restorasi Gambut dan Mangrove (BRGM)',
            'NASA GIBS — Satellite Imagery',
        ];
        @endphp
        @foreach($sources as $s)
        <div class="flex gap-2 items-center py-2 border-b border-eco-border last:border-0">
            <span class="text-eco-green text-xs">✓</span>
            <span class="text-eco-text text-sm">{{ $s }}</span>
        </div>
        @endforeach
    </div>

    <!-- Tech stack -->
    <div class="card p-6 mb-6">
        <p class="text-eco-green text-xs font-bold tracking-widest mb-4">TEKNOLOGI</p>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            @php
            $tech = [
                ['name' => 'Android Studio', 'sub' => 'Panda 2025.3.1'],
                ['name' => 'OpenGL ES 2.0', 'sub' => 'VR Rendering'],
                ['name' => 'Groq API', 'sub' => 'Llama 3.3 70B'],
                ['name' => 'Leaflet.js', 'sub' => 'Interactive Map'],
                ['name' => 'Chart.js', 'sub' => 'Data Visualization'],
                ['name' => 'Laravel', 'sub' => 'Web Version'],
            ];
            @endphp
            @foreach($tech as $t)
            <div class="rounded-xl p-3 text-center" style="background:#152917;">
                <div class="text-white font-semibold text-sm">{{ $t['name'] }}</div>
                <div class="text-eco-muted text-xs mt-0.5">{{ $t['sub'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <p class="text-center text-eco-muted text-xs">© EcoVR 2026 · Dibuat untuk edukasi lingkungan hidup</p>
</div>

@endsection
