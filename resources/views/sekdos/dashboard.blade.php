@extends('layouts.sekdos')
@section('title', 'Dashboard Sekdos')
@section('page-title', 'Dashboard')
@section('page-subtitle', \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y'))

@section('content')

{{-- ═══════════════════════════════════════════════════════════
     STAT CARDS
═══════════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    {{-- Tersedia --}}
    <div class="card p-5">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tersedia</p>
                <p class="text-3xl font-black text-emerald-600">{{ $availableItems }}</p>
                <p class="text-xs text-slate-400 mt-1">item siap pakai</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    {{-- Dipinjam --}}
    <div class="card p-5">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Dipinjam</p>
                <p class="text-3xl font-black text-amber-600">{{ $borrowedCount }}</p>
                <p class="text-xs text-slate-400 mt-1">sedang digunakan</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    {{-- Menunggu Verifikasi --}}
    <div class="card p-5 {{ $pendingCount > 0 ? 'ring-2 ring-primary-300' : '' }}">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Menunggu</p>
                <p class="text-3xl font-black text-primary-700">{{ $pendingCount }}</p>
                <p class="text-xs text-slate-400 mt-1">perlu verifikasi</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-primary-50 flex items-center justify-center flex-shrink-0 {{ $pendingCount > 0 ? 'animate-pulse' : '' }}">
                <svg class="w-5 h-5 text-primary-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
        </div>
    </div>

    {{-- Rusak / Maintenance --}}
    <div class="card p-5">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Rusak</p>
                <p class="text-3xl font-black text-rose-600">{{ $maintenanceItems }}</p>
                <p class="text-xs text-slate-400 mt-1">perlu perawatan</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-rose-50 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════════════════════════════════════
     ANTREAN PERMINTAAN & PEMINJAMAN AKTIF
═══════════════════════════════════════════════════════════ --}}
<div class="card overflow-visible"
     x-data="{
        rejectModal: false,
        returnModal: false,
        activeLoan: null,
        openReject(loan) { this.activeLoan = loan; this.rejectModal = true; this.returnModal = false; },
        openReturn(loan) { this.activeLoan = loan; this.returnModal = true; this.rejectModal = false; },
        closeAll()       { this.rejectModal = false; this.returnModal = false; this.activeLoan = null; },
     }">

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <h2 class="text-base font-bold text-slate-900">Antrean & Peminjaman Aktif</h2>
            @if($pendingCount > 0)
                <span class="badge-purple">{{ $pendingCount }} pending</span>
            @endif
        </div>
        <a href="{{ route('sekdos.loans.index') }}" class="text-sm font-medium text-primary-700 hover:underline">
            Semua →
        </a>
    </div>

    @if($queueLoans->isEmpty())
        <div class="p-12 text-center">
            <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            <p class="text-slate-400 font-medium">Tidak ada antrean saat ini.</p>
        </div>
    @else

    {{-- Mobile: Card List --}}
    <div class="block lg:hidden divide-y divide-slate-100">
        @foreach($queueLoans as $loan)
        <div class="p-4">
            <div class="flex items-start justify-between gap-2 mb-2">
                <div>
                    <span class="font-bold font-mono text-primary-700 text-sm">{{ $loan->loan_code }}</span>
                    <p class="text-sm font-semibold text-slate-800 mt-0.5">{{ $loan->user->name }}</p>
                    <p class="text-xs text-slate-400">{{ $loan->user->class_name }} · {{ $loan->schedule->room_name ?? '-' }}</p>
                </div>
                @if($loan->status === 'pending')
                    <span class="badge-amber flex-shrink-0">Pending</span>
                @else
                    <span class="badge-green flex-shrink-0">Dipinjam</span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mb-3">{{ $loan->items->pluck('name')->join(', ') }}</p>
            <div class="flex flex-wrap gap-2">
                @if($loan->status === 'pending')
                    <form method="POST" action="{{ route('sekdos.loans.approve', $loan) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-primary text-xs py-1.5 px-3">
                            ✓ Verifikasi & Serahkan
                        </button>
                    </form>
                    <button @click="openReject({{ $loan->id }})"
                            class="btn-danger text-xs py-1.5 px-3">
                        ✗ Tolak
                    </button>
                @elseif($loan->status === 'borrowed')
                    <button @click="openReturn({{ $loan->id }})"
                            class="btn-secondary text-xs py-1.5 px-3">
                        ↩ Proses Pengembalian
                    </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Desktop: Table --}}
    <div class="hidden lg:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <th class="text-left px-5 py-3.5 font-semibold">Kode</th>
                    <th class="text-left px-5 py-3.5 font-semibold">Peminjam</th>
                    <th class="text-left px-5 py-3.5 font-semibold">Jadwal & Ruangan</th>
                    <th class="text-left px-5 py-3.5 font-semibold">Item</th>
                    <th class="text-left px-5 py-3.5 font-semibold">Status</th>
                    <th class="text-left px-5 py-3.5 font-semibold">Waktu</th>
                    <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($queueLoans as $loan)
                <tr class="{{ $loan->status === 'pending' ? 'bg-primary-50/40' : '' }} hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4">
                        <span class="font-bold font-mono text-primary-700 tracking-wider">{{ $loan->loan_code }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-semibold text-slate-900">{{ $loan->user->name }}</p>
                        <p class="text-xs text-slate-400">{{ $loan->user->npm_or_nip }} · {{ $loan->user->class_name }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-slate-800">{{ $loan->schedule->subject_name ?? '-' }}</p>
                        <p class="text-xs text-slate-400">{{ $loan->schedule->room_name ?? '' }} · {{ $loan->schedule ? \Illuminate\Support\Str::substr($loan->schedule->start_time,0,5).'–'.\Illuminate\Support\Str::substr($loan->schedule->end_time,0,5) : '' }}</p>
                    </td>
                    <td class="px-5 py-4 max-w-xs">
                        <p class="text-slate-600 text-xs">{{ $loan->items->pluck('name')->join(', ') ?: '-' }}</p>
                    </td>
                    <td class="px-5 py-4">
                        @if($loan->status === 'pending')
                            <span class="badge-amber">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1 animate-pulse inline-block"></span>
                                Menunggu
                            </span>
                        @else
                            <span class="badge-green">Dipinjam</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                        {{ $loan->created_at->diffForHumans() }}
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            @if($loan->status === 'pending')
                                <form method="POST" action="{{ route('sekdos.loans.approve', $loan) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn-primary text-xs py-1.5 px-3"
                                            onclick="return confirm('Verifikasi dan serahkan barang untuk {{ $loan->loan_code }}?')">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Verifikasi & Serahkan
                                    </button>
                                </form>
                                <button @click="openReject({{ $loan->id }})"
                                        class="btn-danger text-xs py-1.5 px-3">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Tolak
                                </button>
                            @elseif($loan->status === 'borrowed')
                                <button @click="openReturn({{ $loan->id }})"
                                        class="btn-secondary text-xs py-1.5 px-3">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                    Proses Pengembalian
                                </button>
                            @endif
                            <a href="{{ route('sekdos.loans.show', $loan) }}"
                               class="p-1.5 rounded-lg text-slate-400 hover:text-primary-700 hover:bg-primary-50 transition-colors" title="Detail">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- ── MODAL TOLAK ───────────────────────────────────── --}}
    @foreach($queueLoans->where('status','pending') as $loan)
    <div x-show="rejectModal && activeLoan === {{ $loan->id }}"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
         style="display:none"
         @click.self="closeAll()">
        <div class="card w-full max-w-md p-6" @click.stop>
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Tolak Peminjaman</h3>
                    <p class="text-sm text-slate-500 font-mono">{{ $loan->loan_code }}</p>
                </div>
                <button @click="closeAll()" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('sekdos.loans.reject', $loan) }}">
                @csrf @method('PATCH')
                <div class="mb-5">
                    <label class="form-label">Alasan Penolakan <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <textarea name="return_condition_note" rows="3"
                              placeholder="Contoh: Dosen hadir, item sedang dalam perawatan..."
                              class="form-input"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="btn-danger flex-1 justify-center">Tolak Peminjaman</button>
                    <button type="button" @click="closeAll()" class="btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

    {{-- ── MODAL PENGEMBALIAN ────────────────────────────── --}}
    @foreach($queueLoans->where('status','borrowed') as $loan)
    <div x-show="returnModal && activeLoan === {{ $loan->id }}"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
         style="display:none"
         @click.self="closeAll()">
        <div class="card w-full max-w-lg p-6 max-h-screen overflow-y-auto" @click.stop>
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Proses Pengembalian</h3>
                    <p class="text-sm text-slate-500 font-mono">{{ $loan->loan_code }} — {{ $loan->user->name }}</p>
                </div>
                <button @click="closeAll()" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('sekdos.loans.return', $loan) }}">
                @csrf @method('PATCH')

                {{-- Checklist Item Rusak --}}
                @if($loan->items->isNotEmpty())
                <div class="mb-5">
                    <label class="form-label">Tandai Item Rusak <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <div class="mt-2 space-y-2">
                        @foreach($loan->items as $item)
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-rose-300 cursor-pointer transition-colors"
                               x-data
                               :class="$el.querySelector('input').checked ? 'bg-rose-50 border-rose-300' : ''">
                            <input type="checkbox"
                                   name="damaged_inventory_ids[]"
                                   value="{{ $item->id }}"
                                   class="w-4 h-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500"
                                   @change="$el.closest('label').classList.toggle('bg-rose-50', $event.target.checked); $el.closest('label').classList.toggle('border-rose-300', $event.target.checked)">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-slate-800">{{ $item->name }}</p>
                                <p class="text-xs font-mono text-slate-400">{{ $item->item_code }}</p>
                            </div>
                            <span class="text-xs text-rose-600 font-medium hidden peer-checked:inline">Rusak</span>
                        </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-slate-400 mt-2">Item yang dicentang akan diubah statusnya ke <strong>Maintenance</strong>.</p>
                </div>
                @endif

                {{-- Catatan Kondisi --}}
                <div class="mb-5">
                    <label class="form-label">Catatan Kondisi <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <textarea name="return_condition_note" rows="3"
                              placeholder="Contoh: Semua barang dikembalikan dalam kondisi baik."
                              class="form-input"></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary flex-1 justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Konfirmasi Pengembalian
                    </button>
                    <button type="button" @click="closeAll()" class="btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endforeach

</div>

@endsection
