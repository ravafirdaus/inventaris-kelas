<?php

namespace App\Http\Controllers\Sekdos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sekdos\StoreScheduleRequest;
use App\Http\Requests\Sekdos\UpdateScheduleRequest;
use App\Models\ClassSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = ClassSchedule::orderByRaw("
            CASE day_of_week
                WHEN 'Senin'  THEN 1
                WHEN 'Selasa' THEN 2
                WHEN 'Rabu'   THEN 3
                WHEN 'Kamis'  THEN 4
                WHEN 'Jumat'  THEN 5
                WHEN 'Sabtu'  THEN 6
            END
        ")->orderBy('start_time')->paginate(15);

        return view('sekdos.schedules.index', compact('schedules'));
    }

    public function create(): View
    {
        return view('sekdos.schedules.create');
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        ClassSchedule::create($request->validated());

        return redirect()
            ->route('sekdos.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(ClassSchedule $schedule): View
    {
        return view('sekdos.schedules.edit', compact('schedule'));
    }

    public function update(UpdateScheduleRequest $request, ClassSchedule $schedule): RedirectResponse
    {
        $schedule->update($request->validated());

        return redirect()
            ->route('sekdos.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(ClassSchedule $schedule): RedirectResponse
    {
        // Cegah hapus jika ada loan terkait
        if ($schedule->loans()->exists()) {
            return back()->withErrors([
                'schedule' => 'Jadwal tidak bisa dihapus karena masih ada peminjaman terkait.',
            ]);
        }

        $schedule->delete();

        return redirect()
            ->route('sekdos.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    /**
     * Toggle cepat lecturer_status (present ↔ absent).
     */
    public function toggleLecturerStatus(ClassSchedule $schedule): RedirectResponse
    {
        $newStatus = $schedule->lecturer_status === 'present' ? 'absent' : 'present';

        $schedule->update(['lecturer_status' => $newStatus]);

        $label = $newStatus === 'present' ? 'Hadir' : 'Tidak Hadir';

        return back()->with('success', "Status dosen {$schedule->lecturer_name} diubah ke: {$label}.");
    }
}
