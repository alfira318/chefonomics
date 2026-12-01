# ENGINEERING DOCS — PROYEK CHEFONOMICS
Dokumentasi teknis resmi seluruh modul sistem Chefonomics.
URL Notion Board: https://app.notion.com/p/33bd063c961b83abaa5b01784ecf77fe?v=67fd063c961b83cf84f188c9a5717c66

---

## DAFTAR MODUL / FITUR
1. [Fitur 1: Autentikasi Pengguna (Login & Register)](#fitur-1-autentikasi-pengguna-login--register)
2. [Fitur 2: Master Data Bahan Baku & Master Harga Global](#fitur-2-master-data-bahan-baku--master-harga-global)
3. [Fitur 3: Pengajuan & Moderasi Bahan Baku](#fitur-3-pengajuan--moderasi-bahan-baku)
4. [Fitur 4: Manajemen Resep & Kalkulasi Otomatis HPP](#fitur-4-manajemen-resep--kalkulasi-otomatis-hpp)
5. [Fitur 5: Resep Favorit (Bookmark)](#fitur-5-resep-favorit-bookmark)
6. [Fitur 6: Pencatatan & Riwayat Produksi Praktikum (Batch Cooking)](#fitur-6-pencatatan--riwayat-produksi-praktikum-batch-cooking)
7. [Fitur 7: Distribusi & Penjualan Hasil Praktikum](#fitur-7-distribusi--penjualan-hasil-praktikum)
8. [Fitur 8: Laporan Keuangan Produksi & Ekspor (Excel & PDF)](#fitur-8-laporan-keuangan-produksi--ekspor-excel--pdf)
9. [Fitur 9: Manajemen Pengguna (User Management - Admin)](#fitur-9-manajemen-pengguna-user-management---admin)

---

# Fitur 1: Autentikasi Pengguna (Login & Register)

# Objective
Menyediakan gerbang autentikasi mandiri (Login & Register Siswa) serta Logout yang aman bagi ekosistem Chefonomics, guna memfasilitasi akses terisolasi bagi Siswa, Guru, dan Administrator dalam mengelola formula resep standar, kalkulasi HPP otomatis, pengajuan bahan, dan pencatatan produksi praktikum sekolah.

# Acceptance Criteria
- [x] Pengguna dapat masuk (login) menggunakan Username atau Email beserta kata sandi yang valid.
- [x] Sistem melakukan regenerasi session ID setelah login berhasil untuk mencegah eksploitasi Session Fixation.
- [x] Sistem secara dinamis mengarahkan (redirect) pengguna ke dashboard yang sesuai dengan role: admin -> /admin/dashboard, guru -> /guru/dashboard, siswa -> /dashboard.
- [x] Calon pengguna (Siswa) dapat mendaftarkan akun secara mandiri melalui form /register dengan default role = 'siswa'.
- [x] Sistem memvalidasi keunikan field username (4–15 karakter) dan email pada tabel users.
- [x] Kata sandi wajib dienkripsi menggunakan hashing Bcrypt (Hash::make) dan diverifikasi melalui field konfirmasi kata sandi (confirmed).
- [x] Pengguna yang sudah login dicegah mengakses kembali rute tamu (/login dan /register) via middleware IsGuest.
- [x] Pengguna dapat keluar (logout) secara aman melalui request HTTP POST dengan proteksi CSRF, pembersihan session, dan regenerasi token CSRF.
- [ ] (Out of Scope) Registrasi mandiri untuk akun role guru dan admin.
- [ ] (Out of Scope) Fitur reset kata sandi mandiri via email SMTP.

---

# Table
- Table name: users
- Model: App\Models\User
- Migration: 0001_01_01_000000_create_users_table.php
- Relasi: hasMany(Resep::class), hasMany(Production::class), hasMany(FavoritResep::class), hasMany(PengajuanBahan::class)
- Kolom:
  | Nama Kolom | Tipe Data | Nullable | Default | Keterangan |
  | :--- | :--- | :---: | :---: | :--- |
  | id | BIGINT UNSIGNED | No | Auto Increment | Primary key unik setiap pengguna |
  | name | VARCHAR(255) | No | - | Nama lengkap siswa, guru, atau admin |
  | username | VARCHAR(255) | No | - | Username unik untuk login alternatif |
  | email | VARCHAR(255) | No | - | Alamat email unik pengguna |
  | phone | VARCHAR(255) | Yes | NULL | Nomor telepon / WhatsApp aktif |
  | password | VARCHAR(255) | No | - | Kata sandi terenkripsi (Hash Bcrypt) |
  | role | VARCHAR(255) | No | 'siswa' | Hak akses: 'admin', 'guru', atau 'siswa' |

# Controller & Route
- Controller: App\Http\Controllers\AuthController (showLogin, login, showRegister, register, logout)
- Route:
  - GET /login (login, middleware: IsGuest)
  - POST /login (middleware: IsGuest)
  - GET /register (register, middleware: IsGuest)
  - POST /register (middleware: IsGuest)
  - POST /logout (logout, middleware: IsLoggedIn)
- Validasi: username (required), password (required), name (required), email (required|email|unique:users,email), password (confirmed|min:8|max:15).
- Hak akses: Tamu untuk login/register, Authenticated untuk logout.

# View (Blade)
- resources/views/layout/auth.blade.php
- resources/views/login.blade.php
- resources/views/register.blade.php

# Flow
1. Siswa mendaftar di /register -> data disimpan role 'siswa' -> redirect ke /login.
2. Pengguna mengisi username/email dan password di /login -> sistem cek kredensial & regenerate session -> redirect ke dashboard spesifik role.
3. Pengguna menekan logout -> sesi di-flush & token di-regenerate -> kembali ke /login.

# Code
```php
public function login(Request $request) {
    $loginInput = trim($request->input('username', ''));
    $loginField = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    $credentials = [$loginField => $loginInput, 'password' => $request->password];
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $role = strtolower(Auth::user()->role ?? 'siswa');
        if ($role === 'admin') return redirect()->intended(route('admin.dashboard'));
        if ($role === 'guru') return redirect()->intended(route('guru.dashboard'));
        return redirect()->intended(route('dashboard'));
    }
    return back()->with('error', 'Username/email atau kata sandi salah!');
}
```

# Edge Cases
- Deteksi otomatis email vs username via filter_var.
- Mass assignment escalation dicegah dengan hardcoding role = 'siswa'.
- Akses route tamu oleh user login dicegat middleware IsGuest.

# Testing
- [x] Login dengan username atau email valid berhasil masuk ke dashboard sesuai role
- [x] Kredensial tidak valid ditolak dan menampilkan error
- [x] Registrasi siswa dengan email/username duplikat ditolak validasi unique
- [x] Password konfirmasi yang tidak cocok ditolak validasi confirmed
- [x] Logout membersihkan session dan token CSRF secara aman

# Deployment
- [x] php artisan migrate
- [x] php artisan db:seed
- [x] php artisan optimize:clear
- Rollback: php artisan migrate:rollback --step=1

# Changelog & Catatan
- 2026-09-24: Migrasi awal tabel users dibuat dengan role, username, email.
- 2026-11-23: Implementasi middleware proteksi role (IsGuest, IsLoggedIn, IsAdmin, IsGuru, IsSiswa).

# Definition of Done
- [x] Sesuai acceptance criteria dan seluruh test passed.
- [x] PR di-merge ke branch main.

---

# Fitur 2: Master Data Bahan Baku & Master Harga Global
(Seluruh detail spesifikasi dari katalog bahan baku, auto SKU generator, filter/search, dan tabel riwayat_harga).

# Fitur 3: Pengajuan & Moderasi Bahan Baku
(Seluruh spesifikasi approval/reject/clarify bahan baku, DB transaction, pessimistic lock lockForUpdate).

# Fitur 4: Manajemen Resep & Kalkulasi Otomatis HPP
(Seluruh formula ResepCalculator, konversi unit bobot & volume, instruksi resep, dan live cost breakdown).

# Fitur 5: Resep Favorit (Bookmark)
(Seluruh alur toggle favorit resep, galeri koleksi favorit pribadi di /favorit, cascade delete).

# Fitur 6: Pencatatan & Riwayat Produksi Praktikum (Batch Cooking)
(Seluruh pencatatan produksi siswa, ownership guard resep, dan portal pemantauan guru di /guru/produksi-siswa).

# Fitur 7: Distribusi & Penjualan Hasil Praktikum
(Seluruh manajemen outlet, over-distribution guard via lockForUpdate, pencatatan terjual/retur, kas masuk otomatis).

# Fitur 8: Laporan Keuangan Produksi & Ekspor (Excel & PDF)
(Seluruh KPI kas riil, laba/rugi bersih, ekspor .xlsx via Maatwebsite Excel, cetak PDF via DomPDF).

# Fitur 9: Manajemen Pengguna (User Management - Admin)
(Seluruh pengelolaan akun Guru & Admin, auto-slug username, proteksi akun Super Admin ID 1, dan self-demotion guard).
