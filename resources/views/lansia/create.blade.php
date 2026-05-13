@extends('layouts.app')

@section('content')
{{-- CSS di atas untuk mencegah flickering pada peta --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="bg-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-6">Tambah Data Lansia</h1>

        <form action="{{ route('lansia.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- PETA (Diletakkan di atas seperti form edit) --}}
            <div class="mt-6 border-t pt-4 mb-6">
                <label class="block mb-2 font-bold text-gray-700 text-sm">Cari & Pilih Lokasi di Peta</label>
                <div class="flex gap-2 mb-2">
                    <input type="text" id="search-input" placeholder="Cari desa, jalan, atau lokasi..." class="border p-2 w-full rounded shadow-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <button type="button" id="search-button" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded font-semibold transition">Cari</button>
                </div>
                <div id="map" class="w-full h-72 rounded border shadow-inner mb-2" style="z-index: 1;"></div>
                <p class="text-xs text-gray-500">*Gunakan kolom pencarian atau klik peta untuk menentukan lokasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama Lengkap" class="border p-2 rounded w-full" required>
                </div>

                {{-- NIK --}}
                <div>
                    <label class="block text-sm font-medium mb-1">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" id="nik" placeholder="NIK (16 Digit)"
                        class="border p-2 rounded w-full" maxlength="16" minlength="16" pattern="\d{16}"
                        inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                </div>

                {{-- Umur --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Umur</label>
                    <input type="number" name="umur" value="{{ old('umur') }}" placeholder="Umur" class="border p-2 rounded w-full" required>
                </div>

                {{-- Tanggal Lahir --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="border p-2 rounded w-full" required>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select name="status" class="border p-2 rounded w-full bg-white" required>
                        <option value="" disabled selected>Pilih Status</option>
                        @role('admin')
                        @foreach(['Dikonfirmasi', 'Meninggal', 'Ditolak'] as $st)
                        <option value="{{ $st }}" {{ old('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                        @endrole
                        <option value="Menunggu Konfirmasi"> Menunggu Konfirmasi</option>
                    </select>
                </div>

                {{-- RW --}}
                <div>
                    <label class="block text-sm font-medium mb-1">RW</label>
                    <input type="text" name="rw" value="{{ old('rw') }}" placeholder="RW" class="border p-2 rounded w-full" required>
                </div>

                {{-- RT --}}
                <div>
                    <label class="block text-sm font-medium mb-1">RT</label>
                    <input type="text" name="rt" value="{{ old('rt') }}" placeholder="RT" class="border p-2 rounded w-full" required>
                </div>

                {{-- Desa --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Desa</label>
                    <input type="text" name="desa" value="{{ old('desa') }}" placeholder="Desa" class="border p-2 rounded w-full" required>
                </div>

                {{-- Kecamatan --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" placeholder="Kecamatan" class="border p-2 rounded w-full" required>
                </div>

                {{-- Kabupaten --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Kabupaten</label>
                    <input type="text" name="kabupaten" value="{{ old('kabupaten') }}" placeholder="Kabupaten" class="border p-2 rounded w-full" required>
                </div>

                {{-- Provinsi --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Provinsi</label>
                    <input type="text" id="provinsi" name="provinsi" value="{{ old('provinsi') }}" placeholder="Provinsi" class="border p-2 rounded w-full bg-gray-50" readonly required>
                </div>

                {{-- Latitude & Longitude --}}
                <div class="flex gap-2">
                    <div class="w-1/2">
                        <label class="block text-sm font-medium mb-1">Latitude</label>
                        <input type="text" id="latitude" name="latitude" value="{{ old('latitude') }}" placeholder="Lat" class="border p-2 rounded w-full bg-gray-50" readonly required>
                    </div>
                    <div class="w-1/2">
                        <label class="block text-sm font-medium mb-1">Longitude</label>
                        <input type="text" id="longitude" name="longitude" value="{{ old('longitude') }}" placeholder="Lng" class="border p-2 rounded w-full bg-gray-50" readonly required>
                    </div>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="mt-4">
                <label class="block text-sm font-medium mb-1">Alamat Lengkap (Otomatis)</label>
                <textarea id="alamat" name="alamat" placeholder="Alamat akan terisi otomatis dari peta" class="border p-2 rounded w-full bg-gray-50" readonly required>{{ old('alamat') }}</textarea>
            </div>

            {{-- Catatan --}}
            <div class="mt-2">
                <label class="block text-sm font-medium mb-1">Catatan</label>
                <textarea name="note" placeholder="Tambahkan catatan jika diperlukan" class="border p-2 rounded w-full" required>{{ old('note') }}</textarea>
            </div>

            {{-- Foto --}}
            <div class="mt-4">
                <label class="block mb-1 text-sm font-medium">Foto Lansia</label>
                <input type="file" name="foto" class="border p-2 w-full rounded" required>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex gap-2 mt-6">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-bold">
                    Simpan Data
                </button>
                <a href="{{ route('lansia.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded font-bold text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const defLat = -8.5833;
        const defLng = 116.1167;

        const map = L.map('map').setView([defLat, defLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([defLat, defLng], {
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
            if (query.length < 3) return alert("Ketik minimal 3 karakter untuk mencari.");

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${query}&countrycodes=id&limit=1&accept-language=id`)
                .then(res => res.json())
                .then(data => {
                    if (data.length > 0) {
                        const item = data[0];
                        const lat = parseFloat(item.lat);
                        const lon = parseFloat(item.lon);
                        map.setView([lat, lon], 16);
                        marker.setLatLng([lat, lon]);
                        updateLocation(lat, lon);
                    } else {
                        alert("Lokasi tidak ditemukan.");
                    }
                })
                .catch(err => console.error("Search Error:", err));
        }

        document.getElementById('search-button').addEventListener('click', searchLocation);
        document.getElementById('search-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchLocation();
            }
        });

        // Set lokasi awal saat load
        updateLocation(defLat, defLng);

        marker.on('dragend', function() {
            let pos = marker.getLatLng();
            updateLocation(pos.lat, pos.lng);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateLocation(e.latlng.lat, e.latlng.lng);
        });

        // Pastikan ukuran peta benar jika dirender dalam layout kompleks
        setTimeout(() => {
            map.invalidateSize();
        }, 400);
    });
</script>
@endsection