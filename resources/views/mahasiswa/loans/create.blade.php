@extends('layouts.mahasiswa')
@section('title', 'Ajukan Peminjaman')

@section('content')
@php
    /** @var \App\Models\User $user */
    $user = auth()->user();
    $preselectedScheduleId = request('schedule_id');
    $selectedSchedule = $preselectedScheduleId
        ? $schedules->firstWhere('id', $preselectedScheduleId)
        : null;

    // Group inventories by category
    $grouped = $inventories->groupBy('category');
    $categoryLabels = [
        'infocus'  => 'Infocus / Proyektor',
        'remote'   => 'Remote',
        'kabel'    => 'Kabel',
        'lainnya'  => 'Lainnya',
    ];
@endphp

<div class="max-w-2xl mx-auto space-y-6"
     x-data="{
        scheduleId: '{{ $preselectedScheduleId ?? '' }}',
        selectedItems: [],
        toggleItem(id) {
            if (this.selectedItems.includes(id)) {
                this.selectedItems = this.selectedItems.filter(i => i !== id);
            } else {
                this.selectedItems.push(id);
            }
        }
     }">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="p-2 rounded-lg text-slate-500 hover:bg-slate-200 hover:text-slate-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Ajukan Peminjaman</h1>
            <p class="text-slate-500 text-sm mt-0.5">Pilih jadwal dan item yang ingin dipinjam.</p>
        </div>
    </div>

    {{-- Errors --}}
    @if($errors->any())
    <div class="card p-4 border-l-4 border-rose-500 bg-rose-50/50">
        <div class="flex gap-3">
            <svg class="w-5 h-5 text-rose-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-rose-800">Pengajuan gagal:</p>
                @foreach($errors->all() as $error)
                    <p class="text-sm text-rose-700 mt-0.5">• {{ $error }}</p>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.loans.store') }}" class="space-y-5">
        @csrf

        {{-- ─── Kartu Info Mahasiswa (Read-Only) ─────────────── --}}
        <div class="card p-5">
            <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Informasi Peminjam</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama</label>
                    <input type="text" value="{{ $user->name }}" disabled class="form-input">
                </div>
                <div>
                    <label class="form-label">NPM / NIP</label>
                    <input type="text" value="{{ $user->npm_or_nip }}" disabled class="form-input">
                </div>
                <div>
                    <label class="form-label">Kelas</label>
                    <input type="text" value="{{ $user->class_name }}" disabled class="form-input">
                </div>
                <div>
                    <label for="phone_number" class="form-label">No. HP <span class="text-rose-500">*</span></label>
                    <input type="text" id="phone_number" name="phone_number"
                           value="{{ old('phone_number', $user->phone_number) }}"
                           placeholder="08xxxxxxxxxx"
                           class="form-input {{ $errors->has('phone_number') ? 'border-rose-400' : '' }}">
                    @error('phone_number')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- ─── Pilih Jadwal ───────────────────────────────────── --}}
        <div class="card p-5">
            <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-4">Pilih Jadwal</h2>

            @if($schedules->isEmpty())
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-center">
                    <svg class="w-8 h-8 text-amber-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="text-sm text-amber-700 font-medium">Tidak ada jadwal aktif hari ini untuk kelas Anda.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($schedules as $schedule)
                    @php
                        $isAbsent = $schedule->lecturer_status === 'absent';
                        $isDisabled = $isAbsent;
                    @endphp
                    <label class="relative block cursor-pointer {{ $isDisabled ? 'opacity-60 cursor-not-allowed' : '' }}">
                        <input type="radio"
                               name="schedule_id"
                               value="{{ $schedule->id }}"
                               x-model="scheduleId"
                               {{ $isDisabled ? 'disabled' : '' }}
                               {{ old('schedule_id', $preselectedScheduleId) == $schedule->id ? 'checked' : '' }}
                               class="peer sr-only">
                        <div class="p-4 rounded-xl border-2 transition-all
                             peer-checked:border-primary-600 peer-checked:bg-primary-50
                             {{ $isDisabled ? 'border-slate-200 bg-slate-50' : 'border-slate-200 hover:border-primary-400 bg-white' }}">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <p class="font-semibold text-slate-900">{{ $schedule->subject_name }}</p>
                                        @if($isAbsent)
                                            <span class="badge-rose">Dosen Tidak Hadir</span>
                                        @elseif($schedule->lecturer_status === 'rescheduled')
                                            <span class="badge-amber">Dijadwal Ulang</span>
                                        @else
                                            <span class="badge-green">Dosen Hadir</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-slate-500">{{ $schedule->lecturer_name }}</p>
                                    <div class="flex flex-wrap gap-4 mt-2 text-xs text-slate-500">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ \Illuminate\Support\Str::substr($schedule->start_time, 0, 5) }} – {{ \Illuminate\Support\Str::substr($schedule->end_time, 0, 5) }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            {{ $schedule->room_name }}
                                        </span>
                                    </div>
                                </div>
                                {{-- Check indicator --}}
                                <div class="flex-shrink-0 h-5 w-5 rounded-full border-2 border-slate-300 peer-checked:border-primary-600 mt-0.5
                                            hidden peer-checked:flex items-center justify-center bg-primary-600">
                                </div>
                                <div class="flex-shrink-0 h-5 w-5 rounded-full border-2 border-slate-300 mt-0.5 flex-shrink-0
                                            peer-checked:hidden"></div>
                            </div>
                        </div>
                        {{-- Overlay checked indicator using Alpine --}}
                    </label>
                    @endforeach
                </div>
                @error('schedule_id')
                    <p class="form-error mt-2">{{ $message }}</p>
                @enderror
            @endif
        </div>

        {{-- ─── Pilih Inventaris ───────────────────────────────── --}}
        <div class="card p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Pilih Inventaris</h2>
                <span class="badge-purple" x-text="selectedItems.length + ' dipilih'"></span>
            </div>

            @if($inventories->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-center">
                    <p class="text-sm text-slate-500">Tidak ada item inventaris yang tersedia saat ini.</p>
                </div>
            @else
                @error('inventory_ids')
                    <div class="mb-3 p-3 rounded-lg bg-rose-50 border border-rose-200">
                        <p class="text-sm text-rose-700">{{ $message }}</p>
                    </div>
                @enderror

                <div class="space-y-5">
                    @foreach($grouped as $category => $items)
                    <div>
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                            <span class="flex-shrink-0">
                                @if($category === 'infocus')
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-1.586a1 1 0 01-.707-.293l-1.121-1.121A2 2 0 0011.172 3H8.828a2 2 0 00-1.414.586L6.293 4.707A1 1 0 015.586 5H4zm6 9a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/></svg>
                                @elseif($category === 'remote')
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/></svg>
                                @else
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                                @endif
                            </span>
                            {{ $categoryLabels[$category] ?? ucfirst($category) }}
                        </h3>
                        <div class="space-y-2">
                            @foreach($items as $item)
                            <label class="flex items-center gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-all
                                          hover:border-primary-400
                                          @if(in_array($item->id, (array)old('inventory_ids', [])))
                                              border-primary-600 bg-primary-50
                                          @else
                                              border-slate-200 bg-white
                                          @endif"
                                   :class="selectedItems.includes({{ $item->id }}) ? 'border-primary-600 bg-primary-50' : 'border-slate-200 bg-white'"
                                   @click="toggleItem({{ $item->id }})">
                                <input type="checkbox"
                                       name="inventory_ids[]"
                                       value="{{ $item->id }}"
                                       {{ in_array($item->id, (array)old('inventory_ids', [])) ? 'checked' : '' }}
                                       x-model="selectedItems"
                                       :value="{{ $item->id }}"
                                       class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-600 flex-shrink-0">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-800">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-400 font-mono">{{ $item->item_code }}</p>
                                </div>
                                <span class="badge-green flex-shrink-0">Tersedia</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ─── Submit ─────────────────────────────────────────── --}}
        <div class="flex flex-col sm:flex-row gap-3">
            <button type="submit"
                    class="btn-primary flex-1 justify-center py-3 text-base"
                    :disabled="selectedItems.length === 0 || !scheduleId">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Ajukan Peminjaman
            </button>
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn-secondary flex-shrink-0 justify-center">
                Batal
            </a>
        </div>

        {{-- Summary sticky bottom (mobile hint) --}}
        <div x-show="selectedItems.length > 0" x-transition
             class="fixed bottom-4 left-4 right-4 sm:hidden z-20">
            <div class="card p-3 shadow-lg border-primary-200 bg-primary-50 flex items-center justify-between gap-3">
                <p class="text-sm text-primary-700">
                    <span class="font-bold" x-text="selectedItems.length"></span> item dipilih
                </p>
                <button type="submit" form="loan-form" class="btn-primary text-xs py-2">
                    Ajukan →
                </button>
            </div>
        </div>
    </form>

</div>
@endsection
