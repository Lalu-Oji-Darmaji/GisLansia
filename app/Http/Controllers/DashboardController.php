<?php

namespace App\Http\Controllers;

use App\Models\Lansia;


class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data berdasarkan status sesuai gambar (Dikonfirmasi, Menunggu, Ditolak, Meninggal)
        $dikonfirmasi = Lansia::where('status', 'Dikonfirmasi')->count();
        $menunggu = Lansia::where('status', 'Menunggu Konfirmasi')->count();
        $ditolak = Lansia::where('status', 'Ditolak')->count();
        $meninggal = Lansia::where('status', 'Meninggal')->count();

        $lansias = Lansia::select('nama', 'latitude', 'longitude', 'status', 'tanggal_lahir')->get();

        // ... (kode chartUsia tetap sama) ...

        return view('dashboard', compact(
            'dikonfirmasi',
            'menunggu',
            'ditolak',
            'meninggal',
            'lansias',
        ));
    }
}
