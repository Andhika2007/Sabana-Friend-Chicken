<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sabana Fried Chicken</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        sabana: {
                            red: '#D32F2F', // Merah Sabana
                            yellow: '#FBC02D', // Kuning Sabana
                            light: '#F3F4F6',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-poppins bg-sabana-light text-gray-800 antialiased flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-sabana-red text-white flex flex-col shadow-lg z-20">
        <div class="h-20 flex items-center justify-center border-b border-red-700">
            <h1 class="text-2xl font-bold tracking-wider text-sabana-yellow">SABANA<span class="text-white">POS</span></h1>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <!-- Menu Aktif -->
            <a href="#" class="flex items-center space-x-3 bg-white text-sabana-red px-4 py-3 rounded-lg font-semibold transition-all shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard</span>
            </a>
            
            <!-- Menu Biasa -->
            <a href="#" class="flex items-center space-x-3 text-red-100 hover:bg-red-700 hover:text-white px-4 py-3 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span>Data Bahan Baku</span>
            </a>
            
            <a href="#" class="flex items-center space-x-3 text-red-100 hover:bg-red-700 hover:text-white px-4 py-3 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span>Transaksi Penjualan</span>
            </a>

            <a href="#" class="flex items-center space-x-3 text-red-100 hover:bg-red-700 hover:text-white px-4 py-3 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Laporan</span>
            </a>
        </nav>

        <div class="p-4 border-t border-red-700">
            <form action="#" method="POST">
                <button class="flex items-center justify-center w-full px-4 py-2 bg-red-800 hover:bg-red-900 text-white rounded-lg transition-colors">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Navbar Top -->
        <header class="h-20 bg-white shadow-sm flex items-center justify-between px-8 z-10">
            <h2 class="text-xl font-semibold text-gray-800">Ringkasan Dashboard</h2>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">Halo, <strong class="text-sabana-red">Pemilik Sabana</strong></span>
                <div class="w-10 h-10 bg-sabana-yellow rounded-full flex items-center justify-center text-white font-bold shadow-md">
                    P
                </div>
            </div>
        </header>

        <!-- Konten Dashboard (Yield) -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-sabana-light p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>