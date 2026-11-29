@extends('layouts.mahasiswa')
@section('title', 'Dashboard')

@section('content')
@php
    /** @var \App\Models\User $user */
    $user = auth()->user();

    // Peminjaman aktif (pending atau borrowed)
    $activeLoan = $user->loans()
        ->with(['schedule', 'items'])
        ->whereIn('status', ['pending', 'borrowed'])
        ->latest()
        ->first();
@endphp

<div class="space-y-6">

    {{-- ═══════════════════════════════════════════════════
         PAGE HEADER
    ═══════════════════════════════════════════════════ --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
        <p class="text-slate-500 text-sm mt-0.5">
            {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
        </p>
    </div>

    {{-- ═══════════════════════════════════════════════════
         KTM DIGITAL
    ═══════════════════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-primary-700 via-primary-800 to-primary-900 shadow-xl text-white">

        {{-- Decorative circles --}}
        <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-16 -left-10 w-56 h-56 rounded-full bg-white/5"></div>
        <div class="absolute top-6 right-24 w-24 h-24 rounded-full bg-amber-400/10"></div>

        <div class="relative p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                {{-- Identity --}}
                <div class="flex-1 min-w-0">
                    {{-- Badge --}}
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-400/20 border border-amber-400/30 mb-4">
                        <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-amber-400 text-xs font-semibold tracking-wide">KTM Digital</span>
                    </div>

                    {{-- Avatar + Name --}}
                    <div class="flex items-center gap-4 mb-5">
                        <div class="h-14 w-14 rounded-xl bg-amber-400/20 border-2 border-amber-400/40 flex items-center justify-center flex-shrink-0">
                            <span class="text-amber-400 text-2xl font-bold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold leading-tight">{{ $user->name }}</h2>
                            <p class="text-primary-200 text-sm font-mono">{{ $user->npm_or_nip }}</p>
                        </div>
                    </div>

                    {{-- Detail Grid --}}
                    <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                        <div>
                            <p class="text-primary-300 text-xs font-medium uppercase tracking-wider mb-0.5">Kelas</p>
                            <p class="font-semibold">{{ $user->class_name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-primary-300 text-xs font-medium uppercase tracking-wider mb-0.5">No. HP</p>
                            <p class="font-semibold">{{ $user->phone_number }}</p>
                        </div>
                        <div>
                            <p class="text-primary-300 text-xs font-medium uppercase tracking-wider mb-0.5">Email</p>
                            <p class="font-semibold truncate">{{ $user->email }}</p>
                        </div>
                        <div>
                            <p class="text-primary-300 text-xs font-medium uppercase tracking-wider mb-0.5">Status Akun</p>
                            @if($user->is_active)
                                <span class="inline-flex items-center gap-1 text-emerald-400 font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block animate-pulse"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="text-rose-400 font-semibold">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- UG Logo / Watermark --}}
                <div class="flex-shrink-0 flex items-start justify-end">
                    <div class="h-20 w-20 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center">
                        <svg class="w-10 h-10 text-amber-400/60" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- UG Label Bottom --}}
            <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between">
                <span class="text-primary-300 text-xs">Universitas Gunadarma</span>
                <span class="text-primary-300 text-xs font-mono">{{ date('Y') }}</span>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         BANNER PEMINJAMAN AKTIF
    ═══════════════════════════════════════════════════ --}}
    @if($activeLoan)
    <div class="card overflow-hidden border-l-4
        {{ $activeLoan->status === 'pending' ? 'border-amber-500' : 'border-emerald-500' }}">
        <div class="p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @if($activeLoan->status === 'pending')
                            <span class="badge-amber">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1 animate-pulse"></span>
                                Menunggu Verifikasi
                            </span>
                        @else
                            <span class="badge-green">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1"></span>
                                Sedang Dipinjam
                            </span>
                        @endif
                    </div>
                    <p class="text-slate-500 text-sm mb-1">Kode Booking (tunjukkan ke Sekdos):</p>
                    {{-- Loan Code Besar --}}
                    <p class="text-4xl sm:text-5xl font-black tracking-widest font-mono
                        {{ $activeLoan->status === 'pending' ? 'text-amber-600' : 'text-emerald-600' }}">
                        {{ $activeLoan->loan_code }}
                    </p>
                </div>
                <div class="flex-shrink-0 text-right space-y-1">
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-medium">Item Dipinjam</p>
                    <div class="space-y-1">
                        @foreach($activeLoan->items as $item)
                            <p class="text-sm font-medium text-slate-700">{{ $item->name }}</p>
                        @endforeach
                    </div>
                    @if($activeLoan->schedule)
                        <p class="text-xs text-slate-400 mt-2">
                            {{ $activeLoan->schedule->room_name }} —
                            {{ $activeLoan->schedule->start_time }} s/d {{ $activeLoan->schedule->end_time }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
        <div class="px-5 pb-4 sm:px-6">
            <a href="{{ route('mahasiswa.loans.show', $activeLoan) }}" class="text-sm font-medium text-primary-700 hover:text-primary-800 hover:underline">
                Lihat detail peminjaman →
            </a>
        </div>
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════════
         JADWAL KULIAH HARI INI
    ═══════════════════════════════════════════════════ --}}
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-slate-800">Jadwal Kuliah Hari Ini</h2>
            <span class="badge-purple">{{ $user->class_name }}</span>
        </div>

        @if($schedules->isEmpty())
            <div class="card p-8 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-slate-400 font-medium">Tidak ada jadwal untuk hari ini.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($schedules as $schedule)
                @php
                    $isAbsent = $schedule->lecturer_status === 'absent';
                    $isRescheduled = $schedule->lecturer_status === 'rescheduled';
                    $hasActiveLoan = (bool) $activeLoan;
                    $canBorrow = !$isAbsent && !$hasActiveLoan;

                    // Cek waktu (bypass jika config aktif)
                    $bypassTime = config('demo.bypass_time_check', false);
                    $withinTime = false;
                    if (!$bypassTime) {
                        $now = \Carbon\Carbon::now();
                        $start = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->start_time)->subMinutes(30);
                        $end   = \Carbon\Carbon::createFromFormat('H:i:s', $schedule->end_time);
                        $withinTime = $now->between($start, $end);
                    } else {
                        $withinTime = true;
                    }

                    $btnDisabled = !$canBorrow || !$withinTime;
                @endphp
                <div class="card p-5 hover:shadow-md transition-shadow">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">

                        {{-- Time Column --}}
                        <div class="flex-shrink-0 text-center sm:w-28">
                            <div class="inline-flex flex-col items-center px-4 py-2 rounded-xl
                                {{ $isAbsent ? 'bg-rose-50 border border-rose-100' : 'bg-primary-50 border border-primary-100' }}">
                                <span class="text-xs font-medium {{ $isAbsent ? 'text-rose-500' : 'text-primary-500' }} uppercase tracking-wider">Waktu</span>
                                <span class="text-sm font-bold {{ $isAbsent ? 'text-rose-700' : 'text-primary-700' }} mt-0.5 font-mono whitespace-nowrap">
                                    {{ \Illuminate\Support\Str::substr($schedule->start_time, 0, 5) }}–{{ \Illuminate\Support\Str::substr($schedule->end_time, 0, 5) }}
                                </span>
                            </div>
                        </div>

                        {{-- Schedule Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <h3 class="text-base font-semibold text-slate-900">{{ $schedule->subject_name }}</h3>
                                @if($isAbsent)
                                    <span class="badge-rose">Dosen Tidak Hadir</span>
                                @elseif($isRescheduled)
                                    <span class="badge-amber">Dijadwal Ulang</span>
                                @else
                                    <span class="badge-green">Dosen Hadir</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-500">{{ $schedule->lecturer_name }}</p>
                            <div class="flex flex-wrap gap-3 mt-2">
                                <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    {{ $schedule->room_name }}
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $schedule->class_name }}
                                </span>
                            </div>
                        </div>

                        {{-- Action Button --}}
                        <div class="flex-shrink-0">
                            @if($isAbsent)
                                <button disabled class="btn-primary opacity-50 cursor-not-allowed">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    Kelas Kosong
                                </button>
                            @elseif($hasActiveLoan)
                                <span class="badge-amber text-xs py-1 px-3">Ada Pinjaman Aktif</span>
                            @elseif(!$withinTime)
                                <span class="badge-slate text-xs py-1 px-3">Di Luar Jam</span>
                            @else
                                <a href="{{ route('mahasiswa.loans.create') }}?schedule_id={{ $schedule->id }}"
                                   class="btn-primary">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                    Pinjam Inventaris
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
