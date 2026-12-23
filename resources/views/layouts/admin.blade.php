<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Soket Plus Backoffice Management')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #0f172a;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">

    <!-- 1. Desktop & Laptop Sidebar (Fixed to viewport: always dark, never spills, never cuts off) -->
    <aside class="hidden md:flex fixed inset-y-0 left-0 w-64 h-screen z-30 flex-col bg-slate-900 text-slate-300 border-r border-slate-800 shadow-xl">
        @include('layouts.admin-sidebar', ['isMobile' => false])
    </aside>

    <!-- 2. Mobile Drawer Sidebar (Opens via hamburger on phone screens < 768px) -->
    <div x-show="sidebarOpen" x-cloak class="md:hidden fixed inset-0 z-50 flex">
        <!-- Dark Backdrop Overlay -->
        <div @click="sidebarOpen = false" class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs transition-opacity"></div>
        <!-- Slide-in Drawer -->
        <aside class="relative flex flex-col w-72 max-w-[85%] bg-slate-900 text-slate-300 shadow-2xl z-10 h-full border-r border-slate-800">
            @include('layouts.admin-sidebar', ['isMobile' => true])
        </aside>
    </div>

    <!-- 3. Main Work Area (Offset by md:pl-64 for fixed sidebar, natural window scroll) -->
    <div class="md:pl-64 flex flex-col min-h-screen bg-slate-100">
            
            <!-- Top Navbar -->
            <header class="h-20 bg-white border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20 shadow-xs">
                <div class="flex items-center gap-3">
                    <!-- Hamburger Toggle Button (Mobile only < 768px) -->
                    <button 
                        @click="sidebarOpen = !sidebarOpen" 
                        type="button" 
                        class="md:hidden p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition"
                        aria-label="Toggle Navigation Menu"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <h1 class="text-base sm:text-lg font-black text-slate-900 tracking-tight truncate">
                        @yield('page_title', 'Backoffice')
                    </h1>
                </div>

                <!-- Admin User Profile & Store Link -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.notifications.index') }}" class="relative p-2 text-slate-500 hover:text-electric-600 hover:bg-slate-100 rounded-xl transition">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        @if(Auth::guard('admin')->user()->unreadNotifications->count() > 0)
                            <span class="absolute top-1 right-1 flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('home') }}" target="_blank" class="hidden md:flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                        <i data-lucide="store" class="w-3.5 h-3.5 text-electric-600"></i>
                        <span>Storefront</span>
                    </a>

                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-black text-slate-900 leading-tight">
                                {{ Auth::guard('admin')->user()->name ?? 'Administrator' }}
                            </div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                {{ Auth::guard('admin')->user()?->role_label ?? 'Staff' }}
                            </div>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center font-black text-xs shadow-xs">
                            {{ strtoupper(substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Alerts -->
            @if(session('success'))
                <div class="mx-4 sm:mx-8 mt-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-2xl flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mx-4 sm:mx-8 mt-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold rounded-2xl flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Content -->
            <main class="flex-1 p-4 sm:p-8 space-y-8">
                @yield('content')
            </main>

        </div>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.refreshIcons) window.refreshIcons();
        });
    </script>
</body>
</html>
