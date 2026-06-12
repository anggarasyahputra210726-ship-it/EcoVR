@extends('layouts.app')
@section('title', 'Dashboard Statistik')

@section('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endsection

@section('content')

<div class="mb-8">
    <span class="text-eco-green text-xs font-bold tracking-widest">DASHBOARD</span>
    <h2 class="text-3xl font-black text-white mt-1">Statistik Deforestasi</h2>
    <p class="text-eco-muted text-sm mt-1">Data Kalimantan 1990–2025 · Sumber: Auriga Nusantara, KLHK, Global Forest Watch</p>
</div>

<!-- Alert -->
<div class="rounded-2xl border border-red-900 p-5 mb-8" style="background: #2A0808;">
    <p class="text-red-300 text-sm font-bold mb-1">⚠️ Update terbaru: STADI 2025 — Dirilis 31 Maret 2026</p>
    <p class="text-red-200 text-sm">Deforestasi Indonesia melonjak <strong>66%</strong> menjadi <strong>433.751 ha</strong>. Kalimantan menyumbang 36% dari total nasional.</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
    <div class="card p-5"><div class="text-2xl font-black text-red-400">158K</div><div class="text-eco-muted text-xs mt-1">Ha hilang di Kalimantan 2025 (↑22%)</div></div>
    <div class="card p-5"><div class="text-2xl font-black text-red-400">36%</div><div class="text-eco-muted text-xs mt-1">Porsi Kalimantan dari total nasional</div></div>
    <div class="card p-5"><div class="text-2xl font-black text-amber-400">56.9K</div><div class="text-eco-muted text-xs mt-1">Ha hilang di Kalteng — terparah 2025</div></div>
    <div class="card p-5"><div class="text-2xl font-black text-amber-400">19.2K</div><div class="text-eco-muted text-xs mt-1">Ha hilang di Berau — kabupaten terparah</div></div>
    <div class="card p-5"><div class="text-2xl font-black text-red-400">71%</div><div class="text-eco-muted text-xs mt-1">Deforestasi di kawasan hutan negara</div></div>
    <div class="card p-5"><div class="text-2xl font-black text-eco-green">950K</div><div class="text-eco-muted text-xs mt-1">Ha gambut berhasil direstorasi</div></div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Line chart -->
    <div class="card p-6">
        <p class="text-eco-green text-xs font-bold tracking-widest mb-1">TUTUPAN HUTAN</p>
        <p class="text-eco-muted text-xs mb-4">Penurunan luas hutan Kalimantan 1990–2025 (juta ha)</p>
        <canvas id="chartHutan" height="200"></canvas>
    </div>

    <!-- Bar chart -->
    <div class="card p-6">
        <p class="text-eco-green text-xs font-bold tracking-widest mb-1">DEFORESTASI TAHUNAN</p>
        <p class="text-eco-muted text-xs mb-4">Laju deforestasi Kalimantan 2019–2025 (ribu ha)</p>
        <canvas id="chartTahunan" height="200"></canvas>
    </div>
</div>

<!-- Doughnut + Progress -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Doughnut -->
    <div class="card p-6">
        <p class="text-eco-green text-xs font-bold tracking-widest mb-1">PENYEBAB DEFORESTASI</p>
        <p class="text-eco-muted text-xs mb-4">Distribusi berdasarkan jenis konsesi 2025</p>
        <canvas id="chartPenyebab" height="220"></canvas>
    </div>

    <!-- Status satwa -->
    <div class="card p-6">
        <p class="text-eco-green text-xs font-bold tracking-widest mb-4">STATUS SATWA ENDEMIK</p>
        @php
        $satwa = [
            ['name' => 'Orangutan Kalimantan', 'pct' => 40, 'label' => '↓60% sejak 1950', 'color' => '#EF4444'],
            ['name' => 'Gajah Borneo', 'pct' => 30, 'label' => '↓70% sejak 1950', 'color' => '#EF4444'],
            ['name' => 'Bekantan', 'pct' => 55, 'label' => '↓45% sejak 2000', 'color' => '#F59E0B'],
            ['name' => 'Macan Dahan Borneo', 'pct' => 70, 'label' => '↓30% sejak 2000', 'color' => '#F59E0B'],
            ['name' => 'Burung Enggang', 'pct' => 75, 'label' => 'Relatif stabil', 'color' => '#3ECF6A'],
        ];
        @endphp
        @foreach($satwa as $s)
        <div class="mb-4">
            <div class="flex justify-between text-xs mb-1">
                <span class="text-eco-text">{{ $s['name'] }}</span>
                <span style="color: {{ $s['color'] }}">{{ $s['label'] }}</span>
            </div>
            <div class="rounded-full h-1.5" style="background: #1A3A1D;">
                <div class="h-1.5 rounded-full" style="width: {{ $s['pct'] }}%; background: {{ $s['color'] }};"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Top kabupaten -->
<div class="card p-6 mb-8">
    <p class="text-eco-green text-xs font-bold tracking-widest mb-4">TOP 5 KABUPATEN TERPARAH 2025</p>
    @php
    $kabupaten = [
        ['name' => 'Berau, Kaltim', 'val' => '19.163 ha', 'color' => 'text-red-400'],
        ['name' => 'Kutai Timur, Kaltim', 'val' => '12.781 ha', 'color' => 'text-red-400'],
        ['name' => 'Kapuas, Kalteng', 'val' => '11.850 ha', 'color' => 'text-red-400'],
        ['name' => 'Kapuas Hulu, Kalbar', 'val' => '9.393 ha', 'color' => 'text-amber-400'],
        ['name' => 'Katingan, Kalteng', 'val' => '8.934 ha', 'color' => 'text-amber-400'],
    ];
    @endphp
    @foreach($kabupaten as $k)
    <div class="flex justify-between items-center py-3 border-b border-eco-border last:border-0">
        <span class="text-eco-text text-sm">{{ $k['name'] }}</span>
        <span class="font-bold text-sm {{ $k['color'] }}">{{ $k['val'] }}</span>
    </div>
    @endforeach
</div>

<p class="text-center text-eco-muted text-xs">© EcoVR 2026 · Data: Auriga Nusantara STADI 2025, KLHK, Global Forest Watch, IUCN Red List, BRGM</p>

@endsection

@section('scripts')
<script>
Chart.defaults.color = '#4A5C4B';
Chart.defaults.borderColor = '#1A3A1D';

new Chart(document.getElementById('chartHutan'), {
    type: 'line',
    data: {
        labels: ['1990','1995','2000','2005','2010','2015','2020','2022','2024','2025'],
        datasets: [{
            label: 'Tutupan Hutan (juta ha)',
            data: [40.8,38.2,34.5,30.1,26.8,23.4,21.2,20.1,19.3,18.7],
            borderColor: '#3ECF6A', backgroundColor: 'rgba(62,207,106,0.08)',
            fill: true, tension: 0.4, pointBackgroundColor: '#3ECF6A', pointRadius: 4
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } },
        scales: { x: { grid: { color: '#1A3A1D' } }, y: { grid: { color: '#1A3A1D' }, min: 15, max: 45 } } }
});

new Chart(document.getElementById('chartTahunan'), {
    type: 'bar',
    data: {
        labels: ['2019','2020','2021','2022','2023','2024','2025'],
        datasets: [{
            label: 'Deforestasi (ribu ha)',
            data: [98,110,104,95,112,130,158],
            backgroundColor: ['#F59E0B','#F59E0B','#F59E0B','#F59E0B','#EF4444','#EF4444','#EF4444'],
            borderRadius: 6
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } },
        scales: { x: { grid: { color: '#1A3A1D' } }, y: { grid: { color: '#1A3A1D' } } } }
});

new Chart(document.getElementById('chartPenyebab'), {
    type: 'doughnut',
    data: {
        labels: ['Konsesi Kehutanan','Pertambangan','Perkebunan Sawit','Ketahanan Pangan','Lainnya'],
        datasets: [{
            data: [26,10,9,18,37],
            backgroundColor: ['#EF4444','#8B5CF6','#F59E0B','#F97316','#3ECF6A'],
            borderColor: '#050F07', borderWidth: 2
        }]
    },
    options: { responsive: true, cutout: '65%',
        plugins: { legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } } } }
});
</script>
@endsection
