<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PGE WMS - Integrated System</title>
    
    <!-- Load Tailwind & JS Laravel -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Load Chart.js & FontAwesome (Icon) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

    <style>
        /* Custom Colors sesuai standar PGE jika config tailwind belum optimal */
        .bg-pge-green { background-color: #006E51; }
        .bg-pge-light { background-color: #84BD00; }
        .text-pge-green { color: #006E51; }
        .text-pge-light { color: #84BD00; }
        .border-pge-green { border-color: #006E51; }
        .border-pge-light { border-color: #84BD00; }
    </style>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal flex h-screen overflow-hidden">
    
    <!-- Sidebar -->
    <div class="bg-pge-green shadow-xl w-64 text-white flex flex-col h-full z-20">
        <div class="p-6 text-center border-b border-gray-400/30">
            <h1 class="text-3xl font-bold tracking-wider">PGE <span class="text-pge-light">WMS</span></h1>
            <p class="text-xs text-gray-200 mt-2 font-light">Warehouse Management System</p>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            
            <!-- Dashboard (Bisa diakses semua role) -->
            <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded {{ request()->is('dashboard') ? 'bg-pge-light text-white font-bold shadow' : 'text-gray-200 hover:bg-pge-light transition' }}">
                <i class="fas fa-chart-pie mr-2 w-5"></i> Dashboard
            </a>
            
            <!-- Menu Operator / Supervisor -->
            @if(auth()->user()->role == 'operator' || auth()->user()->role == 'supervisor')
            <a href="{{ route('inventory.index') }}" class="block px-4 py-3 rounded {{ request()->is('inventory*') ? 'bg-pge-light text-white font-bold shadow' : 'text-gray-200 hover:bg-pge-light transition' }}">
                <i class="fas fa-boxes mr-2 w-5"></i> Data Inventory
            </a>
            @endif

            <!-- Menu Operator Khusus Opname -->
            @if(auth()->user()->role == 'operator')
            <a href="{{ route('opname.index') }}" class="block px-4 py-3 rounded {{ request()->is('opname*') ? 'bg-pge-light text-white font-bold shadow' : 'text-gray-200 hover:bg-pge-light transition' }}">
                <i class="fas fa-clipboard-check mr-2 w-5"></i> Stok Opname
            </a>
            @endif

            <!-- Semua role bisa lihat material request -->
            <a href="{{ route('requests.index') }}" class="block px-4 py-3 rounded {{ request()->is('requests*') ? 'bg-pge-light text-white font-bold shadow' : 'text-gray-200 hover:bg-pge-light transition' }}">
                <i class="fas fa-exchange-alt mr-2 w-5"></i> Material Request
            </a>

        </nav>
        
        <!-- Info User Login -->
        <div class="p-4 bg-black/25 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                <p class="text-xs text-pge-light font-semibold uppercase">{{ auth()->user()->role }}</p>
            </div>
            <!-- Logout via Form sesuai bawaan Breeze -->
            <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                @csrf
                <button type="submit" class="text-red-400 hover:text-red-300 transition" title="Logout">
                    <i class="fas fa-sign-out-alt fa-lg"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden relative">
        <!-- Top Navbar -->
        <header class="bg-white shadow px-8 py-5 flex justify-between items-center z-10">
            <h2 class="text-2xl font-bold text-gray-800">
                @yield('title') <!-- Ini akan mengambil dari 'section(title)' di view child -->
            </h2>
            <div class="text-sm text-gray-500 font-medium">
                <i class="fas fa-calendar-alt text-pge-light mr-1"></i> {{ date('d M Y') }}
                <i class="fas fa-clock text-pge-light ml-3 mr-1"></i> {{ date('H:i') }}
            </div>
        </header>

        <!-- Area Dynamic Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-8">
            @yield('content') <!-- Ini tempat konten dinamis dirender -->
        </main>
    </div>
</body>
</html>