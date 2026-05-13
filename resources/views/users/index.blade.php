@extends('layouts.app')

@section('content')


<body class="bg-gray-100">

    <div class="max-w-6xl mx-auto p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">👤 Data User</h1>

            <a href="{{ route('users.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                + Tambah User
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white shadow rounded p-4 overflow-x-auto">

            <table class="w-full text-sm">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 text-left">Avatar</th>
                        <th class="p-2 text-left">Nama</th>
                        <th class="p-2 text-left">Email</th>
                        <th class="p-2 text-left">Role</th>
                        <th class="p-2 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-2">
                            <img src="{{ ($user->avatar && Storage::disk('public')->exists($user->avatar)) ? asset('storage/' . $user->avatar) : asset('storage/default/default.jpg') }}" class="w-10 h-10 rounded-full object-cover">
                        </td>

                        <td class="p-2 font-medium">{{ $user->name }}</td>

                        <td class="p-2">{{ $user->email }}</td>
                        <td>
                            @foreach ($user->roles as $role)
                            <span class="px-2 py-1 bg-blue-500 text-white rounded text-sm">
                                {{ $role->name }}
                            </span>
                            @endforeach
                        </td>
                        <td class="p-2 text-center space-x-2">

                            <a href="{{ route('users.edit', $user->id) }}"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs">
                                Edit
                            </a>

                            <form action="{{ route('users.destroy', $user->id) }}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Hapus user ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center p-4 text-gray-500">
                            Belum ada data user
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</body>
@endsection