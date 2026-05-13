@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        
        <div class="bg-white rounded-lg shadow-sm p-4 flex items-center border-l-8 border-green-500">
            <div class="p-3 bg-green-500 rounded text-white mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $dikonfirmasi }}</p>
                <p class="text-blue-500 text-sm font-medium">Dikonfirmasi</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-4 flex items-center border-l-8 border-blue-500">
            <div class="p-3 bg-blue-500 rounded text-white mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $menunggu }}</p>
                <p class="text-blue-500 text-sm font-medium">Menunggu Konfirmasi</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-4 flex items-center border-l-8 border-red-500">
            <div class="p-3 bg-red-500 rounded text-white mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $ditolak }}</p>
                <p class="text-blue-500 text-sm font-medium">Ditolak</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-4 flex items-center border-l-8 border-yellow-500">
            <div class="p-3 bg-yellow-500 rounded text-white mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $meninggal }}</p>
                <p class="text-blue-500 text-sm font-medium">Meninggal</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
        <div id="map" class="w-full h-[500px] rounded-md z-0"></div>
    </div>

</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Inisialisasi Map (Sama seperti kode Anda sebelumnya)
    var map = L.map('map').setView([-8.5833, 116.1167], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const lansias = @json($lansias);
    const bounds = [];

    lansias.forEach(l => {
        if (l.latitude && l.longitude) {
            L.marker([l.latitude, l.longitude])
                .addTo(map)
                .bindPopup(`<b>${l.nama}</b><br>Status: ${l.status}`);
            bounds.push([l.latitude, l.longitude]);
        }
    });

    if (bounds.length > 0) map.fitBounds(bounds);
</script>
@endsection