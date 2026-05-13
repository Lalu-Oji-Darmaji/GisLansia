<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LansiaController extends Controller
{
    public function index()
    {
        $lansias = Lansia::with('user')->latest()->get();

        return view('lansia.index', compact('lansias'));
    }

    public function create()
    {
        return view('lansia.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'nik' => 'required|string|max:255|unique:lansias,nik',
            'nama' => 'required|string|max:255',
            'note' => 'required|string',
            'status' => 'required|string|max:255',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'rw' => 'required|string|max:255',
            'rt' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'desa' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'umur' => 'required|integer|min:0|max:150',
            'tanggal_lahir' => 'required|date',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',

        ]);

        DB::beginTransaction();

        try {

            // upload foto
            if ($request->hasFile('foto')) {

                $validated['foto'] = $request
                    ->file('foto')
                    ->store('lansia', 'public');
            }

            // simpan data lansia
            $lansia = Lansia::create([

                'nik' => $request->nik,
                'nama' => $request->nama,
                'note' => $request->note,
                'status' => $request->status,
                'foto' => $validated['foto'],
                'rw' => $request->rw,
                'rt' => $request->rt,
                'alamat' => $request->alamat,
                'user_id' => Auth::id(),
                'desa' => $request->desa,
                'kecamatan' => $request->kecamatan,
                'kabupaten' => $request->kabupaten,
                'provinsi' => $request->provinsi,
                'umur' => $request->umur,
                'tanggal_lahir' => $request->tanggal_lahir,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,

            ]);

            /*
            |--------------------------------------------------------------------------
            | CREATE NOTIFIKASI
            |--------------------------------------------------------------------------
            */

            $admins = User::all();

            foreach ($admins as $admin) {

                DB::table('notifikasis')->insert([

                    'id' => (string) Str::uuid(),

                    'type' => 'lansia_create',

                    'notifiable_type' => 'App\Models\User',

                    'notifiable_id' => $admin->id,

                    'data' => 'Data lansia baru atas Nama : ' . $request->nama . ', NIK : ' . $request->nik . ', telah di tambah oleh : ' . Auth::user()->name . '. dengan status lansia ' . $request->status,

                    'read_at' => null,

                    'created_at' => now(),

                    'updated_at' => now(),

                ]);
            }

            DB::commit();

            return redirect()
                ->route('lansia.index')
                ->with('success', 'Data lansia berhasil ditambahkan');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Gagal menambahkan data: ' . $e->getMessage()
            );
        }
    }

    public function show(Lansia $lansia)
    {
        return view('lansia.show', compact('lansia'));
    }

    public function edit(Lansia $lansia)
    {
        return view('lansia.edit', compact('lansia'));
    }

    public function update(Request $request, Lansia $lansia)
    {
        $validated = $request->validate([

            'nik' => 'nullable|string|max:255|unique:lansias,nik,' . $lansia->uuid . ',uuid',
            'nama' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'status' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'rw' => 'nullable|string|max:255',
            'rt' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'desa' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'umur' => 'nullable|integer|min:0|max:150',
            'tanggal_lahir' => 'nullable|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',

        ]);

        DB::beginTransaction();

        try {

            // upload foto baru
            if ($request->hasFile('foto')) {

                if (
                    $lansia->foto &&
                    $lansia->foto !== 'default/default.jpg' &&
                    Storage::disk('public')->exists($lansia->foto)
                ) {
                    Storage::disk('public')->delete($lansia->foto);
                }

                $validated['foto'] = $request
                    ->file('foto')
                    ->store('lansia', 'public');
            }

            $validated['tanggal_lahir'] =
                $request->tanggal_lahir ?? $lansia->tanggal_lahir;

            $lansia->update($validated);

            /*
            |--------------------------------------------------------------------------
            | UPDATE NOTIFIKASI
            |--------------------------------------------------------------------------
            */

            $admins = User::role('admin')->get();

            foreach ($admins as $admin) {

                DB::table('notifikasis')->insert([

                    'id' => (string) Str::uuid(),

                    'type' => 'lansia_update',

                    'notifiable_type' => 'App\Models\User',

                    'notifiable_id' => $admin->id,

                    'data' => 'Data lansia telah di perbarui atas nama : ' . $request->nama . ', NIK : ' . $request->nik . ', telah di update oleh : ' . Auth::user()->name . '. dengan status lansia : ' . $request->status,


                    'read_at' => null,

                    'created_at' => now(),

                    'updated_at' => now(),

                ]);
            }

            DB::commit();

            return redirect()
                ->route('lansia.index')
                ->with('success', 'Data lansia berhasil diupdate');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Gagal update: ' . $e->getMessage()
            );
        }
    }

    public function updateStatus(Request $request, $uuid)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Konfirmasi,Dikonfirmasi,Ditolak,Meninggal'
        ]);

        $lansia = Lansia::where('uuid', $uuid)->firstOrFail();
        $lansia->update([
            'status' => $request->status
        ]);

        $admins = User::role('admin')->get();

            foreach ($admins as $admin) {

                DB::table('notifikasis')->insert([

                    'id' => (string) Str::uuid(),

                    'type' => 'lansia_update',

                    'notifiable_type' => 'App\Models\User',

                    'notifiable_id' => $admin->id,

                    'data' => 'Data lansia telah di perbarui atas nama : ' . $lansia->nama . ', NIK : ' . $lansia->nik . ', telah di update oleh : ' . Auth::user()->name . '. dengan status lansia : ' . $request->status,


                    'read_at' => null,

                    'created_at' => now(),

                    'updated_at' => now(),

                ]);
            }

            DB::commit();

        return back()->with('success', 'Status berhasil diperbarui!');
    }

    public function destroy(Lansia $lansia)
    {
        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | DELETE NOTIFIKASI
            |--------------------------------------------------------------------------
            */

            $admins = User::role('admin')->get();

            foreach ($admins as $admin) {

                DB::table('notifikasis')->insert([

                    'id' => (string) Str::uuid(),

                    'type' => 'lansia_delete',

                    'notifiable_type' => 'App\Models\User',

                    'notifiable_id' => $admin->id,

                    'data' => 'Data lansia telah di hapus atas nama : ' . $lansia->nama . ', NIK : ' . $lansia->nik . ', di hapus oleh : ' . Auth::user()->name,

                    'read_at' => null,

                    'created_at' => now(),

                    'updated_at' => now(),

                ]);
            }

            // hapus foto
            if (
                $lansia->foto &&
                Storage::disk('public')->exists($lansia->foto)
            ) {
                Storage::disk('public')->delete($lansia->foto);
            }

            // hapus data
            $lansia->delete();

            DB::commit();

            return redirect()
                ->route('lansia.index')
                ->with('success', 'Data lansia berhasil dihapus');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Gagal hapus: ' . $e->getMessage()
            );
        }
    }
}
