@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">
            Notifikasi
        </h1>

        <a href="{{ route('notifikasi.readAll') }}"
            class="bg-blue-500 text-white px-4 py-2 rounded">

            Tandai Semua Dibaca
        </a>

    </div>

    <div class="space-y-4">

        @forelse ($notifikasis as $notifikasi)

        <div class="border rounded p-4 shadow
                {{ $notifikasi->read_at ? 'bg-gray-100' : 'bg-white' }}">

            <div class="flex justify-between">

                <div>
                    <p class="text-sm text-gray-600">
                        {{ $notifikasi->data ?? '-' }}
                    </p>
                </div>
                @role('admin')
                <div class="flex gap-2">

                    @if (!$notifikasi->read_at)

                    <a href="{{ route('notifikasi.read', $notifikasi->id) }}"
                        class="inline-block bg-green-500 text-white px-2 py-2 rounded text-sm hover:bg-green-600 transition">
                        Dibaca
                    </a>
                    @endif

                    <form action="{{ route('notifikasi.destroy', $notifikasi->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="bg-red-500 text-white h-10 px-2 py-2 rounded text-sm hover:bg-red-600 transition">
                            Hapus
                        </button>
                    </form>

                </div>
                @endrole
            </div>

        </div>

        @empty

        <div class="text-center text-gray-500">
            Tidak ada notifikasi
        </div>

        @endforelse

    </div>

</div>

@endsection