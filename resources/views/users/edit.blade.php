@extends('layouts.app')

@section('content')

<body class="bg-gray-100">

       <div class="max-w-xl mx-auto p-6 bg-white mt-10 rounded shadow">

              <h1 class="text-2xl font-bold mb-4">Edit User</h1>

              <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                     @csrf
                     @method('PUT')

                     <input type="text" name="name"
                            value="{{ old('name', $user->name) }}"
                            class="border p-2 w-full mb-3 rounded" required>

                     <input type="email" name="email"
                            value="{{ old('email', $user->email) }}"
                            class="border p-2 w-full mb-3 rounded" required>

                     <input type="password" name="password"
                            placeholder="Kosongkan jika tidak diganti"
                            class="border p-2 w-full mb-3 rounded">
                     <div class="mt-4">
                            <label class="block text-sm font-medium mb-1">Role</label>

                            <select name="role" class="border p-2 w-full rounded">
                                   @foreach($roles as $role)
                                   <option value="{{ $role->name }}"
                                          {{ $user->roles->first()?->name == $role->name ? 'selected' : '' }}>
                                          {{ ucfirst($role->name) }}
                                   </option>
                                   @endforeach
                            </select>
                     </div>
                     {{-- AVATAR LAMA --}}
                     <div class="mb-3">
                            <p class="text-sm mb-1">Avatar saat ini:</p>
                            <img src="{{ ($user->avatar && Storage::disk('public')->exists($user->avatar)) ? asset('storage/' . $user->avatar) : asset('storage/default/default.jpg') }}" class="w-20 h-20 object-cover">
                     </div>

                     <label class="block mb-1 font-medium">Ganti Avatar</label>
                     <input type="file" name="avatar"
                            class="border p-2 w-full mb-3 rounded">

                     <div class="flex justify-between">
                            <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                                   Update
                            </button>
                            <a href="{{ route('users.index') }}" class="bg-red-600 hover:bg-red-700 text-black px-4 py-2 rounded">
                                   ← Kembali
                            </a>
                     </div>

              </form>

       </div>

</body>
@endsection