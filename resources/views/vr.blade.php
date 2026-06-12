@extends('layouts.app')
@section('title', 'VR 360°')

@section('styles')
<script src="https://aframe.io/releases/1.5.0/aframe.min.js"></script>
<style>
#vrContainer { position: relative; width: 100%; height: 520px; border-radius: 16px; overflow: hidden; border: 1px solid #1A3A1D; }
a-scene { width: 100%; height: 100%; }
.vr-overlay { position: absolute; bottom: 0; left: 0; right: 0; z-index: 10;
    background: linear-gradient(transparent, rgba(5,15,7,0.95));
    padding: 20px 20px 16px; pointer-events: none; }
.vr-overlay-top { position: absolute; top: 0; left: 0; right: 0; z-index: 10;
    background: linear-gradient(rgba(5,15,7,0.8), transparent);
    padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; }
.scene-btn { pointer-events: all; cursor: pointer; transition: all 0.2s; }
.scene-btn.active { background: #3ECF6A !important; color: #050F07 !important; }
.scene-btn:hover { opacity: 0.8; }
</style>
@endsection

@section('content')

<div class="mb-6">
    <span class="text-eco-green text-xs font-bold tracking-widest">VIRTUAL REALITY</span>
    <h2 class="text-3xl font-black text-white mt-1">VR 360° Deforestasi</h2>
    <p class="text-eco-muted text-sm mt-1">Drag mouse untuk desktop · Gerak kepala di HP · Klik 🥽 untuk Cardboard mode</p>
</div>

<!-- Tips -->
<div class="flex flex-wrap gap-3 mb-5">
    <div class="card px-4 py-2 flex items-center gap-2">
        <span>🖱️</span><span class="text-xs text-eco-muted">Drag untuk lihat 360°</span>
    </div>
    <div class="card px-4 py-2 flex items-center gap-2">
        <span>📱</span><span class="text-xs text-eco-muted">Gyroscope otomatis di HP</span>
    </div>
    <div class="card px-4 py-2 flex items-center gap-2">
        <span>🥽</span><span class="text-xs text-eco-muted">Klik VR icon untuk Cardboard</span>
    </div>
    <div class="card px-4 py-2 flex items-center gap-2">
        <span>⛶</span><span class="text-xs text-eco-muted">Klik fullscreen untuk immersive</span>
    </div>
</div>

<!-- VR Container -->
<div id="vrContainer" class="mb-6">

    <!-- Top overlay: judul scene + fullscreen -->
    <div class="vr-overlay-top">
        <div>
            <span id="sceneLabel" class="text-white font-bold text-sm">🌳 Hutan Kalimantan</span>
            <span class="text-eco-muted text-xs ml-2" id="sceneNum">1 / 4</span>
        </div>
        <button onclick="toggleFullscreen()" class="text-eco-green text-xs bg-black bg-opacity-50 px-3 py-1 rounded-lg">⛶ Fullscreen</button>
    </div>

    <!-- A-Frame Scene -->
    <a-scene
        id="aScene"
        embedded
        vr-mode-ui="enabled: true"
        loading-screen="backgroundColor: #050F07; dotsColor: #3ECF6A"
        renderer="antialias: true">

        <!-- Assets — foto 360° equirectangular -->
        <a-assets>
    <img id="scene1" src="{{ asset('vr-assets/scene1_hutan.jpg') }}" crossorigin="anonymous">
    <img id="scene2" src="{{ asset('vr-assets/scene2_deforestasi.jpg') }}" crossorigin="anonymous">
    <img id="scene3" src="{{ asset('vr-assets/scene3_kebakaran.jpg') }}" crossorigin="anonymous">
    <img id="scene4" src="{{ asset('vr-assets/scene4_restorasi.jpg') }}" crossorigin="anonymous">
</a-assets> 

        <!-- Sky sphere — foto 360° dibungkus ke sphere -->
        <a-sky id="vrSky" src="#scene1" rotation="0 -90 0"></a-sky>

        <!-- Kamera dengan look controls (mouse drag + gyroscope) -->
        <a-entity camera look-controls="magicWindowTrackingEnabled: true; reverseMouseDrag: false" position="0 0 0">
            <!-- Cursor untuk gaze interaction -->
            <a-entity cursor="fuse: false" raycaster="objects: .clickable"
                geometry="primitive: ring; radiusInner: 0.02; radiusOuter: 0.03"
                position="0 0 -1"
                material="color: #3ECF6A; shader: flat; opacity: 0.7">
            </a-entity>
        </a-entity>

        <!-- Lighting -->
        <a-light type="ambient" color="#FFFFFF" intensity="1"></a-light>

    </a-scene>

    <!-- Bottom overlay: info scene + navigasi -->
    <div class="vr-overlay">
        <div id="sceneInfo" class="mb-3">
            <p class="text-eco-green text-xs font-bold tracking-wider mb-1" id="overlayTitle">HUTAN KALIMANTAN</p>
            <p class="text-white text-sm font-semibold mb-1" id="overlaySubtitle">Habitat asli — sebelum deforestasi</p>
            <p class="text-eco-text text-xs leading-relaxed" id="overlayFact">Kalimantan adalah rumah bagi 15.000 spesies tumbuhan, termasuk 6.000 spesies yang tidak ditemukan di tempat lain di dunia.</p>
        </div>
        <div class="flex gap-2 pointer-events-all">
            <button onclick="prevScene()" class="scene-btn btn-ghost text-xs px-4 py-2">◄ Prev</button>
            <button onclick="nextScene()" class="scene-btn btn-primary text-xs px-4 py-2">Next ►</button>
        </div>
    </div>
</div>

<!-- Scene selector pills -->
<div class="flex flex-wrap gap-3 mb-8">
    @php
    $scenes = [
        ['id' => 0, 'icon' => '🌳', 'name' => 'Hutan Lebat', 'color' => 'text-eco-green'],
        ['id' => 1, 'icon' => '🪚', 'name' => 'Pembukaan Lahan', 'color' => 'text-amber-400'],
        ['id' => 2, 'icon' => '🔥', 'name' => 'Kebakaran', 'color' => 'text-red-400'],
        ['id' => 3, 'icon' => '🌱', 'name' => 'Restorasi', 'color' => 'text-blue-400'],
    ];
    @endphp
    @foreach($scenes as $s)
    <button onclick="goToScene({{ $s['id'] }})"
        id="pill-{{ $s['id'] }}"
        class="scene-btn card px-4 py-3 flex items-center gap-2 {{ $s['id'] == 0 ? 'active' : '' }}">
        <span>{{ $s['icon'] }}</span>
        <span class="text-sm font-medium {{ $s['color'] }}">{{ $s['name'] }}</span>
    </button>
    @endforeach
</div>

<!-- Info cara pakai -->
<div class="card p-6">
    <p class="text-eco-green text-xs font-bold tracking-widest mb-4">CARA PAKAI VR WEB</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <p class="text-white text-sm font-semibold mb-2">💻 Desktop / Laptop</p>
            <ul class="text-eco-muted text-xs space-y-1">
                <li>• Klik dan drag untuk lihat sekeliling</li>
                <li>• Scroll untuk zoom in/out</li>
                <li>• Klik ⛶ Fullscreen untuk immersive</li>
            </ul>
        </div>
        <div>
            <p class="text-white text-sm font-semibold mb-2">📱 HP Android / iOS</p>
            <ul class="text-eco-muted text-xs space-y-1">
                <li>• Gerakkan HP untuk head tracking otomatis</li>
                <li>• Klik ikon 🥽 di pojok kanan untuk Cardboard mode</li>
                <li>• Masukkan HP ke VR headset untuk full immersive</li>
            </ul>
        </div>
    </div>
    <div class="mt-4 p-3 rounded-xl" style="background:#152917;">
        <p class="text-eco-green text-xs font-bold mb-1">📸 Butuh Foto 360°?</p>
        <p class="text-eco-muted text-xs">Taruh foto equirectangular JPG di folder <code class="text-eco-green">public/vr/</code> dengan nama: scene1_hutan.jpg, scene2_deforestasi.jpg, scene3_kebakaran.jpg, scene4_restorasi.jpg</p>
    </div>
</div>

@endsection

@section('scripts')
<script>
var currentScene = 0;

var sceneData = [
    {
        src: '#scene1',
        label: '🌳 Hutan Kalimantan',
        title: 'HUTAN KALIMANTAN',
        subtitle: 'Habitat asli — sebelum deforestasi',
        fact: 'Kalimantan adalah rumah bagi 15.000 spesies tumbuhan, termasuk 6.000 spesies yang tidak ditemukan di tempat lain di dunia.'
    },
    {
        src: '#scene2',
        label: '🪚 Pembukaan Lahan',
        title: 'PEMBUKAAN LAHAN',
        subtitle: 'Alih fungsi hutan ke perkebunan sawit',
        fact: 'Sejak 1990, Kalimantan telah kehilangan lebih dari 30% tutupan hutannya. Pada 2025, 158.000 ha hilang hanya dalam setahun.'
    },
    {
        src: '#scene3',
        label: '🔥 Kebakaran Hutan',
        title: 'KEBAKARAN HUTAN',
        subtitle: 'Bencana yang memperparah deforestasi',
        fact: 'Kebakaran hutan 2015 di Kalimantan melepaskan lebih banyak karbon daripada seluruh aktivitas ekonomi Jerman dalam setahun.'
    },
    {
        src: '#scene4',
        label: '🌱 Reboisasi',
        title: 'REBOISASI & RESTORASI',
        subtitle: 'Harapan untuk pemulihan ekosistem',
        fact: 'Program restorasi gambut Indonesia menargetkan pemulihan 2 juta hektar. Hingga 2025, sudah 950.000 ha berhasil dipulihkan.'
    }
];

function goToScene(idx) {
    currentScene = idx;
    var sky = document.getElementById('vrSky');
    var d = sceneData[idx];

    // Fade effect
    sky.setAttribute('material', 'opacity', 0);
    setTimeout(function() {
        sky.setAttribute('src', d.src);
        sky.setAttribute('material', 'opacity', 1);
    }, 200);

    // Update overlay
    document.getElementById('sceneLabel').textContent = d.label;
    document.getElementById('sceneNum').textContent = (idx + 1) + ' / ' + sceneData.length;
    document.getElementById('overlayTitle').textContent = d.title;
    document.getElementById('overlaySubtitle').textContent = d.subtitle;
    document.getElementById('overlayFact').textContent = d.fact;

    // Update pills
    document.querySelectorAll('[id^="pill-"]').forEach(function(p, i) {
        p.classList.toggle('active', i === idx);
    });
}

function nextScene() {
    goToScene((currentScene + 1) % sceneData.length);
}

function prevScene() {
    goToScene((currentScene - 1 + sceneData.length) % sceneData.length);
}

function toggleFullscreen() {
    var container = document.getElementById('vrContainer');
    if (!document.fullscreenElement) {
        container.requestFullscreen();
    } else {
        document.exitFullscreen();
    }
}

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowRight') nextScene();
    if (e.key === 'ArrowLeft') prevScene();
});
</script>
@endsection