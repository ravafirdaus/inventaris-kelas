@extends('layouts.sekdos')
@section('title', 'Laporan Peminjaman')
@section('page-title', 'Laporan Peminjaman')
@section('page-subtitle', 'Filter riwayat peminjaman dan ekspor laporan CSV.')

@section('content')
@php
    $statusLabels = [
        'pending'  => 'Menunggu',
        'borrowed' => 'Dipinjam',
        'returned' => 'Dikembalikan',
        'rejected' => 'Ditolak',
    ];
@endphp

<div class="space-y-6">

    {{-- Filter & Export Card --}}
    <div class="card p-5">
        <form method="GET" action="{{ route('sekdos.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <div>
                <label class="form-label text-xs">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input py-2 text-sm">
            </div>
            <div>
                <label class="form-label text-xs">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input py-2 text-sm">
            </div>
            <div>
                <label class="form-label text-xs">Ruangan</label>
                <select name="room_name" class="form-input py-2 text-sm">
                    <option value="">Semua Ruangan</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room }}" {{ request('room_name') === $room ? 'selected' : '' }}>{{ $room }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label text-xs">Status</label>
                <select name="status" class="form-input py-2 text-sm">
                    <option value="">Semua Status</option>
                    @foreach($statusLabels as $val => $label)
                        <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="submit" class="btn-primary py-2 flex-1 justify-center">Filter</button>
                <a href="{{ route('sekdos.reports.export-csv', request()->query()) }}"
                   class="btn-secondary py-2 border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100"
                   title="Ekspor ke CSV">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    CSV
                </a>
            </div>
        </form>

        @if(request()->hasAny(['date_from', 'date_to', 'room_name', 'status']) && array_filter(request()->only(['date_from', 'date_to', 'room_name', 'status'])))
        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Menampilkan <strong class="text-slate-800">{{ $loans->total() }}</strong> hasil filter.</span>
            <a href="{{ route('sekdos.reports.index') }}" class="text-primary-700 hover:underline font-medium">Reset Filter</a>
        </div>
        @endif
    </div>

    {{-- Table Card --}}
    <div class="card overflow-hidden">
        @if($loans->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <p class="text-slate-400 font-medium">Tidak ada data peminjaman sesuai filter.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <th class="text-left px-5 py-3.5 font-semibold">Kode</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Peminjam</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Ruang & Jadwal</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Item</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Status</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Waktu Pinjam / Kembali</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($loans as $loan)
                        @php
                            $badgeClass = match($loan->status) {
                                'pending'  => 'badge-amber',
                                'borrowed' => 'badge-green',
                                'returned' => 'badge-slate',
                                'rejected' => 'badge-rose',
                                default    => 'badge-slate',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <a href="{{ route('sekdos.loans.show', $loan) }}" class="font-bold font-mono text-primary-700 hover:underline">
                                    {{ $loan->loan_code }}
                                </a>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $loan->created_at->format('d/m/Y') }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $loan->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $loan->user->npm_or_nip ?? '-' }} · {{ $loan->user->class_name ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-800">{{ $loan->schedule->room_name ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $loan->schedule->subject_name ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600 max-w-xs">
                                {{ $loan->items->pluck('name')->join(', ') ?: '-' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="{{ $badgeClass }}">{{ $statusLabels[$loan->status] ?? $loan->status }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                <p>Pinjam: {{ $loan->borrowed_at?->format('d/m H:i') ?? '—' }}</p>
                                <p>Kembali: {{ $loan->returned_at?->format('d/m H:i') ?? '—' }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500 max-w-xs">
                                {{ $loan->return_condition_note ?: '—' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($loans->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $loans->links() }}
            </div>
            @endif
        @endif
    </div>

</div>
@endsection
