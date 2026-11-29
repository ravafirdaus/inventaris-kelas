@extends('layouts.sekdos')
@section('title', 'Detail Peminjaman ' . $loan->loan_code)
@section('page-title', 'Detail Peminjaman')
@section('page-subtitle', $loan->loan_code)

@section('content')
@php
    $badgeClass = match($loan->status) {
        'pending'  => 'badge-amber',
        'borrowed' => 'badge-green',
        'returned' => 'badge-slate',
        'rejected' => 'badge-rose',
        default    => 'badge-slate',
    };
    $statusLabel = match($loan->status) {
        'pending'  => 'Menunggu Verifikasi',
        'borrowed' => 'Sedang Dipinjam',
        'returned' => 'Dikembalikan',
        'rejected' => 'Ditolak',
        default    => ucfirst($loan->status),
    };
@endphp

<div class="max-w-4xl space-y-6">
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('sekdos.dashboard') }}" class="btn-secondary text-xs py-2 px-3">
            ← Kembali ke Dashboard
        </a>
        <span class="{{ $badgeClass }} text-sm px-3 py-1">{{ $statusLabel }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="card p-5 space-y-2">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Informasi Peminjam</h3>
            <p class="text-base font-bold text-slate-900">{{ $loan->user->name ?? '-' }}</p>
            <p class="text-sm text-slate-600">NPM/NIP: <span class="font-mono">{{ $loan->user->npm_or_nip ?? '-' }}</span></p>
            <p class="text-sm text-slate-600">Kelas: {{ $loan->user->class_name ?? '-' }}</p>
            <p class="text-sm text-slate-600">No. HP: {{ $loan->phone_number }}</p>
        </div>

        <div class="card p-5 space-y-2">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Jadwal & Waktu</h3>
            <p class="text-base font-bold text-slate-900">{{ $loan->schedule->subject_name ?? '-' }}</p>
            <p class="text-sm text-slate-600">Ruangan: {{ $loan->schedule->room_name ?? '-' }}</p>
            <p class="text-sm text-slate-600">Dosen: {{ $loan->schedule->lecturer_name ?? '-' }}</p>
            <p class="text-xs text-slate-400 pt-1">
                Diajukan: {{ $loan->created_at->format('d/m/Y H:i') }}
                @if($loan->borrowed_at) · Diserahkan: {{ $loan->borrowed_at->format('d/m/Y H:i') }} @endif
                @if($loan->returned_at) · Kembali: {{ $loan->returned_at->format('d/m/Y H:i') }} @endif
            </p>
        </div>
    </div>

    <div class="card p-5">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Item Dipinjam</h3>
        <ul class="divide-y divide-slate-100">
            @foreach($loan->items as $item)
            <li class="py-2.5 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-800">{{ $item->name }}</p>
                    <p class="text-xs font-mono text-slate-400">{{ $item->item_code }}</p>
                </div>
                <span class="{{ $item->status === 'available' ? 'badge-green' : ($item->status === 'borrowed' ? 'badge-amber' : 'badge-rose') }}">
                    {{ ucfirst($item->status) }}
                </span>
            </li>
            @endforeach
        </ul>
    </div>

    @if($loan->return_condition_note)
    <div class="card p-5">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Catatan Kondisi / Penolakan</h3>
        <p class="text-sm text-slate-700">{{ $loan->return_condition_note }}</p>
    </div>
    @endif

    @if($loan->status === 'pending')
    <div class="card p-5 flex flex-wrap gap-3">
        <form method="POST" action="{{ route('sekdos.loans.approve', $loan) }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn-primary">✓ Verifikasi & Serahkan Barang</button>
        </form>
        <form method="POST" action="{{ route('sekdos.loans.reject', $loan) }}" class="flex-1 flex gap-2">
            @csrf @method('PATCH')
            <input type="text" name="return_condition_note" placeholder="Alasan penolakan (opsional)" class="form-input py-2">
            <button type="submit" class="btn-danger flex-shrink-0">✗ Tolak</button>
        </form>
    </div>
    @elseif($loan->status === 'borrowed')
    <div class="card p-5">
        <h3 class="text-sm font-bold text-slate-900 mb-3">Proses Pengembalian Barang</h3>
        <form method="POST" action="{{ route('sekdos.loans.return', $loan) }}" class="space-y-4">
            @csrf @method('PATCH')
            <div>
                <label class="form-label text-xs">Tandai Item Rusak (opsional)</label>
                <div class="space-y-2 mt-1">
                    @foreach($loan->items as $item)
                    <label class="flex items-center gap-2.5 text-sm text-slate-700">
                        <input type="checkbox" name="damaged_inventory_ids[]" value="{{ $item->id }}" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        <span>{{ $item->name }} ({{ $item->item_code }})</span>
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="form-label text-xs">Catatan Kondisi (opsional)</label>
                <textarea name="return_condition_note" rows="2" class="form-input" placeholder="Kondisi barang saat dikembalikan..."></textarea>
            </div>
            <button type="submit" class="btn-primary">Konfirmasi Pengembalian</button>
        </form>
    </div>
    @endif
</div>
@endsection
