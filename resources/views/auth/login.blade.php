<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-blue-50 flex items-center justify-center min-h-screen">

    <div class="flex flex-col md:flex-row w-full max-w-4xl bg-white rounded-lg shadow-xl overflow-hidden mx-4">
        
        <div class="w-full md:w-1/2 p-8 md:p-12">
            <h1 class="text-4xl font-semibold text-gray-800 mb-2">Login</h1>
            <p class="text-gray-500 mb-8">Sign In to your account</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded relative mb-4 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="mb-5">
                    <div class="flex items-center border border-gray-300 rounded focus-within:ring-2 focus-within:ring-indigo-500 overflow-hidden">
                        <span class="px-3 text-gray-400 bg-gray-50 py-2 border-r">
                            <i class="fa-regular fa-user"></i>
                        </span>
                        <input type="email" name="email" id="email" required placeholder="Email"
                            class="w-full px-3 py-2 text-gray-700 leading-tight focus:outline-none">
                    </div>
                </div>

                <div class="mb-6">
                    <div class="flex items-center border border-gray-300 rounded focus-within:ring-2 focus-within:ring-indigo-500 overflow-hidden">
                        <span class="px-3 text-gray-400 bg-gray-50 py-2 border-r">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" required placeholder="Password"
                            class="w-full px-3 py-2 text-gray-700 leading-tight focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-8 py-2 rounded hover:bg-indigo-700 transition-colors duration-300">
                        Login
                    </button>
                </div>
            </form>
        </div>

        <div class="hidden md:flex w-1/2 bg-indigo-600 p-12 items-center justify-center text-white">
            <div class="text-center">
                <p class="text-lg leading-relaxed">
                    Halo selmat datang kembali di GisLansia! Siap untuk membantu sesama hari ini? Silakan login untuk memperbarui data dan melihat progres pelayanan lansia terbaru.
                </p>
            </div>
        </div>

    </div>

</body>
</html>