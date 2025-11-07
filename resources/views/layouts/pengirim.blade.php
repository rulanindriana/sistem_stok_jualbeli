<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside x-cloak class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 shadow-md z-30 transform lg:translate-x-0 transition-transform duration-200 ease-in-out"
               :class="{ '-translate-x-full': !sidebarOpen }" @click.away="sidebarOpen = false">
            <div class="p-6 flex flex-col items-center">
                <img src="{{ asset('images/yuasafood-logo.png') }}" alt="Yuasafood Logo" class="h-10 mb-2">
            </div>
            <nav class="flex-1 px-2 space-y-2 text-sm font-medium overflow-y-auto">
                <a href="{{ route('pengirim.dashboard') }}"
                   class="block px-4 py-2 rounded {{ request()->routeIs('pengirim.dashboard') ? 'bg-red-200 text-red-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    Dashboard
                </a>
                <a href="{{ route('pengirim.transaksi.index') }}"
                   class="block px-4 py-2 rounded {{ request()->routeIs('pengirim.transaksi.*') ? 'bg-red-200 text-red-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    Transaksi Titip
                </a>
                <a href="{{ route('pengirim.retur.index') }}"
                   class="block px-4 py-2 rounded {{ request()->routeIs('pengirim.retur.*') ? 'bg-red-200 text-red-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    Retur Produk
                </a>
            </nav>
            <form method="POST" action="{{ route('pengirim.logout') }}">
                @csrf
                <button type="submit" class="w-full text-left py-2 px-4 text-red-600 hover:bg-red-100 transition">
                    Logout
                </button>
            </form>
        </aside>

        <!-- Overlay (for mobile) -->
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 bg-black bg-opacity-30 z-20 lg:hidden"
             @click="sidebarOpen = false"></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col lg:ml-64">
            <!-- Navbar -->
            <header class="bg-white shadow px-4 py-4 flex items-center justify-between lg:justify-end">
                <!-- Toggle Sidebar (mobile only) -->
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-700 lg:hidden focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="text-sm text-gray-700 ml-auto">
                    Halo, <span class="font-semibold">{{ Auth::user()->name }}</span>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
