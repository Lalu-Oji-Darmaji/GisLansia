@extends('layouts.app')

@section('content')
<div class="bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto space-y-6">

        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
            <div id="map" class="h-[300px] w-full"></div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <div class="flex gap-2 w-full md:w-auto">
                    {{-- INPUT SEARCH DENGAN ID UNTUK JS --}}
                    <input type="text" id="searchInput" placeholder="Cari Nama atau NIK..."
                        class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 w-full md:w-64">
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('lansia.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                        + Tambah
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
  
                <table class="w-full text-[11px] md:text-xs text-left border-collapse" id="lansiaTable">
                    <thead class="text-gray-500 font-bold border-b border-gray-200 uppercase tracking-wider">
                        <tr>
                            <th class="pb-3 pr-2">Nama <span class="opacity-50">↕</span></th>
                            <th class="pb-3 px-2">NIK</th>
                            <th class="pb-3 px-2">Tgl Lahir</th>
                            <th class="pb-3 px-2">Umur</th>
                            <th class="pb-3 px-2 text-center">Kordinat</th>
                            <th class="pb-3 px-2">Tgl Pendataan</th>
                            <th class="pb-3 px-2">Pendata</th>
                            <th class="pb-3 px-2">Status</th>
                            <th class="pb-3 pl-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($lansias as $lansia)
                        <tr class="hover:bg-gray-50 lansia-row">
                            <td class="py-3 pr-2 font-semibold text-gray-800 uppercase search-name">{{ $lansia->nama }}</td>
                            <td class="py-3 px-2 text-gray-600 search-nik">{{ $lansia->nik }}</td>
                            <td class="py-3 px-2 text-gray-600">{{ \Carbon\Carbon::parse($lansia->tanggal_lahir)->format('d M Y') }}</td>
                            <td class="py-3 px-2 text-gray-600">{{ \Carbon\Carbon::parse($lansia->tanggal_lahir)->age }} Thn</td>
                            <td class="py-3 px-2 text-center">
                                <span class="text-green-500">✅</span>
                            </td>
                            <td class="py-3 px-2 text-gray-600">{{ $lansia->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-2 text-gray-600">{{ $lansia->user->name }}</td>
                            <td class="py-3 px-2">
                                @php
                                $statusColors = [
                                'Menunggu Konfirmasi' => 'bg-yellow-500',
                                'Dikonfirmasi' => 'bg-green-600',
                                'Ditolak' => 'bg-red-500',
                                'Meninggal' => 'bg-gray-700',
                                ];
                                $currentStatus = $lansia->status ?? 'Menunggu Konfirmasi';
                                $color = $statusColors[$currentStatus] ?? 'bg-blue-500';
                                @endphp

                                <button onclick="openStatusModal('{{ $lansia->uuid }}', '{{ $currentStatus }}')"
                                    class="{{ $color }} text-white text-[9px] font-bold px-2 py-0.5 rounded uppercase hover:opacity-80 transition">
                                    {{ $currentStatus }}
                                </button>
                            </td>
                            <td class="py-3 pl-2 text-center">
                                <div class="flex justify-center gap-1">
                                    <a href="{{ route('lansia.edit', $lansia->uuid) }}" class="bg-orange-400 hover:bg-orange-500 text-white p-1 rounded">📍</a>
                                    <a href="{{ route('lansia.show', $lansia->uuid) }}" class="bg-indigo-500 hover:bg-indigo-600 text-white p-1 rounded">👁️</a>
                                    <form action="{{ route('lansia.destroy', $lansia->uuid) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-1 rounded" onclick="return confirm('Hapus?')">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr id="emptyRow">
                            <td colspan="9" class="text-center py-10 text-gray-400 italic">Belum ada data tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div id="statusModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full p-6 relative z-10">
            <h3 class="text-lg font-bold mb-4">Ubah Status Lansia</h3>
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')
                <select name="status" id="statusSelect" class="w-full border border-gray-300 rounded-lg p-2 mb-4 focus:ring-blue-500 focus:border-blue-500">
                    <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                    <option value="Dikonfirmasi">Dikonfirmasi</option>
                    <option value="Ditolak">Ditolak</option>
                    <option value="Meninggal">Meninggal</option>
                </select>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeStatusModal()" class="bg-gray-200 px-4 py-2 rounded-lg text-sm">Batal</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
   
        var map = L.map('map').setView([-8.5831, 116.1167], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Tambahkan data Lansia ke Map
        var lansias = @json($lansias);

        lansias.forEach(function(l) {
            if (l.latitude && l.longitude) {
                var lat = parseFloat(l.latitude);
                var lng = parseFloat(l.longitude);

                if (!isNaN(lat) && !isNaN(lng)) {
                    L.marker([lat, lng])
                        .addTo(map)
                        .bindPopup("<b>" + l.nama + "</b>");
                }
            }
        });

        setTimeout(function() {
            map.invalidateSize()
        }, 400);
    });

    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('.lansia-row');
        let hasData = false;

        rows.forEach(row => {
            let name = row.querySelector('.search-name').textContent.toLowerCase();
            let nik = row.querySelector('.search-nik').textContent.toLowerCase();
            if (name.includes(filter) || nik.includes(filter)) {
                row.style.display = "";
                hasData = true;
            } else {
                row.style.display = "none";
            }
        });

        let emptyMsg = document.getElementById('emptyRow');
        if (emptyMsg) {
            emptyMsg.style.display = hasData ? "none" : "";
        }
    }); 

    function openStatusModal(uuid, currentStatus) {
        const modal = document.getElementById('statusModal');
        const form = document.getElementById('statusForm');
        const select = document.getElementById('statusSelect');
     
        form.action = `/lansia/${uuid}/update-status`; 
        select.value = currentStatus;
        
        modal.classList.remove('hidden');
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }
</script>
@endsection