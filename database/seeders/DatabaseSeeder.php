<?php

namespace Database\Seeders;

use App\Models\ClassSchedule;
use App\Models\Inventory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── Users ───────────────────────────────────────────

        User::create([
            'npm_or_nip' => 'SEKDOS01',
            'name'       => 'Sekretaris Dosen',
            'email'      => 'sekdos@kampus.ac.id',
            'password'   => 'password',
            'role'       => 'sekdos',
            'phone_number' => '081200000001',
        ]);

        User::create([
            'npm_or_nip' => '50421001',
            'name'       => 'Rava',
            'email'      => 'rava@kampus.ac.id',
            'password'   => 'password',
            'role'       => 'mahasiswa',
            'class_name' => '3KA01',
            'phone_number' => '081200000002',
        ]);

        User::create([
            'npm_or_nip' => '50421002',
            'name'       => 'Budi',
            'email'      => 'budi@kampus.ac.id',
            'password'   => 'password',
            'role'       => 'mahasiswa',
            'class_name' => '3KA02',
            'phone_number' => '081200000003',
        ]);

        // ── Inventories ─────────────────────────────────────

        $inventories = [
            ['item_code' => 'INF-01', 'name' => 'Infocus Epson EB-X51',   'category' => 'infocus'],
            ['item_code' => 'INF-02', 'name' => 'Infocus Epson EB-W06',   'category' => 'infocus'],
            ['item_code' => 'INF-03', 'name' => 'Infocus BenQ MS560',     'category' => 'infocus'],
            ['item_code' => 'RMT-01', 'name' => 'Remote Epson EB-X51',    'category' => 'remote'],
            ['item_code' => 'RMT-02', 'name' => 'Remote Epson EB-W06',    'category' => 'remote'],
            ['item_code' => 'RMT-03', 'name' => 'Remote BenQ MS560',      'category' => 'remote'],
            ['item_code' => 'HDMI-01','name' => 'Kabel HDMI 3 Meter',     'category' => 'kabel'],
            ['item_code' => 'HDMI-02','name' => 'Kabel HDMI 5 Meter',     'category' => 'kabel'],
            ['item_code' => 'SPD-01', 'name' => 'Spidol Whiteboard Hitam','category' => 'lainnya'],
            ['item_code' => 'SPD-02', 'name' => 'Spidol Whiteboard Merah','category' => 'lainnya'],
        ];

        foreach ($inventories as $item) {
            Inventory::create(array_merge($item, ['status' => 'available']));
        }

        // ── Class Schedules (hari ini, deteksi otomatis) ────

        $dayMap = [
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];

        $today = Carbon::now()->locale('en')->dayName; // e.g. "Monday"
        $hariIni = $dayMap[$today] ?? 'Senin'; // fallback Senin jika Minggu

        // Jadwal 1 — dosen hadir (present)
        ClassSchedule::create([
            'day_of_week'     => $hariIni,
            'start_time'      => '08:00',
            'end_time'        => '10:30',
            'room_name'       => 'D-411',
            'class_name'      => '3KA01',
            'subject_name'    => 'Pemrograman Web Lanjut',
            'lecturer_name'   => 'Ir. Suharyanto, M.Kom.',
            'lecturer_status' => 'present',
        ]);

        // Jadwal 2 — dosen tidak hadir (absent)
        ClassSchedule::create([
            'day_of_week'     => $hariIni,
            'start_time'      => '10:45',
            'end_time'        => '13:15',
            'room_name'       => 'D-412',
            'class_name'      => '3KA01',
            'subject_name'    => 'Basis Data Lanjut',
            'lecturer_name'   => 'Dr. Lestari, M.T.',
            'lecturer_status' => 'absent',
        ]);

        // Jadwal 3 — kelas lain (3KA02) sebagai variasi
        ClassSchedule::create([
            'day_of_week'     => $hariIni,
            'start_time'      => '13:30',
            'end_time'        => '16:00',
            'room_name'       => 'D-413',
            'class_name'      => '3KA02',
            'subject_name'    => 'Jaringan Komputer',
            'lecturer_name'   => 'Drs. Ahmad Fauzi, M.Kom.',
            'lecturer_status' => 'present',
        ]);
    }
}
