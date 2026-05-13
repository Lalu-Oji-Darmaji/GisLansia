<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'GIS Lansia') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui;
        }

        /* Kustom warna sidebar agar sesuai gambar */
        .sidebar-dark {
            background-color: #4a5568;
        }

        /* Gray-700 approx */
        .sidebar-active {
            background-color: #2d3748;
        }

        /* Gray-800 approx */
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <aside class="w-64 sidebar-dark text-gray-300 hidden md:flex flex-col shadow-lg">

            <div class="p-6 border-b border-gray-600">
                <div class="p-2 rounded flex justify-center">
                    <img src="{{asset('storage/default/icon.png')}}" alt="Logo" class="h-16 w-auto">
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                @auth
                <a href="/dashboard"
                    class="flex items-center px-4 py-3 rounded-md transition-colors {{ request()->is('dashboard*') ? 'sidebar-active text-white' : 'text-gray-300 hover:bg-gray-600 hover:text-white' }}">
                    <i data-lucide="home" class="w-5 h-5 mr-3"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <div class="pt-6 pb-2 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                    Data
                </div>

                <a href="/lansia"
                    class="flex items-center px-4 py-2 rounded-md transition-colors {{ request()->is('lansia*') ? 'sidebar-active text-white' : 'text-gray-300 hover:bg-gray-600 hover:text-white' }}">
                    <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                    <span>Lansia</span>
                </a>
                @role('admin')
                <div class="pt-6 pb-2 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                    Hak Akses
                </div>

                <a href="/users"
                    class="flex items-center px-4 py-2 rounded-md transition-colors {{ request()->is('users*') ? 'sidebar-active text-white' : 'text-gray-300 hover:bg-gray-600 hover:text-white' }}">
                    <i data-lucide="user-plus" class="w-5 h-5 mr-3"></i>
                    <span>Pengguna</span>
                </a>

                <a href="/roles"
                    class="flex items-center px-4 py-2 rounded-md transition-colors {{ request()->is('roles*') ? 'sidebar-active text-white' : 'text-gray-300 hover:bg-gray-600 hover:text-white' }}">
                    <i data-lucide="shield-check" class="w-5 h-5 mr-3"></i>
                    <span>Peran & Izin</span>
                </a>

                <div class="pt-6 pb-2 px-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                    Pengaturan
                </div>
                <a href="/permissions"
                    class="flex items-center px-4 py-2 rounded-md transition-colors {{ request()->is('permission*') ? 'sidebar-active text-white' : 'text-gray-300 hover:bg-gray-600 hover:text-white' }}">
                    <i data-lucide="globe" class="w-5 h-5 mr-3"></i>
                    <span>Website</span>
                </a>
                @endrole
                @endauth
            </nav>
        </aside>

        <div class="flex-1 flex flex-col">

            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8">
                <button class="md:hidden text-gray-600">
                    <i data-lucide="menu"></i>
                </button>

                <div class="flex items-center gap-4 ml-auto">
                    <a href="/notifikasi"
                        class="relative flex items-center px-4 py-2 rounded-md transition-colors {{ request()->is('notifications*') ? 'sidebar-active text-white' : 'text-gray-300 hover:bg-yellow-200 hover:text-white' }}">

                        <!-- Container Ikon -->
                        <div class="relative mr-3">
                            <i data-lucide="bell" class="w-5 h-5"></i>

                            <!-- Badge Notifikasi (Dot Merah) -->
                            <span class="absolute -top-1 -right-1 flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                            </span>
                        </div>
                    </a>
                    @auth
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <div class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-gray-500 capitalize">{{ Auth::user()->roles->first()->name ?? 'User' }}</div>
                        </div>
                        <img src="{{ (Auth::user()->avatar && Storage::disk('public')->exists(Auth::user()->avatar)) ? asset('storage/' . Auth::user()->avatar) : asset('storage/default/default.jpg') }}" class="w-10 h-10 rounded-full object-cover">
                        <a href="{{ route('logout') }}" class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </a>
                    </div>
                    @endauth
                </div>
            </header>

            <main class="p-1 flex-1">
                @yield('content')
            </main>

        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>

</body>

</html>