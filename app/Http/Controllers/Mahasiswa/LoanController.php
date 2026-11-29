<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreLoanRequest;
use App\Models\ClassSchedule;
use App\Models\Inventory;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoanController extends Controller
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

    /**
     * Daftar peminjaman mahasiswa yang login.
     */
    public function index(): View
    {
        $loans = Loan::with(['schedule', 'items', 'verifier'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('mahasiswa.loans.index', compact('loans'));
    }

    /**
     * Tampilkan form pengajuan peminjaman.
     * Hanya jadwal hari ini yang cocok dengan kelas mahasiswa yang ditampilkan.
     */
    public function create(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $hariIni = self::DAY_MAP[Carbon::now()->locale('en')->dayName] ?? null;

        $schedules = ClassSchedule::where('day_of_week', $hariIni)
            ->where('class_name', $user->class_name)
            ->orderBy('start_time')
            ->get();

        $inventories = Inventory::where('status', 'available')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('mahasiswa.loans.create', compact('schedules', 'inventories'));
    }

    /**
     * Simpan pengajuan peminjaman baru.
     *
     * Aturan bisnis:
     * 1. Tidak boleh ada loan pending/borrowed yang masih aktif.
     * 2. Jadwal harus milik kelas mahasiswa & hari ini.
     * 3. Jam sekarang harus di rentang (start_time − 30m) s/d end_time, kecuali DEMO_BYPASS_TIME_CHECK.
     * 4. Dosen wajib hadir (lecturer_status !== 'absent').
     * 5. Semua item harus masih available (lockForUpdate anti double-booking).
     */
    public function store(StoreLoanRequest $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $now  = Carbon::now();

        // ── 1. Cek loan aktif ───────────────────────────────
        $activeLoan = Loan::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'borrowed'])
            ->exists();

        if ($activeLoan) {
            return back()->withErrors([
                'loan' => 'Anda masih memiliki peminjaman yang belum selesai. Selesaikan terlebih dahulu.',
            ])->withInput();
        }

        // ── 2. Validasi jadwal ──────────────────────────────
        $schedule = ClassSchedule::findOrFail($request->input('schedule_id'));

        $hariIni = self::DAY_MAP[$now->locale('en')->dayName] ?? null;

        if ($schedule->day_of_week !== $hariIni) {
            return back()->withErrors([
                'schedule_id' => 'Jadwal yang dipilih bukan untuk hari ini.',
            ])->withInput();
        }

        if ($schedule->class_name !== $user->class_name) {
            return back()->withErrors([
                'schedule_id' => 'Jadwal yang dipilih bukan milik kelas Anda.',
            ])->withInput();
        }

        // ── 3. Cek rentang waktu ────────────────────────────
        if (! config('demo.bypass_time_check')) {
            $startAllowed = Carbon::createFromFormat('H:i:s', $schedule->start_time)->subMinutes(30);
            $endAllowed   = Carbon::createFromFormat('H:i:s', $schedule->end_time);

            if ($now->format('H:i:s') < $startAllowed->format('H:i:s')
                || $now->format('H:i:s') > $endAllowed->format('H:i:s')) {
                return back()->withErrors([
                    'schedule_id' => 'Peminjaman hanya bisa dilakukan 30 menit sebelum kelas dimulai hingga kelas berakhir.',
                ])->withInput();
            }
        }

        // ── 4. Dosen harus hadir ────────────────────────────
        if ($schedule->lecturer_status === 'absent') {
            return back()->withErrors([
                'schedule_id' => 'Peminjaman ditolak: dosen tidak hadir / kelas kosong.',
            ])->withInput();
        }

        // ── 5. Transaction & Anti Double-Booking ────────────
        $inventoryIds = $request->input('inventory_ids');

        try {
            $loan = DB::transaction(function () use ($user, $schedule, $inventoryIds, $now) {
                // Lock inventaris yang dipilih
                $items = Inventory::whereIn('id', $inventoryIds)
                    ->lockForUpdate()
                    ->get();

                // Pastikan semua item masih available
                $unavailable = $items->filter(fn ($item) => $item->status !== 'available');

                if ($unavailable->isNotEmpty()) {
                    $names = $unavailable->pluck('name')->join(', ');
                    throw new \RuntimeException("Item berikut sudah tidak tersedia: {$names}");
                }

                // Generate loan_code: LN-YYYYMMDD-XXX
                $today    = $now->format('Ymd');
                $lastLoan = Loan::where('loan_code', 'like', "LN-{$today}-%")
                    ->orderByDesc('loan_code')
                    ->lockForUpdate()
                    ->first();

                $sequence = 1;
                if ($lastLoan) {
                    $lastSeq  = (int) substr($lastLoan->loan_code, -3);
                    $sequence = $lastSeq + 1;
                }

                $loanCode = sprintf('LN-%s-%03d', $today, $sequence);

                // Buat peminjaman
                $loan = Loan::create([
                    'loan_code'    => $loanCode,
                    'user_id'      => $user->id,
                    'schedule_id'  => $schedule->id,
                    'phone_number' => $user->phone_number,
                    'status'       => 'pending',
                ]);

                // Attach item ke loan_items
                $loan->items()->attach($inventoryIds);

                return $loan;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['inventory_ids' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('mahasiswa.loans.index')
            ->with('success', "Peminjaman {$loan->loan_code} berhasil diajukan. Menunggu verifikasi Sekdos.");
    }

    /**
     * Detail peminjaman.
     */
    public function show(Loan $loan): View
    {
        // Pastikan hanya pemilik loan yang bisa melihat
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        $loan->load(['schedule', 'items', 'verifier']);

        return view('mahasiswa.loans.show', compact('loan'));
    }
}
