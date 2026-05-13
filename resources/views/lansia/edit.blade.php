@extends('layouts.app')

@section('content')
{{-- Pindahkan CSS ke atas agar tidak ada flickering --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="bg-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-6">Edit Data Lansia: {{ $lansia->nama }}</h1>

        <form action="{{ route('lansia.update', $lansia->uuid) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- PETA --}}
            <div class="mt-6 border-t pt-4">
                <label class="block mb-2 font-bold text-gray-700 text-sm">Ubah Lokasi di Peta</label>
                <div class="flex gap-2 mb-2">
                    <input type="text" id="search-input" placeholder="Cari lokasi baru..." class="border p-2 w-full rounded shadow-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <button type="button" id="search-button" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded font-semibold transition">Cari</button>
                </div>
                <div id="map" class="w-full h-72 rounded border shadow-inner mb-2" style="z-index: 1;"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Input Fields --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $lansia->nama) }}" class="border p-2 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nik</label>
                    <input type="text" name="nik" value="{{ old('nik', $lansia->nik) }}" id="nik" class="border p-2 rounded w-full" maxlength="16" minlength="16" pattern="\d{16}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Umur</label>
                    <input type="number" name="umur" value="{{ old('umur', $lansia->umur) }}" class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $lansia->tanggal_lahir ? $lansia->tanggal_lahir->format('Y-m-d') : '') }}" class="border p-2 rounded w-full">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="border p-2 rounded w-full bg-white" required>
                        @foreach(['Dikonfirmasi', 'Menunggu Konfirmasi', 'Meninggal', 'Ditolak'] as $status)
                        <option value="{{ $status }}" {{ $lansia->status == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">RW</label>
                    <input type="text" name="rw" value="{{ old('rw', $lansia->rw) }}" class="border p-2 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">RT</label>
                    <input type="text" name="rt" value="{{ old('rt', $lansia->rt) }}" class="border p-2 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Desa</label>
                    <input type="text" name="desa" value="{{ old('desa', $lansia->desa) }}" class="border p-2 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan', $lansia->kecamatan) }}" class="border p-2 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kabupaten</label>
                    <input type="text" name="kabupaten" value="{{ old('kabupaten', $lansia->kabupaten) }}" class="border p-2 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Provinsi</label>
                    <input type="text" id="provinsi" name="provinsi" value="{{ old('provinsi', $lansia->provinsi) }}" class="border p-2 rounded w-full bg-gray-50" readonly required>
                </div>
                <div class="flex gap-2">
                    <div class="w-1/2">
                        <label class="block text-sm font-medium mb-1">Lat</label>
                        <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $lansia->latitude) }}" class="border p-2 rounded w-full bg-gray-50" readonly required>
                    </div>
                    <div class="w-1/2">
                        <label class="block text-sm font-medium mb-1">Lng</label>
                        <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $lansia->longitude) }}" class="border p-2 rounded w-full bg-gray-50" readonly required>
                    </div>
                </div>
            </div>

            <textarea id="alamat" name="alamat" class="border p-2 rounded w-full mt-4 bg-gray-50" readonly required>{{ old('alamat', $lansia->alamat) }}</textarea>
            <textarea name="note" placeholder="Catatan" class="border p-2 rounded w-full mt-2" required>{{ old('note', $lansia->note) }}</textarea>

            <div class="mt-4">
                <label class="block mb-1 font-medium">Foto (Kosongkan jika tidak ingin mengubah)</label>
                @if($lansia->foto)
                <img src="{{ asset('storage/' . $lansia->foto) }}" class="w-32 mb-2 rounded shadow border">
                @endif
                <input type="file" name="foto" class="border p-2 w-full rounded">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-bold">Update Data</button>
                <a href="{{ route('lansia.index') }}" class="mt-6 bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded font-bold text-center">Batal</a>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // PERBAIKAN: Gunakan tanda petik untuk membungkus nilai dari Blade guna menghindari error jika kosong/null
        const oldLat = parseFloat("{{ $lansia->latitude ?? -8.5833 }}");
        const oldLng = parseFloat("{{ $lansia->longitude ?? 116.1167 }}");

        // Inisialisasi Map
        const map = L.map('map').setView([oldLat, oldLng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Marker
        let marker = L.marker([oldLat, oldLng], {
            draggable: true
        }).addTo(map);

        function updateLocation(lat, lng) {
            document.getElementById('latitude').value = lat.toFixed(7);
            document.getElementById('longitude').value = lng.toFixed(7);

            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=id`)
                .then(res => res.json())
                .then(data => {
                    if (data.address) {
                        document.getElementById('alamat').value = data.display_name || "";
                        document.getElementById('provinsi').value = data.address.state || "";
                    }
                })
                .catch(err => console.error("Geocoding Error:", err));
        }

        function searchLocation() {
            const query = document.getElementById('search-input').value;
            if (query.length < 3) return alert("Ketik minimal 3 karakter.");

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${query}&countrycodes=id&limit=1&accept-language=id`)
                .then(res => res.json())
                .then(data => {
                    if (data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        map.setView([lat, lon], 16);
                        marker.setLatLng([lat, lon]);
                        updateLocation(lat, lon);
                    } else {
                        alert("Lokasi tidak ditemukan");
                    }
                });
        }

        document.getElementById('search-button').addEventListener('click', searchLocation);

        document.getElementById('search-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchLocation();
            }
        });

        marker.on('dragend', function() {
            let pos = marker.getLatLng();
            updateLocation(pos.lat, pos.lng);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateLocation(e.latlng.lat, e.latlng.lng);
        });

        // Paksa map untuk menyesuaikan ukuran setelah render
        setTimeout(() => {
            map.invalidateSize();
        }, 300);
    });
</script>
@endsection