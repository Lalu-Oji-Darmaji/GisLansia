@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto p-6 bg-white mt-10 rounded shadow">

       <h1 class="text-2xl font-bold mb-4">Tambah User</h1>

       <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
              @csrf

              <input type="text" name="name" placeholder="Nama"
                     class="border p-2 w-full mb-3 rounded" required>

              <input type="email" name="email" placeholder="Email"
                     class="border p-2 w-full mb-3 rounded" required>

              <input type="password" name="password" placeholder="Password"
                     class="border p-2 w-full mb-3 rounded" required>

              <label class="block mb-1 font-medium">Role</label>
              <select name="role" class="border p-2 w-full mb-3 rounded" required>
                     <option value="">-- Pilih Role --</option>
                     <option value="admin">Admin</option>
                     <option value="petugas">Petugas</option>
              </select>

              <label class="block mb-1 font-medium">Avatar</label>
              <input type="file" name="avatar"
                     class="border p-2 w-full mb-3 rounded" required>

              <div class="flex justify-between">
                     <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Simpan
                     </button>
                     <a href="{{ route('users.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                            ← Kembali
                     </a>
              </div>
       </form>

</div>

@endsection