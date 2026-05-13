<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan semua notifikasi user login
     */
    public function index()
    {
        $notifikasis = DB::table('notifikasis')
            ->where('notifiable_id', Auth::id())
            ->where('notifiable_type', 'App\Models\User')
            ->latest()
            ->get();

        return view('notifikasi.index', compact('notifikasis'));
    }

    /**
     * Menandai notifikasi sudah dibaca
     */
    public function read($id)
    {
        DB::table('notifikasis')
            ->where('id', $id)
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Notifikasi telah dibaca.'
        );
    }

    /**
     * Menandai semua notifikasi sudah dibaca
     */
    public function readAll()
    {
        DB::table('notifikasis')
            ->where('notifiable_id', Auth::id())
            ->where('notifiable_type', 'App\Models\User')
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi telah dibaca.'
        );
    }

    /**
     * Menghapus notifikasi
     */
    public function destroy($id)
    {
        DB::table('notifikasis')
            ->where('id', $id)
            ->delete();

        return back()->with(
            'success',
            'Notifikasi berhasil dihapus.'
        );
    }
}