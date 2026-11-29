<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Mahasiswa\LoanController as MahasiswaLoanController;
use App\Http\Controllers\Sekdos\DashboardController as SekdosDashboard;
use App\Http\Controllers\Sekdos\InventoryController;
use App\Http\Controllers\Sekdos\LoanController as SekdosLoanController;
use App\Http\Controllers\Sekdos\ReportController;
use App\Http\Controllers\Sekdos\ScheduleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/', fn () => redirect()->route('login'));
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /*
    |----------------------------------------------------------------------
    | Mahasiswa Routes
    |----------------------------------------------------------------------
    */
    Route::prefix('mahasiswa')
        ->name('mahasiswa.')
        ->middleware('role:mahasiswa')
        ->group(function () {
            Route::get('/dashboard', [MahasiswaDashboard::class, 'index'])->name('dashboard');

            Route::prefix('loans')->name('loans.')->group(function () {
                Route::get('/',        [MahasiswaLoanController::class, 'index'])->name('index');
                Route::get('/create',  [MahasiswaLoanController::class, 'create'])->name('create');
                Route::post('/',       [MahasiswaLoanController::class, 'store'])->name('store');
                Route::get('/{loan}',  [MahasiswaLoanController::class, 'show'])->name('show');
            });
        });

    /*
    |----------------------------------------------------------------------
    | Sekdos / Admin Routes
    |----------------------------------------------------------------------
    */
    Route::prefix('sekdos')
        ->name('sekdos.')
        ->middleware('role:sekdos,admin')
        ->group(function () {
            Route::get('/dashboard', [SekdosDashboard::class, 'index'])->name('dashboard');

            // ── Peminjaman ──────────────────────────────────
            Route::prefix('loans')->name('loans.')->group(function () {
                Route::get('/',                   [SekdosLoanController::class, 'index'])->name('index');
                Route::get('/{loan}',             [SekdosLoanController::class, 'show'])->name('show');
                Route::patch('/{loan}/approve',   [SekdosLoanController::class, 'approve'])->name('approve');
                Route::patch('/{loan}/reject',    [SekdosLoanController::class, 'reject'])->name('reject');
                Route::patch('/{loan}/return',    [SekdosLoanController::class, 'return'])->name('return');
            });

            // ── Jadwal Kelas ────────────────────────────────
            Route::resource('schedules', ScheduleController::class)->except(['show']);
            Route::patch('/schedules/{schedule}/toggle-lecturer',
                [ScheduleController::class, 'toggleLecturerStatus']
            )->name('schedules.toggle-lecturer');

            // ── Inventaris ──────────────────────────────────
            Route::resource('inventories', InventoryController::class)->except(['show']);

            // ── Laporan ─────────────────────────────────────
            Route::get('/reports',            [ReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
        });
});
