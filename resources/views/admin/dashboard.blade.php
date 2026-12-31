<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #1f2937;
        }

        ::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }

        /* Sidebar hover effect */
        .nav-link {
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: #f97316;
            border-radius: 0 4px 4px 0;
            transform: scaleY(0);
            transition: transform 0.2s ease;
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            transform: scaleY(1);
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
    </style>
</head>

<body class="bg-slate-50 antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-72 shrink-0 bg-gradient-to-b from-gray-900 via-gray-900 to-gray-800 text-white flex flex-col shadow-2xl">
            <div class="border-b border-gray-700/50 px-8 py-8">
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-tight">Restaurant</h1>
                        <p class="text-xs text-gray-400 font-medium tracking-wide">ADMIN PANEL</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-1.5">
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Main Menu</p>

                <a href="{{ route('admin.home') }}"
                    class="nav-link flex items-center gap-3 rounded-xl px-4 py-3.5 transition-all duration-200 group
        {{ request()->routeIs('admin.home') ? 'active bg-white/10 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 transition-colors {{ request()->routeIs('admin.home') ? 'text-orange-400' : 'text-gray-400 group-hover:text-orange-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('admin.menu.index') }}"
                    class="nav-link flex items-center gap-3 rounded-xl px-4 py-3.5 transition-all duration-200 group
        {{ request()->routeIs('admin.menu.*') ? 'active bg-white/10 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 transition-colors {{ request()->routeIs('admin.menu.*') ? 'text-orange-400' : 'text-gray-400 group-hover:text-orange-400' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <span class="font-medium">Menu</span>
                </a>

                <a href="{{ route('admin.reservations.index') }}"
                    class="nav-link flex items-center gap-3 rounded-xl px-4 py-3.5 transition-all duration-200 group
        {{ request()->routeIs('admin.reservations.*') ? 'active bg-white/10 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="calendar-check" class="w-5 h-5 transition-colors {{ request()->routeIs('admin.reservations.*') ? 'text-orange-400' : 'text-gray-400 group-hover:text-orange-400' }}"></i>
                    <span class="font-medium">Reservations</span>
                </a>
            </nav>
        </aside>

        {{-- Main --}}
        <main class="flex-1 min-w-0 flex flex-col">
            {{-- Header --}}
            <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between shadow-sm">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 tracking-tight">
                        @yield('title')
                    </h2>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-sm text-gray-400">Dashboard</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-sm text-orange-500 font-medium">@yield('title')</span>
                    </div>
                </div>
                <div class="flex items-center gap-5">
                    <button class="relative p-2 text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                    <div class="h-8 w-px bg-gray-200"></div>
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <p class="font-semibold text-gray-800 text-sm">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center font-bold text-white shadow-lg shadow-orange-500/20">
                            {{ Str::upper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Log out">
                                <i data-lucide="log-out" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <div class="p-8 flex-1">
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>