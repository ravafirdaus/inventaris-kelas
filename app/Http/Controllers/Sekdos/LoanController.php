<?php

namespace App\Http\Controllers\Sekdos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sekdos\ApproveLoanRequest;
use App\Http\Requests\Sekdos\RejectLoanRequest;
use App\Http\Requests\Sekdos\ReturnLoanRequest;
use App\Models\Inventory;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoanController extends Controller
{
    /**
     * Daftar semua peminjaman (terbaru di atas).
     */
    public function index(): View
    {
        $loans = Loan::with(['user', 'schedule', 'items'])
            ->latest()
            ->paginate(15);

        return view('sekdos.loans.index', compact('loans'));
    }

    /**
     * Detail peminjaman.
     */
    public function show(Loan $loan): View
    {
        $loan->load(['user', 'schedule', 'items', 'verifier']);

        return view('sekdos.loans.show', compact('loan'));
    }

    /**
     * Verifikasi & Serahkan Barang.
     *
     * - loans.status       → 'borrowed'
     * - borrowed_at        → now
     * - verified_by        → sekdos yang login
     * - inventories.status → 'borrowed'
     */
    public function approve(ApproveLoanRequest $request, Loan $loan): RedirectResponse
    {
        if ($loan->status !== 'pending') {
            return back()->withErrors(['loan' => 'Peminjaman ini tidak berstatus pending.']);
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'status'      => 'borrowed',
                'borrowed_at' => Carbon::now(),
                'verified_by' => Auth::id(),
            ]);

            // Ubah status semua item terkait menjadi 'borrowed'
            $inventoryIds = $loan->items()->pluck('inventories.id');

            Inventory::whereIn('id', $inventoryIds)
                ->lockForUpdate()
                ->update(['status' => 'borrowed']);
        });

        return redirect()
            ->route('sekdos.loans.show', $loan)
            ->with('success', "Peminjaman {$loan->loan_code} disetujui. Barang diserahkan.");
    }

    /**
     * Tolak peminjaman.
     *
     * - loans.status → 'rejected'
     * - verified_by  → sekdos yang login
     */
    public function reject(RejectLoanRequest $request, Loan $loan): RedirectResponse
    {
        if ($loan->status !== 'pending') {
            return back()->withErrors(['loan' => 'Peminjaman ini tidak berstatus pending.']);
        }

        $loan->update([
            'status'               => 'rejected',
            'verified_by'          => Auth::id(),
            'return_condition_note' => $request->input('return_condition_note'),
        ]);

        return redirect()
            ->route('sekdos.loans.show', $loan)
            ->with('success', "Peminjaman {$loan->loan_code} ditolak.");
    }

    /**
     * Proses pengembalian barang.
     *
     * - loans.status       → 'returned'
     * - returned_at        → now
     * - return_condition_note → catatan kondisi
     * - inventories.status → 'available' (atau 'maintenance' jika ditandai rusak)
     */
    public function return(ReturnLoanRequest $request, Loan $loan): RedirectResponse
    {
        if ($loan->status !== 'borrowed') {
            return back()->withErrors(['loan' => 'Peminjaman ini tidak berstatus borrowed.']);
        }

        $damagedIds = $request->input('damaged_inventory_ids', []);

        DB::transaction(function () use ($loan, $request, $damagedIds) {
            $loan->update([
                'status'               => 'returned',
                'returned_at'          => Carbon::now(),
                'return_condition_note' => $request->input('return_condition_note'),
            ]);

            $inventoryIds = $loan->items()->pluck('inventories.id');

            // Item yang rusak → maintenance, sisanya → available
            if (! empty($damagedIds)) {
                Inventory::whereIn('id', $inventoryIds)
                    ->whereIn('id', $damagedIds)
                    ->lockForUpdate()
                    ->update(['status' => 'maintenance']);

                Inventory::whereIn('id', $inventoryIds)
                    ->whereNotIn('id', $damagedIds)
                    ->lockForUpdate()
                    ->update(['status' => 'available']);
            } else {
                Inventory::whereIn('id', $inventoryIds)
                    ->lockForUpdate()
                    ->update(['status' => 'available']);
            }
        });

        return redirect()
            ->route('sekdos.loans.show', $loan)
            ->with('success', "Pengembalian {$loan->loan_code} berhasil diproses.");
    }
}
