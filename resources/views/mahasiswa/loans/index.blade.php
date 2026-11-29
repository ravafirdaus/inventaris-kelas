@extends('layouts.mahasiswa')
@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Riwayat Peminjaman</h1>
            <p class="text-slate-500 text-sm mt-0.5">Semua pengajuan peminjaman inventaris Anda.</p>
        </div>
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn-secondary self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Dashboard
        </a>
    </div>

    {{-- Table / Cards --}}
    @if($loans->isEmpty())
        <div class="card p-12 text-center">
            <svg class="w-14 h-14 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-slate-500 font-medium text-lg">Belum ada peminjaman</p>
            <p class="text-slate-400 text-sm mt-1">Peminjaman baru akan muncul di sini.</p>
        </div>
    @else

    {{-- Mobile: Card List --}}
    <div class="block sm:hidden space-y-3">
        @foreach($loans as $loan)
        @php
            $badgeClass = match($loan->status) {
                'pending'  => 'badge-amber',
                'borrowed' => 'badge-green',
                'returned' => 'badge-slate',
                'rejected' => 'badge-rose',
                default    => 'badge-slate',
            };
            $statusLabel = match($loan->status) {
                'pending'  => 'Menunggu',
                'borrowed' => 'Dipinjam',
                'returned' => 'Dikembalikan',
                'rejected' => 'Ditolak',
                default    => $loan->status,
            };
        @endphp
        <div class="card p-4">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div>
                    <p class="font-bold text-primary-700 font-mono text-lg">{{ $loan->loan_code }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $loan->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <span class="{{ $badgeClass }}">{{ $statusLabel }}</span>
            </div>
            <div class="space-y-1.5 text-sm text-slate-600">
                <p class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    {{ $loan->schedule->subject_name ?? '-' }} ({{ $loan->schedule->room_name ?? '' }})
                </p>
                <p class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 10V7"/></svg>
                    {{ $loan->items->pluck('name')->join(', ') ?: '-' }}
                </p>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100">
                <a href="{{ route('mahasiswa.loans.show', $loan) }}"
                   class="text-sm font-medium text-primary-700 hover:text-primary-800">
                    Lihat Detail →
                </a>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Desktop: Table --}}
    <div class="card overflow-hidden hidden sm:block">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50">
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Kode Pinjam</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Jadwal / Ruangan</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Item</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3.5 font-semibold text-slate-600 text-xs uppercase tracking-wider">Tanggal</th>
                        <th class="px-5 py-3.5"></th>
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
                        $statusLabel = match($loan->status) {
                            'pending'  => 'Menunggu',
                            'borrowed' => 'Dipinjam',
                            'returned' => 'Dikembalikan',
                            'rejected' => 'Ditolak',
                            default    => $loan->status,
                        };
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-5 py-4">
                            <span class="font-bold font-mono text-primary-700 tracking-wider">
                                {{ $loan->loan_code }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-slate-800">{{ $loan->schedule->subject_name ?? '-' }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $loan->schedule->room_name ?? '' }} · {{ $loan->schedule ? \Illuminate\Support\Str::substr($loan->schedule->start_time, 0, 5).'–'.\Illuminate\Support\Str::substr($loan->schedule->end_time, 0, 5) : '' }}</p>
                        </td>
                        <td class="px-5 py-4 text-slate-600 max-w-xs">
                            {{ $loan->items->pluck('name')->join(', ') ?: '-' }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="{{ $badgeClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="px-5 py-4 text-slate-500">
                            {{ $loan->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-5 py-4">
                            <a href="{{ route('mahasiswa.loans.show', $loan) }}"
                               class="text-sm font-medium text-primary-700 hover:text-primary-800 hover:underline whitespace-nowrap">
                                Detail →
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($loans->hasPages())
        <div class="px-5 py-4 border-t border-slate-200">
            {{ $loans->links() }}
        </div>
        @endif
    </div>

    {{-- Mobile Pagination --}}
    @if($loans->hasPages())
    <div class="block sm:hidden">
        {{ $loans->links() }}
    </div>
    @endif

    @endif

</div>
@endsection
