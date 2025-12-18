<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-center h-16 bg-indigo-600">
                    <h1 class="text-white text-xl font-bold">
                        <i class="fas fa-calendar-check mr-2"></i>
                        Absensi System
                    </h1>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 mb-2 text-gray-700 hover:bg-indigo-100 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-100 text-indigo-700' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>


                    <a href="{{ route('attendance.index') }}" class="flex items-center px-4 py-3 mb-2 text-gray-700 hover:bg-indigo-100 rounded-lg {{ request()->routeIs('attendance.*') ? 'bg-indigo-100 text-indigo-700' : '' }}">
                        <i class="fas fa-clock mr-3"></i>
                        Absensi
                    </a>

                    <a href="{{ route('user.transactions.index') }}" class="flex items-center px-4 py-3 mb-2 text-gray-700 hover:bg-indigo-100 rounded-lg {{ request()->routeIs('user.transactions.*') ? 'bg-indigo-100 text-indigo-700' : '' }}">
                        <i class="fas fa-money-bill-wave mr-3"></i>
                        Gaji
                    </a>

                    @if(auth()->user()->is_admin ?? false)
                        <div class="mt-6 mb-2">
                            <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Admin</h3>
                        </div>

                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 mb-2 text-gray-700 hover:bg-indigo-100 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-100 text-indigo-700' : '' }}">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('admin.attendance.index') }}" class="flex items-center px-4 py-3 mb-2 text-gray-700 hover:bg-indigo-100 rounded-lg {{ request()->routeIs('admin.attendance.*') ? 'bg-indigo-100 text-indigo-700' : '' }}">
                            <i class="fas fa-calendar-check mr-3"></i>
                            Absensi
                        </a>


                        <a href="{{ route('admin.transactions.index') }}" class="flex items-center px-4 py-3 mb-2 text-gray-700 hover:bg-indigo-100 rounded-lg {{ request()->routeIs('admin.transactions.*') ? 'bg-indigo-100 text-indigo-700' : '' }}">
                            <i class="fas fa-money-bill-wave mr-3"></i>
                            Gaji
                        </a>
                    @endif
                </nav>

                <!-- User Info -->
                <div class="border-t border-gray-200 p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center">
                                <span class="text-sm font-medium leading-none text-white">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                        </div>
                        <div class="ml-3 flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-sm text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="ml-3 relative">
                            <button id="user-menu-button" class="bg-white flex text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <span class="sr-only">Open user menu</span>
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </button>
                            <div id="user-dropdown" class="hidden absolute right-0 bottom-full mb-2 w-48 origin-bottom-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-50" role="menu">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                    <i class="fas fa-cog mr-2"></i>Pengaturan
                                </a>
                                <hr class="border-gray-200">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-semibold text-gray-900">@yield('title', 'Dashboard')</h1>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // User dropdown toggle
        document.addEventListener('DOMContentLoaded', function() {
            const userMenuButton = document.getElementById('user-menu-button');
            const userDropdown = document.getElementById('user-dropdown');

            if (userMenuButton && userDropdown) {
                userMenuButton.addEventListener('click', function() {
                    userDropdown.classList.toggle('hidden');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(event) {
                    if (!userMenuButton.contains(event.target) && !userDropdown.contains(event.target)) {
                        userDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
