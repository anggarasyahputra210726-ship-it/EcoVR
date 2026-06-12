@extends('layouts.app')
@section('title', 'Peta Deforestasi')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
#map { height: 500px; border-radius: 16px; border: 1px solid #1A3A1D; }
.leaflet-popup-content-wrapper { background: #0F1F11; border: 1px solid #1A3A1D; color: #D4E8D6; border-radius: 12px; }
.leaflet-popup-tip { background: #0F1F11; }
</style>
@endsection

@section('content')

<div class="mb-6">
    <span class="text-eco-green text-xs font-bold tracking-widest">PETA INTERAKTIF</span>
    <h2 class="text-3xl font-black text-white mt-1">Deforestasi Kalimantan</h2>
    <p class="text-eco-muted text-sm mt-1">Tap marker untuk detail lokasi · Data: Global Forest Watch 2025</p>
</div>

<!-- Stats -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="card p-4 text-center">
        <div class="text-xl font-black text-red-400">684K</div>
        <div class="text-eco-muted text-xs">Ha hilang/tahun</div>
    </div>
    <div class="card p-4 text-center">
        <div class="text-xl font-black text-eco-green">30%</div>
        <div class="text-eco-muted text-xs">Hutan tersisa</div>
    </div>
    <div class="card p-4 text-center">
        <div class="text-xl font-black text-amber-400">1.500</div>
        <div class="text-eco-muted text-xs">Gajah Borneo</div>
    </div>
</div>

<!-- Map -->
<div id="map" class="mb-6"></div>

<!-- Legend -->
<div class="card p-5">
    <p class="text-eco-green text-xs font-bold tracking-widest mb-4">LEGENDA</p>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-red-500"></div><span class="text-xs text-eco-text">Deforestasi kritis</span></div>
        <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-amber-400"></div><span class="text-xs text-eco-text">Area terdampak</span></div>
        <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-eco-green"></div><span class="text-xs text-eco-text">Area restorasi</span></div>
        <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-blue-400"></div><span class="text-xs text-eco-text">Taman nasional</span></div>
    </div>
</div>

@endsection

@section('scripts')
<script>
var map = L.map('map').setView([0.5, 114.0], 5);

L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
    attribution: '© OpenStreetMap © CARTO', maxZoom: 14
}).addTo(map);

function makeIcon(color) {
    return L.divIcon({
        html: '<div style="width:14px;height:14px;border-radius:50%;background:'+color+';border:2px solid rgba(255,255,255,0.3);box-shadow:0 0 8px '+color+'"></div>',
        className: '', iconSize: [14,14], iconAnchor: [7,7]
    });
}

var critical = [
    [1.2,110.5,'Kapuas Hulu','Kehilangan 45.000 ha sejak 2010. Pembukaan lahan gambut untuk perkebunan.'],
    [0.5,111.8,'Sintang','Pembukaan lahan gambut untuk perkebunan. Kebakaran berulang tiap musim kering.'],
    [-1.3,113.9,'Palangkaraya','Pusat kebakaran gambut 2015. Emisi karbon setara aktivitas Jerman setahun.'],
    [-2.1,115.2,'Barito Selatan','Penebangan liar masif. Hutan primer tersisa hanya 12%.'],
    [1.8,116.2,'Berau','Kabupaten terparah Indonesia 2025 — 19.163 ha hilang.'],
    [-0.8,117.1,'Kutai Timur','Koridor orangutan terputus akibat jalan tambang.']
];

var restoration = [
    [-2.5,112.8,'TN Sebangau','Restorasi gambut aktif. 568.700 ha dilindungi penuh.'],
    [1.6,117.5,'TN Kayan Mentarang','Hutan primer terluas tersisa di Kalimantan. 1,36 juta ha.'],
    [0.2,111.2,'Kawasan Restorasi Kapuas','Program penanaman 500.000 pohon oleh komunitas adat Dayak.']
];

var national = [
    [-2.9,111.9,'TN Tanjung Puting','Pusat rehabilitasi orangutan.'],
    [1.0,114.8,'TN Bukit Baka','Hutan pegunungan pristine. Habitat macan dahan.'],
    [-0.5,116.5,'TN Kutai','Terancam tambang batubara ilegal.']
];

critical.forEach(function(d) {
    L.marker([d[0],d[1]], {icon: makeIcon('#EF4444')}).addTo(map)
     .bindPopup('<b style="color:#EF4444">'+d[2]+'</b><br><small>'+d[3]+'</small>');
});

restoration.forEach(function(d) {
    L.marker([d[0],d[1]], {icon: makeIcon('#3ECF6A')}).addTo(map)
     .bindPopup('<b style="color:#3ECF6A">'+d[2]+'</b><br><small>'+d[3]+'</small>');
});

national.forEach(function(d) {
    L.marker([d[0],d[1]], {icon: makeIcon('#3B82F6')}).addTo(map)
     .bindPopup('<b style="color:#3B82F6">'+d[2]+'</b><br><small>'+d[3]+'</small>');
});

L.polygon([
    [7.0,108.8],[7.0,119.5],[4.2,119.0],[2.0,118.5],
    [0.0,119.0],[-1.5,116.5],[-4.2,116.0],[-4.2,108.0],
    [1.0,108.0],[4.0,108.5],[7.0,108.8]
], {color:'#3ECF6A', weight:1.5, opacity:0.4, fillColor:'#3ECF6A', fillOpacity:0.04}).addTo(map);
</script>
@endsection
