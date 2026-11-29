<?php

namespace App\Http\Controllers\Sekdos;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingCount      = Loan::where('status', 'pending')->count();
        $borrowedCount     = Loan::where('status', 'borrowed')->count();
        $availableItems    = Inventory::where('status', 'available')->count();
        $maintenanceItems  = Inventory::where('status', 'maintenance')->count();

        // Antrean: pending di atas, lalu borrowed, terbaru lebih dulu
        $queueLoans = Loan::with(['user', 'schedule', 'items'])
            ->whereIn('status', ['pending', 'borrowed'])
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        return view('sekdos.dashboard', compact(
            'pendingCount',
            'borrowedCount',
            'availableItems',
            'maintenanceItems',
            'queueLoans',
        ));
    }
}
