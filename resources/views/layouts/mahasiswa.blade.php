<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventaris Kelas') — Universitas Gunadarma</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-sans antialiased">

{{-- ═══════════════════════════════════════════════════════════════
     NAVBAR
═══════════════════════════════════════════════════════════════ --}}
<nav class="sticky top-0 z-30 w-full bg-primary-700 shadow-lg" x-data="{ open: false }">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            {{-- Branding --}}
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="flex items-center gap-3 min-w-0">
                {{-- Logo UG (placeholder icon) --}}
                <div class="flex-shrink-0 h-9 w-9 rounded-lg bg-amber-400 flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-white font-bold text-sm leading-tight truncate">Inventaris Kelas</p>
                    <p class="text-primary-200 text-xs truncate hidden sm:block">Universitas Gunadarma</p>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex md:items-center md:gap-1">
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </span>
                </a>
                <a href="{{ route('mahasiswa.loans.index') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('mahasiswa.loans.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Riwayat Pinjam
                    </span>
                </a>
            </div>

            {{-- User + Logout (Desktop) --}}
            <div class="hidden md:flex items-center gap-3">
                <div class="text-right">
                    <p class="text-white text-sm font-semibold leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-primary-200 text-xs">{{ auth()->user()->class_name ?? 'Mahasiswa' }}</p>
                </div>
                <div class="h-8 w-8 rounded-full bg-amber-400 flex items-center justify-center flex-shrink-0">
                    <span class="text-primary-900 font-bold text-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-lg border border-primary-500 text-primary-100 text-sm
                                   hover:bg-primary-800 hover:text-white transition-colors">
                        Keluar
                    </button>
                </form>
            </div>

            {{-- Hamburger (Mobile) --}}
            <button @click="open = !open"
                    class="md:hidden rounded-lg p-2 text-primary-100 hover:bg-primary-800 transition-colors">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition class="md:hidden border-t border-primary-800 bg-primary-700" style="display:none">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                      {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('mahasiswa.loans.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                      {{ request()->routeIs('mahasiswa.loans.*') ? 'bg-primary-800 text-white' : 'text-primary-100 hover:bg-primary-800 hover:text-white' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Riwayat Pinjam
            </a>

            {{-- User info + logout --}}
            <div class="border-t border-primary-600 pt-3 mt-3">
                <div class="flex items-center gap-3 px-3 mb-3">
                    <div class="h-9 w-9 rounded-full bg-amber-400 flex items-center justify-center flex-shrink-0">
                        <span class="text-primary-900 font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="text-white text-sm font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-primary-200 text-xs">{{ auth()->user()->npm_or_nip }} · {{ auth()->user()->class_name }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg
                                   text-primary-100 text-sm hover:bg-primary-800 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- ═══════════════════════════════════════════════════════════════
     Flash Messages
═══════════════════════════════════════════════════════════════ --}}
@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
     class="fixed top-20 right-4 z-50 max-w-sm w-full">
    <div class="card p-4 border-l-4 border-emerald-500 flex items-start gap-3 shadow-lg">
        <svg class="w-5 h-5 text-emerald-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-emerald-800">Berhasil</p>
            <p class="text-sm text-emerald-700 mt-0.5">{{ session('success') }}</p>
        </div>
        <button @click="show = false" class="text-slate-400 hover:text-slate-600 flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
</div>
@endif

@if($errors->any() && !$errors->hasBag('default'))
<div x-data="{ show: true }" x-show="show" x-transition
     class="fixed top-20 right-4 z-50 max-w-sm w-full">
    <div class="card p-4 border-l-4 border-rose-500 flex items-start gap-3 shadow-lg">
        <svg class="w-5 h-5 text-rose-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-rose-800">Ada Kesalahan</p>
            @foreach($errors->all() as $error)
                <p class="text-sm text-rose-700 mt-0.5">{{ $error }}</p>
            @endforeach
        </div>
        <button @click="show = false" class="text-slate-400 hover:text-slate-600 flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
</div>
@endif

{{-- ═══════════════════════════════════════════════════════════════
     Page Content
═══════════════════════════════════════════════════════════════ --}}
<main class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    @yield('content')
</main>

{{-- Alpine.js CDN (dev convenience; in prod use npm install alpinejs) --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html>
