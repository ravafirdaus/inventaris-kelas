# Project Brief: Sistem Informasi Peminjaman Inventaris Ruang Kelas (Universitas Gunadarma)

Bertindaklah sebagai Senior Full-Stack Laravel Developer dan UI/UX Engineer. Bangun aplikasi web lengkap **Sistem Informasi Peminjaman Inventaris Ruang Kelas** untuk lingkungan kampus Universitas Gunadarma menggunakan **Laravel**, **PostgreSQL**, dan **Tailwind CSS** (Vite).

## 1. Tujuan & Konteks Aplikasi
Aplikasi ini mendigitalisasi peminjaman inventaris ruang kelas (Infocus/Proyektor, Remote, Kabel HDMI, Spidol, dll.) di Sekretariat Dosen (Sekdos):
- Mengganti jaminan KTP fisik dengan **autentikasi Akun Kampus & profil KTM (NPM/NIM)**.
- Mencegah penyalahgunaan inventaris saat jam kosong dengan **validasi otomatis jadwal kelas dan status kehadiran dosen**.
- Memantau ketersediaan barang secara real-time dan mencegah *double booking*.

## 2. Tech Stack & Konfigurasi
- **Framework:** Laravel (versi terbaru yang terpasang di environment)
- **Database:** PostgreSQL (`pgsql` connection)
- **Frontend:** Blade Templates + Tailwind CSS (via Vite) + Alpine.js (untuk interaktivitas ringan seperti modal, filter, dan multi-select item)
- **Icons:** Lucide Icons / Heroicons (SVG)

## 3. Skema Database (Migrations & Models)
Buat file migration, Eloquent Model beserta relasinya untuk tabel berikut:

1. `users`:
   - `id`, `npm_or_nip` (string, unique), `name`, `email` (unique), `password`, `role` (enum/string: `mahasiswa`, `sekdos`, `admin`), `class_name` (string, nullable), `phone_number` (string), `ktm_image_url` (string, nullable), `is_active` (boolean, default true), `timestamps`.
2. `inventories`:
   - `id`, `item_code` (string, unique, misal: `INF-01`, `RMT-01`), `name` (string), `category` (string: `infocus`, `remote`, `kabel`, `lainnya`), `status` (string: `available`, `borrowed`, `maintenance`), `description` (text, nullable), `timestamps`.
3. `class_schedules`:
   - `id`, `day_of_week` (string: `Senin` s/d `Sabtu`), `start_time` (time), `end_time` (time), `room_name` (string), `class_name` (string), `subject_name` (string), `lecturer_name` (string), `lecturer_status` (string: `present`, `absent`, `rescheduled`, default `present`), `timestamps`.
4. `loans`:
   - `id`, `loan_code` (string, unique, misal: `LN-20261129-001`), `user_id` (FK -> `users`), `schedule_id` (FK -> `class_schedules`), `phone_number` (string), `borrowed_at` (timestamp, nullable), `returned_at` (timestamp, nullable), `status` (string: `pending`, `borrowed`, `returned`, `rejected`), `verified_by` (FK -> `users`, nullable), `return_condition_note` (text, nullable), `timestamps`.
5. `loan_items`:
   - `id`, `loan_id` (FK -> `loans`, cascade on delete), `inventory_id` (FK -> `inventories`), `timestamps`.

## 4. Aturan Bisnis & Validasi Ketat (Core Logic)
Implementasikan logika berikut pada Controller / Service Layer:
1. **Middleware Role:** Pisahkan akses `/mahasiswa/*` dan `/sekdos/*`. Pengguna yang belum login diarahkan ke `/login`.
2. **Validasi Jadwal & Dosen (Wajib):**
   - Mahasiswa hanya bisa mengajukan peminjaman jika `class_name` miliknya cocok dengan `class_schedules` pada hari ini (`day_of_week` sesuai hari berjalan) dan jam kelas sedang berlangsung atau akan dimulai (toleransi 30 menit sebelum `start_time` hingga `end_time`).
   - Jika `lecturer_status` bernilai `absent` (Dosen Tidak Hadir / Kelas Kosong), tombol ajukan peminjaman harus **disabled** dan backend wajib menolak request dengan pesan error yang jelas.
   - *Catatan Pengujian:* Sediakan toggle/mode "Bypass Cek Jam (Mode Demo)" di seeder atau konfigurasi agar jadwal hari ini bisa langsung diuji kapan saja saat presentasi.
3. **Blokir Tanggungan Aktif:** Mahasiswa yang masih memiliki `loan` berstatus `pending` atau `borrowed` tidak boleh membuat peminjaman baru sebelum barang sebelumnya dikembalikan.
4. **Database Transaction & Anti Double-Booking:** Saat pengajuan atau verifikasi peminjaman, gunakan `DB::transaction()` dan `lockForUpdate()` pada tabel `inventories` untuk memastikan item yang dipilih benar-benar berstatus `available`.
5. **Otomatisasi Stok:**
   - Saat Sekdos menyetujui/serah terima barang (`status = borrowed`), ubah status seluruh `inventories` terkait menjadi `borrowed` dan isi `borrowed_at`.
   - Saat Sekdos memproses pengembalian (`status = returned`), ubah status seluruh `inventories` terkait kembali menjadi `available` (atau `maintenance` jika ada catatan rusak) dan isi `returned_at`.

## 5. Halaman & Fitur per Peran

### A. Autentikasi (`/login`)
- Form login menggunakan Email Kampus atau NPM/NIP + Password.
- Tampilan bersih, modern, dan responsif.

