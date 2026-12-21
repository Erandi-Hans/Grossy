<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Grossy Food City POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 min-h-dvh antialiased" x-data="{ sidebarOpen: false }">

    <!-- Mobile Backdrop -->
    <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs lg:hidden"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 flex flex-col transition-transform duration-200 lg:translate-x-0">
        <div class="h-16 px-5 flex items-center gap-2.5 border-b border-slate-100">
            <img src="{{ asset('images/logo.png') }}" alt="Grossy Food City" class="h-8 w-8 object-contain">
            <span class="text-base font-extrabold tracking-tight">Grossy <span
                    class="text-emerald-600">POS</span></span>
        </div>

        <nav class="flex-1 p-4 space-y-1 text-sm font-semibold">
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">
                Dashboard
            </a>

            @if (\Illuminate\Support\Facades\Auth::user()?->role === 'admin')
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    Users
                </a>
            @endif

            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400">
                <span>Stocks</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100">Soon</span>
            </div>

            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400">
                <span>Customers</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100">Soon</span>
            </div>
        </nav>

        <div class="p-4 border-t border-slate-100 space-y-2">
            <div class="px-3 py-2 rounded-xl bg-slate-50">
                <p class="text-xs font-bold text-slate-900 truncate">
                    {{ \Illuminate\Support\Facades\Auth::user()?->name }}
                </p>
                <p class="text-[11px] uppercase tracking-wider font-bold text-emerald-600">
                    {{ \Illuminate\Support\Facades\Auth::user()?->role }}
                </p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full px-3.5 py-2 rounded-xl text-left text-xs font-bold text-red-600 hover:bg-red-50 transition cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="lg:pl-64 min-h-dvh flex flex-col">
        <header
            class="h-16 bg-white/90 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    &#9776;
                </button>
                <h1 class="text-base sm:text-lg font-extrabold text-slate-900">@yield('header', 'Dashboard')</h1>
            </div>
            @yield('header-action')
        </header>

        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto space-y-5">
            @if (session('status'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>

</html>