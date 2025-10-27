<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalonBooking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 h-screen flex flex-col">

    <!-- Top Navbar for regular users -->
    @if(auth()->check() && !auth()->user()->isAdmin() && !request()->is('login') && !request()->is('register'))
    <nav class="bg-blue-900 text-white shadow-lg sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-xl font-bold">SalonBooking</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Welcome, {{ auth()->user()->username }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 px-4 py-2 rounded">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endif

    <main class="flex flex-1 h-screen overflow-hidden">
        <!-- Sidebar for Admin -->
        @auth
            @if(auth()->user()->isAdmin() && request()->is('admin*'))
            <div x-data="{ sidebarOpen: !isMobile() }" class="flex h-full">
                <!-- Mobile Overlay -->
                <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-50 z-20 md:hidden"></div>

                <!-- Sidebar -->
                <div x-show="sidebarOpen || !isMobile()"
                     x-transition:enter="transition ease-in-out duration-300 transform"
                     x-transition:enter-start="-translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300 transform"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="-translate-x-full"
                     class="min-h-screen fixed md:static inset-y-0 left-0 w-56 z-30 bg-blue-900 text-white transform md:translate-x-0 transition duration-300 ease-in-out md:flex md:flex-shrink-0">

                    <div class="flex flex-col h-full">
                        <!-- Logo -->
                        <div class="flex items-center justify-center h-16 px-4">
                            <span class="text-xl font-bold">Admin Panel</span>
                        </div>

                        <!-- Navigation -->
                        <nav class="flex-1 px-4 py-4 space-y-2">
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-800' : '' }}">Dashboard</a>
                            <a href="{{ route('admin.appointments') }}" class="block px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.appointments') ? 'bg-blue-800' : '' }}">Appointments</a>
                            <a href="{{ route('admin.staff') }}" class="block px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.staff') ? 'bg-blue-800' : '' }}">Staff Management</a>
                            <a href="{{ route('admin.services') }}" class="block px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.services') ? 'bg-blue-800' : '' }}">Services</a>
                        </nav>

                        <!-- Logout -->
                        <div class="p-4 ">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endauth

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-y-auto ">
            @yield('content')
        </div>
    </main>

    <script>
        function isMobile() {
            return window.innerWidth < 768;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('nav a');
            links.forEach(link => {
                link.addEventListener('click', function() {
                    if (isMobile()) {
                        const sidebar = document.querySelector('[x-data]');
                        if (sidebar && sidebar.__x && sidebar.__x.$data) {
                            sidebar.__x.$data.sidebarOpen = false;
                        }
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
