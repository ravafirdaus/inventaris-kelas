@extends('layouts.sekdos')
@section('title', 'Semua Peminjaman')
@section('page-title', 'Semua Peminjaman')
@section('page-subtitle', 'Daftar seluruh pengajuan dan riwayat peminjaman inventaris.')

@section('content')
@php
    $statusLabels = [
        'pending'  => 'Menunggu',
        'borrowed' => 'Dipinjam',
        'returned' => 'Dikembalikan',
        'rejected' => 'Ditolak',
    ];
@endphp

<div class="card overflow-hidden">
    @if($loans->isEmpty())
        <div class="p-12 text-center">
            <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-slate-400 font-medium">Belum ada data peminjaman.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <th class="text-left px-5 py-3.5 font-semibold">Kode</th>
                        <th class="text-left px-5 py-3.5 font-semibold">Peminjam</th>
                        <th class="text-left px-5 py-3.5 font-semibold">Jadwal & Ruangan</th>
                        <th class="text-left px-5 py-3.5 font-semibold">Item</th>
                        <th class="text-left px-5 py-3.5 font-semibold">Status</th>
                        <th class="text-left px-5 py-3.5 font-semibold">Tanggal</th>
                        <th class="text-right px-5 py-3.5 font-semibold">Aksi</th>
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
                            <span class="font-bold font-mono text-primary-700">{{ $loan->loan_code }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-900">{{ $loan->user->name ?? '-' }}</p>
                            <p class="text-xs text-slate-400">{{ $loan->user->npm_or_nip ?? '-' }} · {{ $loan->user->class_name ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-slate-800">{{ $loan->schedule->subject_name ?? '-' }}</p>
                            <p class="text-xs text-slate-400">{{ $loan->schedule->room_name ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-600 max-w-xs">
                            {{ $loan->items->pluck('name')->join(', ') ?: '-' }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="{{ $badgeClass }}">{{ $statusLabels[$loan->status] ?? $loan->status }}</span>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                            {{ $loan->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('sekdos.loans.show', $loan) }}" class="btn-secondary text-xs py-1.5 px-3">
                                Detail
                            </a>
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
@endsection
