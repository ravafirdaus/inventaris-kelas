<?php

namespace App\Http\Controllers\Sekdos;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Halaman laporan — tampilkan filter.
     */
    public function index(Request $request)
    {
        $query = Loan::with(['user', 'schedule', 'items', 'verifier']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('room_name')) {
            $room = $request->input('room_name');
            $query->whereHas('schedule', fn ($q) => $q->where('room_name', $room));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $loans = $query->latest()->paginate(15)->withQueryString();
        $rooms = ClassSchedule::select('room_name')->distinct()->orderBy('room_name')->pluck('room_name');

        return view('sekdos.reports.index', compact('loans', 'rooms'));
    }

    /**
     * Ekspor laporan peminjaman ke CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Loan::with(['user', 'schedule', 'items', 'verifier']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('room_name')) {
            $room = $request->input('room_name');
            $query->whereHas('schedule', fn ($q) => $q->where('room_name', $room));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $loans = $query->latest()->get();

        $filename = 'laporan-peminjaman-' . Carbon::now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($loans) {
            $handle = fopen('php://output', 'w');

            // Header CSV
            fputcsv($handle, [
                'Kode Pinjam',
                'Nama Peminjam',
                'NPM/NIP',
                'Kelas',
                'No. HP',
                'Jadwal',
                'Ruangan',
                'Item Dipinjam',
                'Status',
                'Waktu Pinjam',
                'Waktu Kembali',
                'Catatan Kondisi',
                'Diverifikasi Oleh',
                'Tanggal Pengajuan',
            ]);

            foreach ($loans as $loan) {
                $itemNames = $loan->items->pluck('name')->join(', ');

                fputcsv($handle, [
                    $loan->loan_code,
                    $loan->user->name ?? '-',
                    $loan->user->npm_or_nip ?? '-',
                    $loan->user->class_name ?? '-',
                    $loan->phone_number,
                    ($loan->schedule->subject_name ?? '-') . ' (' . ($loan->schedule->day_of_week ?? '') . ')',
                    $loan->schedule->room_name ?? '-',
                    $itemNames ?: '-',
                    $loan->status,
                    $loan->borrowed_at?->format('Y-m-d H:i') ?? '-',
                    $loan->returned_at?->format('Y-m-d H:i') ?? '-',
                    $loan->return_condition_note ?? '-',
                    $loan->verifier->name ?? '-',
                    $loan->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