### B. Panel Mahasiswa (Mobile-First & Responsif)
1. **Dashboard Mahasiswa (`/mahasiswa/dashboard`):**
   - Kartu Profil KTM Digital (Nama, NPM, Kelas, Status Akun).
   - Daftar **Jadwal Kuliah Hari Ini** khusus kelas mahasiswa tersebut, lengkap dengan badge status dosen (`Dosen Hadir` / `Dosen Tidak Hadir`).
   - Tombol **"Pinjam Inventaris"** hanya aktif pada jadwal yang valid.
   - Status peminjaman aktif (jika ada) lengkap dengan **Kode Booking (`loan_code`)** yang besar dan mudah dibaca petugas Sekdos.
2. **Form Peminjaman (`/mahasiswa/loans/create/{schedule}`):**
   - Auto-fill (read-only): Nama, NPM, Kelas, Ruang, Mata Kuliah, Dosen, Jam Kuliah.
   - Input editable: Nomor HP/WhatsApp.
   - Multi-select checklist item inventaris yang berstatus `available` (dikelompokkan berdasarkan kategori).
3. **Riwayat Peminjaman (`/mahasiswa/loans`):**
   - Daftar riwayat peminjaman mahasiswa beserta status dan waktu pengembalian.

### C. Panel Admin Sekdos (Full-Width Dashboard)
1. **Dashboard Sekdos (`/sekdos/dashboard`):**
   - Statistik ringkas: Total Inventaris Tersedia, Sedang Dipinjam, Permintaan Menunggu (`pending`), dan Barang Rusak (`maintenance`).
   - Tabel **Antrean Permintaan & Peminjaman Aktif** dengan tombol aksi cepat (< 3 klik): **Verifikasi & Serahkan Barang**, **Tolak**, dan **Proses Pengembalian** (dengan modal catatan kondisi barang).
2. **Manajemen Jadwal & Status Dosen (`/sekdos/schedules`):**
   - CRUD jadwal kelas.
   - Tombol toggle cepat untuk mengubah `lecturer_status` (`present` / `absent`) agar langsung memblokir peminjaman kelas yang dosennya tidak hadir.
3. **Manajemen Inventaris (`/sekdos/inventories`):**
   - CRUD data barang (`item_code`, `name`, `category`, `status`, `description`).
4. **Riwayat & Laporan (`/sekdos/reports`):**
   - Filter berdasarkan tanggal, ruang, dan status.
   - Tombol cetak / ekspor CSV.

## 6. Standar UI/UX (Tema Universitas Gunadarma)
- **Palet Warna (Brand Identity Gunadarma):**
  - **Primary (Ungu Gunadarma):** Gunakan `#662D91` (atau Tailwind `purple-800`) dengan state hover `#4E2070` (`purple-900`) untuk tombol utama (CTA), indikator menu aktif di sidebar, dan aksen header.
  - **Secondary / Accent (Emas/Kuning Logo):** Gunakan `#EAB308` (`amber-500`) atau `#D97706` (`amber-600`) secara tipis/minimalis untuk highlight penting atau aksen ikon agar terlihat elegan dan tidak norak.
  - **Surface & Background:** Gunakan latar belakang utama abu-abu sangat lembut (`#F8FAFC` / `slate-50`) dan kartu/tabel putih bersih (`#FFFFFF`) dengan border halus (`#E2E8F0` / `slate-200`) agar warna ungu tetap menonjol dan nyaman dibaca lama.
  - **Warna Status (Semantic):**
    - Tersedia / Dosen Hadir: Hijau lembut (`bg-emerald-50 text-emerald-700 border-emerald-200`)
    - Menunggu / Dipinjam: Kuning/Amber (`bg-amber-50 text-amber-700 border-amber-200`)
    - Dosen Tidak Hadir / Rusak: Merah lembut (`bg-rose-50 text-rose-700 border-rose-200`)
- **Layout & Tipografi:**
  - Gunakan layout **full-width** yang lega (hindari container sempit yang kaku di tengah layar).
  - Gunakan sidebar navigasi rapi di kiri untuk desktop (Admin Sekdos) dan navigasi responsif (mobile-first) untuk Mahasiswa.
  - Desain **clean, modern, dan profesional** dengan hierarki tipografi yang tegas (font `Inter` atau `Plus Jakarta Sans`), jarak antar elemen yang proporsional, serta tabel data yang mudah dipindai.

## 7. Data Seeder (`DatabaseSeeder`)
Buat seeder otomatis berisi:
- 1 akun Admin Sekdos (`sekdos@kampus.ac.id` / `password`).
- 2 akun Mahasiswa dari kelas berbeda (`rava@kampus.ac.id` kelas `3KA01`, dan `budi@kampus.ac.id` kelas `3KA02` / `password`).
- Minimal 10 item inventaris realistis (`INF-01` s/d `INF-03` Infocus Epson, `RMT-01` s/d `RMT-03` Remote Proyektor/AC, `HDMI-01` s/d `HDMI-02` Kabel HDMI, `SPD-01` s/d `SPD-02` Spidol & Penghapus).
- Jadwal kelas untuk hari ini (sesuai hari saat seeder dijalankan) yang mencakup minimal 1 jadwal dengan dosen `present` dan 1 jadwal dengan dosen `absent` untuk menguji fitur pemblokiran otomatis.

## 8. Instruksi Eksekusi
Kerjakan secara bertahap dan pastikan tidak ada error:
1. Buat semua migrations, models, dan seeders terlebih dahulu.
2. Buat middleware, controllers, form requests, dan routes.
3. Buat seluruh Blade views dengan Tailwind CSS dan pastikan aset Vite ter-compile dengan benar.
4. Jelaskan perintah terminal yang perlu saya jalankan (`php artisan migrate --seed`, `npm run build`, dll.) setelah kode selesai dibuat.