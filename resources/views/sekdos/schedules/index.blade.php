@extends('layouts.sekdos')
@section('title', 'Jadwal & Status Dosen')
@section('page-title', 'Jadwal & Status Dosen')
@section('page-subtitle', 'Kelola jadwal perkuliahan dan status kehadiran dosen.')

@section('content')
<div class="space-y-6"
     x-data="{
        createModal: false,
        editModal: false,
        editSchedule: {
            id: '',
            day_of_week: 'Senin',
            start_time: '',
            end_time: '',
            room_name: '',
            class_name: '',
            subject_name: '',
            lecturer_name: '',
            lecturer_status: 'present'
        },
        openCreate() {
            this.createModal = true;
            this.editModal = false;
        },
        openEdit(schedule) {
            this.editSchedule = {
                id: schedule.id,
                day_of_week: schedule.day_of_week,
                start_time: schedule.start_time ? schedule.start_time.substring(0, 5) : '',
                end_time: schedule.end_time ? schedule.end_time.substring(0, 5) : '',
                room_name: schedule.room_name,
                class_name: schedule.class_name,
                subject_name: schedule.subject_name,
                lecturer_name: schedule.lecturer_name,
                lecturer_status: schedule.lecturer_status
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

    {{-- Top Bar Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-sm text-slate-500">
                Total <span class="font-semibold text-slate-700">{{ $schedules->total() }}</span> jadwal terdaftar.
            </p>
        </div>
        <button type="button" @click="openCreate()" class="btn-primary self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Jadwal
        </button>
    </div>

    {{-- Table Card --}}
    <div class="card overflow-hidden">
        @if($schedules->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-slate-400 font-medium">Belum ada jadwal kelas.</p>
            </div>
        @else
            {{-- Mobile Cards --}}
            <div class="block lg:hidden divide-y divide-slate-100">
                @foreach($schedules as $schedule)
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="badge-purple">{{ $schedule->day_of_week }}</span>
                                <span class="text-xs font-mono text-slate-500">
                                    {{ \Illuminate\Support\Str::substr($schedule->start_time, 0, 5) }}–{{ \Illuminate\Support\Str::substr($schedule->end_time, 0, 5) }}
                                </span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 mt-1.5">{{ $schedule->subject_name }}</h3>
                            <p class="text-xs text-slate-500">{{ $schedule->lecturer_name }}</p>
                            <p class="text-xs text-slate-400 mt-1">Kelas {{ $schedule->class_name }} · Ruang {{ $schedule->room_name }}</p>
                        </div>
                        @if($schedule->lecturer_status === 'present')
                            <span class="badge-green flex-shrink-0">Hadir</span>
                        @elseif($schedule->lecturer_status === 'absent')
                            <span class="badge-rose flex-shrink-0">Tidak Hadir</span>
                        @else
                            <span class="badge-amber flex-shrink-0">Dijadwal Ulang</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
                        <form method="POST" action="{{ route('sekdos.schedules.toggle-lecturer', $schedule) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="{{ $schedule->lecturer_status === 'present' ? 'btn-secondary text-rose-600 border-rose-200 hover:bg-rose-50' : 'btn-secondary text-emerald-700 border-emerald-200 hover:bg-emerald-50' }} text-xs py-1.5 px-3">
                                {{ $schedule->lecturer_status === 'present' ? 'Set Tidak Hadir' : 'Set Hadir' }}
                            </button>
                        </form>
                        <button type="button"
                                @click='openEdit(@json($schedule))'
                                class="btn-secondary text-xs py-1.5 px-3">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('sekdos.schedules.destroy', $schedule) }}"
                              onsubmit="return confirm('Hapus jadwal {{ $schedule->subject_name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger text-xs py-1.5 px-3">Hapus</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Desktop Table --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <th class="text-left px-5 py-3.5 font-semibold">Hari & Jam</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Kelas / Ruang</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Mata Kuliah</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Dosen</th>
                            <th class="text-left px-5 py-3.5 font-semibold">Status Dosen</th>
                            <th class="text-right px-5 py-3.5 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($schedules as $schedule)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="badge-purple">{{ $schedule->day_of_week }}</span>
                                <p class="text-xs font-mono text-slate-600 mt-1">
                                    {{ \Illuminate\Support\Str::substr($schedule->start_time, 0, 5) }} – {{ \Illuminate\Support\Str::substr($schedule->end_time, 0, 5) }}
                                </p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="font-semibold text-slate-800">{{ $schedule->class_name }}</p>
                                <p class="text-xs text-slate-400">{{ $schedule->room_name }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-900">{{ $schedule->subject_name }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $schedule->lecturer_name }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    @if($schedule->lecturer_status === 'present')
                                        <span class="badge-green">Hadir</span>
                                    @elseif($schedule->lecturer_status === 'absent')
                                        <span class="badge-rose">Tidak Hadir</span>
                                    @else
                                        <span class="badge-amber">Dijadwal Ulang</span>
                                    @endif

                                    <form method="POST" action="{{ route('sekdos.schedules.toggle-lecturer', $schedule) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                title="Toggle Cepat Status Dosen"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-colors
                                                       {{ $schedule->lecturer_status === 'present'
                                                          ? 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100'
                                                          : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                            {{ $schedule->lecturer_status === 'present' ? 'Set Tidak Hadir' : 'Set Hadir' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                            @click='openEdit(@json($schedule))'
                                            class="btn-secondary text-xs py-1.5 px-3">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('sekdos.schedules.destroy', $schedule) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal {{ $schedule->subject_name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger text-xs py-1.5 px-3">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($schedules->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $schedules->links() }}
            </div>
            @endif
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         MODAL TAMBAH JADWAL
    ═══════════════════════════════════════════════════════════ --}}
    <div x-show="createModal" x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
         style="display:none"
         @click.self="closeAll()">
        <div class="card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-900">Tambah Jadwal Kelas</h3>
                <button type="button" @click="closeAll()" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('sekdos.schedules.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Hari</label>
                        <select name="day_of_week" class="form-input" required>
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day)
                                <option value="{{ $day }}" {{ old('day_of_week') === $day ? 'selected' : '' }}>{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Status Dosen</label>
                        <select name="lecturer_status" class="form-input">
                            <option value="present">Hadir</option>
                            <option value="absent">Tidak Hadir</option>
                            <option value="rescheduled">Dijadwal Ulang</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Kelas</label>
                        <input type="text" name="class_name" value="{{ old('class_name') }}" placeholder="Contoh: 3KA01" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Ruangan</label>
                        <input type="text" name="room_name" value="{{ old('room_name') }}" placeholder="Contoh: D-411" class="form-input" required>
                    </div>
                </div>
                <div>
                    <label class="form-label">Mata Kuliah</label>
                    <input type="text" name="subject_name" value="{{ old('subject_name') }}" placeholder="Contoh: Pemrograman Web Lanjut" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Nama Dosen</label>
                    <input type="text" name="lecturer_name" value="{{ old('lecturer_name') }}" placeholder="Contoh: Ir. Suharyanto, M.Kom." class="form-input" required>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1 justify-center">Simpan Jadwal</button>
                    <button type="button" @click="closeAll()" class="btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         MODAL EDIT JADWAL
    ═══════════════════════════════════════════════════════════ --}}
    <div x-show="editModal" x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
         style="display:none"
         @click.self="closeAll()">
        <div class="card w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-900">Edit Jadwal Kelas</h3>
                <button type="button" @click="closeAll()" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="'{{ url('/sekdos/schedules') }}/' + editSchedule.id" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Hari</label>
                        <select name="day_of_week" x-model="editSchedule.day_of_week" class="form-input" required>
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day)
                                <option value="{{ $day }}">{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Status Dosen</label>
                        <select name="lecturer_status" x-model="editSchedule.lecturer_status" class="form-input">
                            <option value="present">Hadir</option>
                            <option value="absent">Tidak Hadir</option>
                            <option value="rescheduled">Dijadwal Ulang</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="start_time" x-model="editSchedule.start_time" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="end_time" x-model="editSchedule.end_time" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Kelas</label>
                        <input type="text" name="class_name" x-model="editSchedule.class_name" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Ruangan</label>
                        <input type="text" name="room_name" x-model="editSchedule.room_name" class="form-input" required>
                    </div>
                </div>
                <div>
                    <label class="form-label">Mata Kuliah</label>
                    <input type="text" name="subject_name" x-model="editSchedule.subject_name" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Nama Dosen</label>
                    <input type="text" name="lecturer_name" x-model="editSchedule.lecturer_name" class="form-input" required>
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
