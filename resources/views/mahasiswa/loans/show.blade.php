@extends('layouts.mahasiswa')
@section('title', 'Detail Peminjaman')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('mahasiswa.loans.index') }}"
           class="p-2 rounded-lg text-slate-500 hover:bg-slate-200 hover:text-slate-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Detail Peminjaman</h1>
            <p class="text-slate-500 text-sm font-mono">{{ $loan->loan_code }}</p>
        </div>
    </div>

    {{-- Status Banner --}}
    @php
        $bannerColor = match($loan->status) {
            'pending'  => 'bg-amber-50 border-amber-400 text-amber-800',
            'borrowed' => 'bg-emerald-50 border-emerald-400 text-emerald-800',
            'returned' => 'bg-slate-100 border-slate-300 text-slate-700',
            'rejected' => 'bg-rose-50 border-rose-400 text-rose-800',
            default    => 'bg-slate-100 border-slate-300 text-slate-700',
        };
        $statusLabel = match($loan->status) {
            'pending'  => 'Menunggu Verifikasi Sekdos',
            'borrowed' => 'Sedang Dipinjam',
            'returned' => 'Sudah Dikembalikan',
            'rejected' => 'Ditolak',
            default    => ucfirst($loan->status),
        };
        $codeColor = match($loan->status) {
            'pending'  => 'text-amber-600',
            'borrowed' => 'text-emerald-600',
            'returned' => 'text-slate-600',
            'rejected' => 'text-rose-600',
            default    => 'text-slate-700',
        };
    @endphp
    <div class="card overflow-hidden border-l-4 {{ $bannerColor }}">
        <div class="p-5 sm:p-6">
            <p class="text-xs font-semibold uppercase tracking-widest opacity-70 mb-1">Status Peminjaman</p>
            <p class="text-lg font-bold mb-3">{{ $statusLabel }}</p>
            <p class="text-xs font-medium opacity-60 mb-1">Kode Booking</p>
            <p class="text-5xl font-black tracking-widest font-mono {{ $codeColor }}">
                {{ $loan->loan_code }}
            </p>
            @if(in_array($loan->status, ['pending', 'borrowed']))
                <p class="text-xs mt-3 opacity-60">Tunjukkan kode ini kepada petugas Sekdos.</p>
            @endif
        </div>
    </div>

    {{-- Info Cards Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        {{-- Jadwal --}}
        <div class="card p-5">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Jadwal Kelas</h3>
            @if($loan->schedule)
                <p class="font-semibold text-slate-900">{{ $loan->schedule->subject_name }}</p>
                <p class="text-sm text-slate-500 mt-0.5">{{ $loan->schedule->lecturer_name }}</p>
                <div class="mt-3 space-y-1.5 text-sm text-slate-600">
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        {{ $loan->schedule->room_name }}
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $loan->schedule->day_of_week }}, {{ \Illuminate\Support\Str::substr($loan->schedule->start_time, 0, 5) }} – {{ \Illuminate\Support\Str::substr($loan->schedule->end_time, 0, 5) }}
                    </p>
                </div>
            @else
                <p class="text-sm text-slate-400 italic">Data jadwal tidak tersedia.</p>
            @endif
        </div>

        {{-- Waktu --}}
        <div class="card p-5">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Timeline</h3>
            <div class="space-y-2.5">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Diajukan</span>
                    <span class="font-medium text-slate-800">{{ $loan->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Diserahkan</span>
                    <span class="font-medium text-slate-800">{{ $loan->borrowed_at?->format('d/m/Y H:i') ?? '—' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Dikembalikan</span>
                    <span class="font-medium text-slate-800">{{ $loan->returned_at?->format('d/m/Y H:i') ?? '—' }}</span>
                </div>
                @if($loan->verifier)
                <div class="flex justify-between text-sm pt-2 border-t border-slate-100">
                    <span class="text-slate-500">Diverifikasi oleh</span>
                    <span class="font-medium text-slate-800">{{ $loan->verifier->name }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Item Dipinjam --}}
    <div class="card p-5">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Item yang Dipinjam</h3>
        @if($loan->items->isEmpty())
            <p class="text-sm text-slate-400 italic">Tidak ada item tercatat.</p>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach($loan->items as $item)
                <li class="flex items-center justify-between py-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $item->name }}</p>
                        <p class="text-xs text-slate-400 font-mono">{{ $item->item_code }}</p>
                    </div>
                    @php
                        $itemBadge = match($item->status) {
                            'available'   => 'badge-green',
                            'borrowed'    => 'badge-amber',
                            'maintenance' => 'badge-rose',
                            default       => 'badge-slate',
                        };
                        $itemLabel = match($item->status) {
                            'available'   => 'Tersedia',
                            'borrowed'    => 'Dipinjam',
                            'maintenance' => 'Perawatan',
                            default       => ucfirst($item->status),
                        };
                    @endphp
                    <span class="{{ $itemBadge }}">{{ $itemLabel }}</span>
                </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Catatan Pengembalian --}}
    @if($loan->return_condition_note)
    <div class="card p-5">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Catatan Petugas</h3>
        <p class="text-sm text-slate-700 leading-relaxed">{{ $loan->return_condition_note }}</p>
    </div>
    @endif

</div>
@endsection
