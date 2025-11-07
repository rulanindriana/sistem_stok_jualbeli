<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body x-data="loadingScreen()">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 shadow-md flex flex-col fixed h-screen z-20" x-data="{ openMaster: true, openTransaksi: true }">
            <div class="p-6 flex flex-col items-center">
                <img src="{{ asset('images/yuasafood-logo.png') }}" alt="Yuasafood Logo" class="h-10 mb-2">
            </div>

            <nav class="flex-1 px-2 space-y-2 text-sm font-medium overflow-y-auto font-poppins">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-2 px-4 py-2 rounded 
                   {{ request()->routeIs('admin.dashboard') ? 'bg-red-200 text-red-500' : 'text-gray-600 hover:bg-gray-100' }}">
                    <!-- Dashboard Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4 0v-8m5 4h-2m-4 4H9" />
                    </svg>
                    Dashboard
                </a>

                <button @click="openMaster = !openMaster"
                        class="flex items-center gap-2 w-full text-left px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
                    <!-- Data Master Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6m8 1a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Data Master
                </button>

                <div x-show="openMaster" x-transition>
                    <a href="{{ route('products.index') }}"
                       class="flex items-center gap-2 px-4 py-2 ml-4 rounded 
                       {{ Route::is('products.*') ? 'bg-red-200 text-red-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18m-9 5h9" />
                        </svg>
                        Data Produk
                    </a>
                    <a href="{{ route('riwayat.stok') }}"
                       class="flex items-center gap-2 px-4 py-2 ml-4 rounded 
                       {{ request()->routeIs('riwayat.stok') ? 'bg-red-200 text-red-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                        Riwayat Stok Masuk
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-2 px-4 py-2 ml-4 rounded 
                       {{ Route::is('admin.users.*') ? 'bg-red-200 text-red-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-3-3h-2m-4 5v-2a3 3 0 00-3-3H4a3 3 0 00-3 3v2h16zm4-13a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Data User
                    </a>
                    <a href="{{ route('suppliers.index') }}"
                       class="flex items-center gap-2 px-4 py-2 ml-4 rounded 
                       {{ Route::is('suppliers.*') ? 'bg-red-200 text-red-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Data Supplier
                    </a>
                    <a href="{{ route('mitra.index') }}"
                       class="flex items-center gap-2 px-4 py-2 ml-4 rounded 
                       {{ Route::is('mitra.*') ? 'bg-red-200 text-red-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.84 6.342A12.042 12.042 0 0112 20.94a12.042 12.042 0 01-6.996-4.02 12.083 12.083 0 01.84-6.342L12 14z" />
                        </svg>
                        Data Toko Mitra
                    </a>
                </div>

                <button @click="openTransaksi = !openTransaksi"
                        class="flex items-center gap-2 w-full text-left px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Transaksi Master
                </button>

                <div x-show="openTransaksi" x-transition>
                    <a href="{{ route('transaksi.index') }}"
                       class="flex items-center gap-2 px-4 py-2 ml-4 rounded 
                       {{ Route::is('transaksi.*') ? 'bg-red-200 text-red-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Transaksi
                    </a>
                    <a href="{{ route('riwayat.transaksi') }}"
                       class="flex items-center gap-2 px-4 py-2 ml-4 rounded 
                       {{ Route::is('riwayat.transaksi') ? 'bg-red-200 text-red-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M5 6h14M5 18h14" />
                        </svg>
                        Riwayat Transaksi
                    </a>
                    <a href="{{ route('laporan.index') }}"
                       class="flex items-center gap-2 px-4 py-2 ml-4 rounded 
                       {{ Route::is('laporan.*') ? 'bg-red-200 text-red-600' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h6v6m2 4H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v12a2 2 0 01-2 2z" />
                        </svg>
                        Laporan
                    </a>
                </div>
            </nav>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 w-full text-left py-2 px-4 text-red-600 hover:bg-red-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                    </svg>
                    Logout
                </button>
            </form>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64 h-screen overflow-hidden flex flex-col">
            <!-- Navbar -->
            <header class="bg-white shadow px-6 py-4 flex items-center justify-between">
                <div class="text-lg font-semibold text-red-600"></div>
                <div class="text-sm text-gray-700">
                    👋 Halo, <span class="font-semibold">{{ Auth::user()->name }}</span>
                </div>
            </header>

            <!-- Content -->
            <main x-show="!loading" x-transition.opacity class="flex-1 overflow-y-auto p-6 bg-gray-50">
                <script>
                    function loadingScreen() {
                        return {
                            loading: true,
                            progress: 0,
                            init() {
                                this.startLoading();
                            },
                            startLoading() {
                                this.progress = 0;
                                const interval = setInterval(() => {
                                    this.progress += Math.random() * 10 + 5;
                                    if (this.progress >= 50) {
                                        this.progress = 50;
                                        clearInterval(interval);
                                        setTimeout(() => {
                                            this.loading = false;
                                        }, 150);
                                    }
                                }, 100);
                            }
                        }
                    }
                </script>

                <!-- Loading Overlay -->
                <div 
                    x-show="loading" 
                    x-transition.opacity 
                    class="fixed inset-0 bg-opacity-40 z-50 flex items-center justify-center bg-gray-100 text-gray-800 font-poppins">
                    <div class="fixed top-0 left-0 w-full">
                        <div class="h-1 bg-red-500 transition-all duration-500" :style="`width: ${progress}%;`"></div>
                    </div>
                    <div class="text-white text-lg mt-10">
                        <svg class="animate-spin h-8 w-8 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                        Memuat Halaman...
                    </div>
                </div>

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
