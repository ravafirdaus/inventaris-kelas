<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Sekdos') — Inventaris Kelas UG</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-sans antialiased"
      x-data="{ sidebarOpen: false }"
      @keydown.escape.window="sidebarOpen = false">

{{-- ══════════════════════════════════════════════════════════
     MOBILE SIDEBAR BACKDROP
══════════════════════════════════════════════════════════ --}}
<div x-show="sidebarOpen"
     x-transition:enter="transition-opacity ease-linear duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"
     @click="sidebarOpen = false"
     style="display:none"></div>

{{-- ══════════════════════════════════════════════════════════
     SIDEBAR
══════════════════════════════════════════════════════════ --}}
<aside
    class="fixed inset-y-0 left-0 z-50 w-64 bg-primary-700 flex flex-col
           transform transition-transform duration-200 ease-in-out
           lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

    {{-- Branding --}}
    <div class="flex items-center gap-3 h-16 px-5 border-b border-primary-600 flex-shrink-0">
        <div class="h-8 w-8 rounded-lg bg-amber-400 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-primary-900" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-white text-sm font-bold leading-tight">Inventaris Kelas</p>
            <p class="text-primary-200 text-xs truncate">Universitas Gunadarma</p>
        </div>
    </div>

    {{-- Role Badge --}}
    <div class="px-5 py-3 border-b border-primary-600 flex-shrink-0">
        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-400 uppercase tracking-wider">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            Panel {{ ucfirst(auth()->user()->role) }}
        </span>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">

        @php
        $navItems = [
            ['route' => 'sekdos.dashboard',         'icon' => 'home',      'label' => 'Dashboard'],
            ['route' => 'sekdos.schedules.index',   'icon' => 'calendar',  'label' => 'Jadwal & Status Dosen'],
            ['route' => 'sekdos.inventories.index', 'icon' => 'package',   'label' => 'Inventaris'],
            ['route' => 'sekdos.loans.index',       'icon' => 'clipboard', 'label' => 'Semua Peminjaman'],
            ['route' => 'sekdos.reports.index',     'icon' => 'chart',     'label' => 'Laporan'],
        ];
        @endphp

        @foreach($navItems as $item)
        @php
            $isActive = request()->routeIs($item['route']) || request()->routeIs($item['route'].'.*');
        @endphp
        <a href="{{ route($item['route']) }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                  {{ $isActive ? 'bg-white/15 text-white' : 'text-primary-100 hover:bg-white/10 hover:text-white' }}">
            @if($item['icon'] === 'home')
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            @elseif($item['icon'] === 'calendar')
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            @elseif($item['icon'] === 'package')
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 10V7"/></svg>
            @elseif($item['icon'] === 'clipboard')
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            @elseif($item['icon'] === 'chart')
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            @endif
            <span>{{ $item['label'] }}</span>
            @if($isActive)
            <span class="ml-auto w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0"></span>
            @endif
        </a>
        @endforeach
    </nav>

    {{-- User Info & Logout --}}
    <div class="flex-shrink-0 border-t border-primary-600 p-4">
        <div class="flex items-center gap-3 mb-3">
            <div class="h-9 w-9 rounded-xl bg-amber-400 flex items-center justify-center flex-shrink-0">
                <span class="text-primary-900 font-bold text-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
            <div class="min-w-0">
                <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                <p class="text-primary-300 text-xs truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-lg
                           text-primary-200 text-sm hover:bg-white/10 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>

{{-- ══════════════════════════════════════════════════════════
     MAIN CONTENT AREA
══════════════════════════════════════════════════════════ --}}
<div class="lg:pl-64 flex flex-col min-h-full">

    {{-- Topbar --}}
    <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200 flex items-center px-4 sm:px-6 gap-4 shadow-sm">
        {{-- Hamburger --}}
        <button @click="sidebarOpen = true"
                class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
        </button>

        {{-- Page Title --}}
        <div class="flex-1 min-w-0">
            <h1 class="text-lg font-bold text-slate-900 truncate">@yield('page-title', 'Dashboard')</h1>
            @hasSection('page-subtitle')
            <p class="text-xs text-slate-500 truncate hidden sm:block">@yield('page-subtitle')</p>
            @endif
        </div>

        {{-- Right Side --}}
        <div class="flex items-center gap-3 flex-shrink-0">
            @yield('topbar-actions')
            <div class="hidden sm:flex items-center gap-2 text-right">
                <div>
                    <p class="text-sm font-semibold text-slate-800 leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400">{{ ucfirst(auth()->user()->role) }}</p>
                </div>
                <div class="h-8 w-8 rounded-lg bg-primary-700 flex items-center justify-center">
                    <span class="text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
         class="fixed top-20 right-4 z-50 max-w-sm w-full" style="display:none">
        <div class="card p-4 border-l-4 border-emerald-500 flex items-start gap-3 shadow-lg">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-emerald-800">Berhasil</p>
                <p class="text-sm text-emerald-700 mt-0.5">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div x-data="{ show: true }" x-show="show" x-transition
         class="fixed top-20 right-4 z-50 max-w-sm w-full" style="display:none">
        <div class="card p-4 border-l-4 border-rose-500 flex items-start gap-3 shadow-lg">
            <svg class="w-5 h-5 text-rose-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-rose-800">Terjadi Kesalahan</p>
                @foreach($errors->all() as $error)
                    <p class="text-sm text-rose-700">{{ $error }}</p>
                @endforeach
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
    @endif

    {{-- Page Content --}}
    <main class="flex-1 p-4 sm:p-6">
        @yield('content')
    </main>

    <footer class="text-center text-xs text-slate-400 py-4">
        &copy; {{ date('Y') }} Universitas Gunadarma — Sistem Inventaris Kelas
    </footer>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
