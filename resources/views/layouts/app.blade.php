<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SalonBooking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .swal2-container {
            z-index: 10000 !important;
        }
    </style>
</head>
<body class="bg-gray-100">

<!-- Top Navbar for regular users only - NOT for admin, login, or register pages -->
@if(auth()->check() && !auth()->user()->isAdmin() && !request()->is('login') && !request()->is('register'))
<nav class="bg-blue-900 text-white shadow-lg sticky top-0 z-30">
    <div class="max-w-7xl mx-auto">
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

    <div class="flex min-h-screen">
        <!-- Sidebar for Admin - Show on ALL admin pages -->
        @auth
            @if(auth()->user()->isAdmin() && request()->is('admin*'))
            <!-- Sidebar -->
            <div class="w-64 bg-blue-900 text-white flex-shrink-0 min-h-screen sticky top-0">
                <div class="flex flex-col h-full">
                    <!-- Logo -->
                    <div class="flex items-center justify-center h-16 px-4 border-b border-blue-700">
                        <span class="text-xl font-bold">Admin Panel</span>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex flex-col px-4 py-6 space-y-2">

                        <a href="{{ route('admin.dashboard') }}" 
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-800' : '' }}">
                            <i class="fa-regular fa-house"></i>
                            <span class="ml-2">Dashboard</span>
                        </a>

                        <a href="{{ route('admin.appointments') }}" 
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.appointments') ? 'bg-blue-800' : '' }}">
                            <i class="fa-regular fa-calendar"></i>
                            <span class="ml-2">Appointments</span>
                        </a>

                        <a href="{{ route('admin.staff') }}" 
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.staff') ? 'bg-blue-800' : '' }}">
                            <i class="fa-regular fa-user"></i>
                            <span class="ml-2">Staff Management</span>
                        </a>

                        <a href="{{ route('admin.services') }}" 
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.services') ? 'bg-blue-800' : '' }}">
                            <i class="fa-regular fa-bell"></i>
                            <span class="ml-2">Services</span>
                        </a>

                        <a href="{{ route('admin.reports') }}" 
                        class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.reports') ? 'bg-blue-800' : '' }}">
                            <i class="fa-solid fa-chart-simple"></i>
                            <span class="ml-2">Reports</span>
                        </a>
                        <a href="{{ route('admin.roles') }}" 
                            class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors {{ request()->routeIs('admin.roles') ? 'bg-blue-800' : '' }}">
                                <i class="fa-solid fa-user-shield"></i>
                                <span class="ml-2">Role Management</span>
                        </a>
                    </nav>


                    <!-- User Info & Logout -->
                    <div class="p-4 border-t border-blue-700 mt-auto">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-semibold text-sm">
                                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium truncate">{{ auth()->user()->username }}</p>
                                <p class="text-xs text-blue-300 truncate">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        @endauth

        <!-- Main Content -->
        <div class="flex-1 min-h-screen">
                @yield('content')
        </div>
    </div>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Global 
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            position: 'top-end',
            toast: true
        });
        @endif

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            timer: 4000,
            position: 'top-end',
            toast: true
        });
        @endif

        // Delete 
        function confirmDelete(url, name, type = 'item') {
            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete ${type} "${name}". This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    container: 'sweetalert-custom'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 3000,
                                showConfirmButton: false,
                                position: 'top-end',
                                toast: true
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: xhr.responseJSON?.message || 'Something went wrong!',
                                position: 'top-end',
                                toast: true
                            });
                        }
                    });
                }
            });
        }

        // Form 
        function submitForm(formElement, successMessage) {
            const formData = new FormData(formElement);
            
            $.ajax({
                url: formElement.action,
                type: formElement.method,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: successMessage,
                        timer: 3000,
                        showConfirmButton: false,
                        position: 'top-end',
                        toast: true
                    }).then(() => {
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            location.reload();
                        }
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Something went wrong!';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        html: errorMessage,
                        position: 'top-end',
                        toast: true
                    });
                }
            });
        }

        // Export 
        function showExportSuccess() {
            Swal.fire({
                icon: 'success',
                title: 'Export Started!',
                text: 'Your CSV file download will begin shortly.',
                timer: 3000,
                showConfirmButton: false,
                position: 'top-end',
                toast: true
            });
        }
    </script>

    @stack('scripts')
</body>
</html>