<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - DigiTrans</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts/basic/boxicons.min.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="flex h-screen">
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main Content -->
        <main class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow px-4 py-4 flex justify-start items-center">
                <h1 class="font-bold text-xl tracking-wider ms-2 text-blue-800">DIGI<span class="font-medium text-black">TRANS</span></h1>
            </header>

            <!-- Content -->
            <section class="p-6 flex-1 overflow-y-auto">
                {{ $slot }}
            </section>

            <!-- Footer -->
            <footer class="px-6 py-4 text-sm text-gray-500 flex justify-between bg-white tracking-wide">
                <p>© 2025 DigiTrans. All rights reserved</p>
                <p>Created by Daffa RN.</p>
            </footer>
        </main>
    </div>

    <!-- Font Awesome (untuk ikon) -->
    <script src="https://kit.fontawesome.com/yourkitid.js" crossorigin="anonymous"></script>
</body>
</html>
