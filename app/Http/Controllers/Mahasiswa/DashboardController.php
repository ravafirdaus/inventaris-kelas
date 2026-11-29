<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // ── Mapping Carbon dayName → hari Indonesia ────────────
    private const DAY_MAP = [
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
    ];

    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $hariIni = self::DAY_MAP[Carbon::now()->locale('en')->dayName] ?? null;

        // Jadwal kuliah hari ini untuk kelas mahasiswa
        $schedules = ClassSchedule::where('day_of_week', $hariIni)
            ->where('class_name', $user->class_name)
            ->orderBy('start_time')
            ->get();

        return view('mahasiswa.dashboard', compact('schedules'));
    }
}
