@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

<!-- Hero Section -->
<div class="text-center py-16">
    <span class="badge mb-6 inline-block">VIRTUAL REALITY EXPERIENCE</span>

    <h1 class="text-7xl font-black mb-4">
        <span class="text-white">Eco</span><span class="text-eco-green">VR</span>
    </h1>

    <p class="text-eco-muted text-lg mb-3">Deforestasi Hutan Kalimantan</p>
    <p class="text-eco-text text-sm max-w-xl mx-auto leading-relaxed mb-10">
        Aplikasi edukasi berbasis Virtual Reality 360° yang membawa kamu langsung ke jantung hutan Kalimantan —
        menyaksikan keindahan yang harus dijaga sekaligus dampak nyata deforestasi.
    </p>

    <div class="flex flex-wrap gap-4 justify-center">
        <a href="{{ route('dashboard') }}" class="btn-primary text-sm">📊 Lihat Dashboard</a>
        <a href="{{ route('ranger') }}" class="btn-ghost text-sm">🌿 Ranger AI</a>
    </div>
</div>

<!-- Alert 2025 -->
<div class="rounded-2xl border border-red-900 p-5 mb-8" style="background: #2A0808;">
    <p class="text-red-300 text-sm font-bold mb-1">🚨 DARURAT DEFORESTASI 2025</p>
    <p class="text-red-200 text-sm leading-relaxed">
        Laporan STADI 2025 Auriga Nusantara mencatat deforestasi Indonesia <strong>melonjak 66%</strong>
        menjadi <strong>433.751 ha</strong> — setara 6x luas Singapura. Kalimantan kembali jadi wilayah terparah.
    </p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
    <div class="card p-5 text-center">
        <div class="text-3xl font-black text-red-400">158K</div>
        <div class="text-eco-muted text-xs mt-1">Ha hilang di Kalimantan 2025</div>
    </div>
    <div class="card p-5 text-center">
        <div class="text-3xl font-black text-amber-400">66%</div>
        <div class="text-eco-muted text-xs mt-1">Lonjakan deforestasi 2025</div>
    </div>
    <div class="card p-5 text-center">
        <div class="text-3xl font-black text-eco-green">130M</div>
        <div class="text-eco-muted text-xs mt-1">Tahun usia hutan Kalimantan</div>
    </div>
    <div class="card p-5 text-center">
        <div class="text-3xl font-black text-blue-400">100K</div>
        <div class="text-eco-muted text-xs mt-1">Orangutan tersisa</div>
    </div>
</div>

<!-- 4 Scene VR -->
<div class="card p-6 mb-8">
    <p class="text-eco-green text-xs font-bold tracking-widest mb-5">4 SCENE VR 360°</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @php
        $scenes = [
            ['num' => '01', 'color' => 'text-eco-green', 'bg' => 'bg-green-950', 'title' => 'Hutan Kalimantan', 'desc' => 'Habitat asli yang lebat', 'tag' => 'Hijau', 'tagColor' => 'text-eco-green bg-green-950'],
            ['num' => '02', 'color' => 'text-amber-400', 'bg' => 'bg-amber-950', 'title' => 'Pembukaan Lahan', 'desc' => 'Alih fungsi perkebunan sawit', 'tag' => 'Kritis', 'tagColor' => 'text-amber-400 bg-amber-950'],
            ['num' => '03', 'color' => 'text-red-400', 'bg' => 'bg-red-950', 'title' => 'Kebakaran Hutan', 'desc' => 'Bencana yang memperparah', 'tag' => 'Bahaya', 'tagColor' => 'text-red-400 bg-red-950'],
            ['num' => '04', 'color' => 'text-blue-400', 'bg' => 'bg-blue-950', 'title' => 'Reboisasi', 'desc' => 'Harapan pemulihan ekosistem', 'tag' => 'Harapan', 'tagColor' => 'text-blue-400 bg-blue-950'],
        ];
        @endphp
        @foreach($scenes as $scene)
        <div class="flex items-center gap-4 rounded-xl p-4" style="background: #152917;">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm {{ $scene['color'] }} {{ $scene['bg'] }} flex-shrink-0">
                {{ $scene['num'] }}
            </div>
            <div class="flex-1">
                <div class="text-white font-semibold text-sm">{{ $scene['title'] }}</div>
                <div class="text-eco-muted text-xs">{{ $scene['desc'] }}</div>
            </div>
            <span class="text-xs px-2 py-1 rounded-lg {{ $scene['tagColor'] }}">{{ $scene['tag'] }}</span>
        </div>
        @endforeach
    </div>
</div>

<!-- Fitur Grid -->
<p class="text-eco-muted text-xs font-bold tracking-widest mb-4">FITUR EDUKASI</p>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
    <a href="{{ route('vr') }}" class="card p-5 text-center hover:border-eco-green transition-colors cursor-pointer">
        <div class="text-4xl mb-3">🥽</div>
        <div class="text-white font-semibold text-sm">VR 360°</div>
        <div class="text-eco-muted text-xs mt-1">4 Scene</div>
    </a>
    <a href="{{ route('ranger') }}" class="card p-5 text-center hover:border-eco-green transition-colors cursor-pointer">
        <div class="text-4xl mb-3">🌿</div>
        <div class="text-white font-semibold text-sm">Ranger AI</div>
        <div class="text-eco-muted text-xs mt-1">Chatbot Groq</div>
    </a>
    <a href="{{ route('dashboard') }}" class="card p-5 text-center hover:border-eco-green transition-colors cursor-pointer">
        <div class="text-4xl mb-3">📊</div>
        <div class="text-white font-semibold text-sm">Dashboard</div>
        <div class="text-eco-muted text-xs mt-1">Statistik 2026</div>
    </a>
    <a href="{{ route('map') }}" class="card p-5 text-center hover:border-eco-green transition-colors cursor-pointer">
        <div class="text-4xl mb-3">🗺️</div>
        <div class="text-white font-semibold text-sm">Peta</div>
        <div class="text-eco-muted text-xs mt-1">Deforestasi</div>
    </a>
    <a href="{{ route('about') }}" class="card p-5 text-center hover:border-eco-green transition-colors cursor-pointer">
        <div class="text-4xl mb-3">ℹ️</div>
        <div class="text-white font-semibold text-sm">Tentang</div>
        <div class="text-eco-muted text-xs mt-1">EcoVR</div>
    </a>
</div>

@endsection