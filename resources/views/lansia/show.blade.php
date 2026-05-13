@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📄 Detail Lansia</h1>

        <a href="{{ route('lansia.index') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow">
            ← Kembali
        </a>
    </div>

    {{-- CARD --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- FOTO --}}
            <div class="flex flex-col items-center">
                <p class="text-sm text-gray-500 mb-2">Foto</p>

                @if($lansia->foto)
                <img src="{{ asset('storage/' . $lansia->foto) }}"
                    class="w-48 h-48 object-cover rounded-lg shadow border">
                @else
                <div class="w-48 h-48 flex items-center justify-center bg-gray-200 rounded-lg">
                    <span class="text-gray-500">Tidak ada foto</span>
                </div>
                @endif
            </div>

            {{-- DATA --}}
            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <p class="text-sm text-gray-500">Nama</p>
                    <p class="font-semibold">{{ $lansia->nama ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">NIK</p>
                    <p class="font-semibold">{{ $lansia->nik ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Umur</p>
                    <p class="font-semibold">{{ $lansia->umur ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tanggal Lahir</p>
                    <p class="font-semibold">
                        {{ $lansia->tanggal_lahir ? \Carbon\Carbon::parse($lansia->tanggal_lahir)->format('m-d-Y') : '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="font-semibold">{{ $lansia->status ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">RT / RW</p>
                    <p class="font-semibold">{{ $lansia->rt ?? '-' }} / {{ $lansia->rw ?? '-' }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Alamat</p>
                    <p class="font-semibold">{{ $lansia->alamat ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Desa</p>
                    <p class="font-semibold">{{ $lansia->desa ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kecamatan</p>
                    <p class="font-semibold">{{ $lansia->kecamatan ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kabupaten</p>
                    <p class="font-semibold">{{ $lansia->kabupaten ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Provinsi</p>
                    <p class="font-semibold">{{ $lansia->provinsi ?? '-' }}</p>
                </div>

            </div>
        </div>
    </div>

    {{-- MAP --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold mb-4">📍 Lokasi Lansia</h2>

        @if($lansia->latitude && $lansia->longitude)
        <div id="map" class="h-[400px] rounded-lg"></div>
        @else
        <p class="text-gray-500">Lokasi belum tersedia</p>
        @endif
    </div>

</div>

{{-- LEAFLET --}}
@if($lansia->latitude && $lansia->longitude)
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([{{$lansia->latitude}},{{$lansia->longitude}}], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
    L.marker([{{$lansia->latitude}},{{$lansia->longitude}}]).addTo(map).bindPopup("<b>{{ $lansia->nama }}</b><br>{{ $lansia->alamat ?? '-' }}").openPopup();
</script>
@endif

@endsection