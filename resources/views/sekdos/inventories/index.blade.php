@extends('layouts.sekdos')
@section('title', 'Master Inventaris')
@section('page-title', 'Master Inventaris')
@section('page-subtitle', 'Kelola data barang inventaris ruang kelas.')

@section('content')
@php
    $categoryLabels = [
        'infocus' => 'Infocus',
        'remote'  => 'Remote',
        'kabel'   => 'Kabel',
        'lainnya' => 'Lainnya',
    ];
    $statusLabels = [
        'available'   => 'Tersedia',
        'borrowed'    => 'Dipinjam',
        'maintenance' => 'Maintenance',
    ];
@endphp

<div class="space-y-6"
     x-data="{
        createModal: false,
        editModal: false,
        editItem: {
            id: '',
            item_code: '',
            name: '',
            category: 'infocus',
            status: 'available',
            description: ''
        },
        openCreate() {
            this.createModal = true;
            this.editModal = false;
        },
        openEdit(item) {
            this.editItem = {
                id: item.id,
                item_code: item.item_code,
                name: item.name,
                category: item.category,
                status: item.status,
                description: item.description ?? ''
            };
            this.editModal = true;
            this.createModal = false;
        },
        closeAll() {
            this.createModal = false;
            this.editModal = false;
        }
     }"
     @keydown.escape.window="closeAll()">

    {{-- Filter & Top Actions --}}
    <div class="card p-4">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <form method="GET" action="{{ route('sekdos.inventories.index') }}"
                  class="flex flex-wrap items-end gap-3 flex-1">
                <div class="w-full sm:w-44">
                    <label class="form-label text-xs">Kategori</label>
                    <select name="category" class="form-input py-2 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categoryLabels as $val => $label)
                            <option value="{{ $val }}" {{ request('category') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-44">
                    <label class="form-label text-xs">Status</label>
                    <select name="status" class="form-input py-2 text-sm">
                        <option value="">Semua Status</option>
                        @foreach($statusLabels as $val => $label)
                            <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn-secondary py-2">Filter</button>
                    @if(request()->hasAny(['category', 'status']) && (request('category') || request('status')))
                        <a href="{{ route('sekdos.inventories.index') }}" class="text-sm text-slate-500 hover:text-slate-700 px-2">Reset</a>
                    @endif
                </div>
            </form>

            <button type="button" @click="openCreate()" class="btn-primary self-start lg:self-end flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Barang
            </button>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="card overflow-hidden">
        @if($inventories->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 10V7"/></svg>
                <p class="text-slate-400 font-medium">Tidak ada data inventaris.</p>
            </div>
        @else
            {{-- Mobile Cards --}}
            <div class="block lg:hidden divide-y divide-slate-100">
                @foreach($inventories as $item)
                @php
                    $badgeClass = match($item->status) {
                        'available'   => 'badge-green',
                        'borrowed'    => 'badge-amber',
                        'maintenance' => 'badge-rose',
                        default       => 'badge-slate',
                    };
                @endphp
                <div class="p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="font-bold font-mono text-primary-700 text-sm">{{ $item->item_code }}</span>
                            <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $item->name }}</h3>
                            <p class="text-xs text-slate-400">{{ $categoryLabels[$item->category] ?? ucfirst($item->category) }}</p>
                        </div>
                        <span class="{{ $badgeClass }} flex-shrink-0">{{ $statusLabels[$item->status] ?? $item->status }}</span>
                    </div>
                    @if($item->description)
                        <p class="text-xs text-slate-500">{{ $item->description }}</p>
                    @endif
                    <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click='openEdit(@json($item))' class="btn-secondary text-xs py-1.5 px-3">Edit</button>
                        @if($item->status !== 'borrowed')
                        <form method="POST" action="{{ route('sekdos.inventories.destroy', $item) }}"
                              onsubmit="return confirm('Hapus barang {{ $item->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger text-xs py-1.5 px-3">Hapus</button>
                        </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Desktop Table --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <th class="text-left px-5 py-3.5 font-semibold">Kode</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Nama Barang</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Kategori</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Status</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Keterangan</th>
                            <th class="text-right px-5 py-3.5 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($inventories as $item)
                        @php
                            $badgeClass = match($item->status) {
                                'available'   => 'badge-green',
                                'borrowed'    => 'badge-amber',
                                'maintenance' => 'badge-rose',
                                default       => 'badge-slate',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="font-bold font-mono text-primary-700">{{ $item->item_code }}</span>
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-900">
                                {{ $item->name }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="badge-purple">{{ $categoryLabels[$item->category] ?? ucfirst($item->category) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="{{ $badgeClass }}">{{ $statusLabels[$item->status] ?? $item->status }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500 max-w-xs truncate">
                                {{ $item->description ?: '—' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" @click='openEdit(@json($item))' class="btn-secondary text-xs py-1.5 px-3">
                                        Edit
                                    </button>
                                    @if($item->status !== 'borrowed')
                                    <form method="POST" action="{{ route('sekdos.inventories.destroy', $item) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus {{ $item->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger text-xs py-1.5 px-3">Hapus</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($inventories->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $inventories->links() }}
            </div>
            @endif
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         MODAL TAMBAH BARANG
    ═══════════════════════════════════════════════════════════ --}}
    <div x-show="createModal" x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
         style="display:none"
         @click.self="closeAll()">
        <div class="card w-full max-w-md p-6" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-900">Tambah Barang Inventaris</h3>
                <button type="button" @click="closeAll()" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('sekdos.inventories.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="item_code" value="{{ old('item_code') }}" placeholder="Contoh: INF-04" class="form-input font-mono" required>
                    </div>
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-input" required>
                            @foreach($categoryLabels as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Infocus Epson EB-X51" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Status Awal</label>
                    <select name="status" class="form-input">
                        <option value="available">Tersedia</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Keterangan <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <textarea name="description" rows="2" placeholder="Catatan kondisi atau kelengkapan barang..." class="form-input">{{ old('description') }}</textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1 justify-center">Simpan Barang</button>
                    <button type="button" @click="closeAll()" class="btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         MODAL EDIT BARANG
    ═══════════════════════════════════════════════════════════ --}}
    <div x-show="editModal" x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
         style="display:none"
         @click.self="closeAll()">
        <div class="card w-full max-w-md p-6" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-900">Edit Barang Inventaris</h3>
                <button type="button" @click="closeAll()" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="'{{ url('/sekdos/inventories') }}/' + editItem.id" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="item_code" x-model="editItem.item_code" class="form-input font-mono" required>
                    </div>
                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category" x-model="editItem.category" class="form-input" required>
                            @foreach($categoryLabels as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="name" x-model="editItem.name" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" x-model="editItem.status" class="form-input">
                        <option value="available">Tersedia</option>
                        <option value="borrowed">Dipinjam</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Keterangan <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <textarea name="description" rows="2" x-model="editItem.description" class="form-input"></textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1 justify-center">Simpan Perubahan</button>
                    <button type="button" @click="closeAll()" class="btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
