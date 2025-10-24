<!-- resources/views/layouts/admin.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Flights</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <div class="bg-blue-800 text-white w-64 min-h-screen">
            <div class="p-4">
                <h1 class="text-xl font-bold">Flights Admin</h1>
                <p class="text-sm text-blue-200">Dashboard Panel</p>
            </div>
            
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700' : '' }}">
                   <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                
                <a href="{{ route('admin.flights') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.flights*') ? 'bg-blue-700' : '' }}">
                   <i class="fas fa-plane mr-2"></i>Penerbangan
                </a>
                
                <a href="{{ route('admin.bookings') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.bookings') ? 'bg-blue-700' : '' }}">
                   <i class="fas fa-ticket-alt mr-2"></i>Pemesanan
                </a>
                
                <a href="{{ route('admin.payments') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.payments') ? 'bg-blue-700' : '' }}">
                   <i class="fas fa-credit-card mr-2"></i>Pembayaran
                </a>
                
                <a href="{{ route('admin.users') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('admin.users') ? 'bg-blue-700' : '' }}">
                   <i class="fas fa-users mr-2"></i>Pengguna
                </a>
                
                <a href="{{ route('flights.index') }}" 
                   class="block py-3 px-4 hover:bg-blue-700 mt-4 border-t border-blue-700">
                   <i class="fas fa-globe mr-2"></i>Lihat Website
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Top Bar -->
            <header class="bg-white shadow">
                <div class="flex justify-between items-center p-4">
                    <h2 class="text-lg font-semibold text-gray-800">
                        @yield('title', 'Dashboard')
                    </h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700">Halo, {{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>