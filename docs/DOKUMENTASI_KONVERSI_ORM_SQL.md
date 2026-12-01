# DOKUMENTASI KONVERSI ELOQUENT ORM KE QUERY SQL MENTAH
**Aplikasi:** Chefonomics (Manajemen Resep, HPP, & Produksi Kuliner Siswa)  
**Nama / Rombel:** ........................................  
**Tanggal:** 29 November 2026  

---

## 📌 Ringkasan Ketentuan
1. **Parameter Binding:** Seluruh query SQL mentah menggunakan *prepared statements* dengan tanda tanya (`?`) untuk mencegah *SQL Injection*.
2. **Relasi (JOIN):** Menghubungkan tabel menggunakan `INNER JOIN` dengan mencantumkan kolom kunci primer (*Primary Key*) dan kunci asing (*Foreign Key*).
3. **Transaksi Database (ACID):** Menggunakan blok `START TRANSACTION`, `COMMIT`, dan `ROLLBACK` untuk menjamin konsistensi multi-operasi.
4. **Agregasi & Pengelompokan:** Menggunakan fungsi `COUNT()`, `SUM()`, klausul `GROUP BY`, dan filter kelompok `HAVING`.

---

## Proses 1: ORM Tanpa Relasi (Satu Tabel)
Mengambil seluruh acuan standar biaya (bahan baku & operasional) yang berstatus aktif untuk kebutuhan panduan kalkulasi HPP.

- **Lokasi file dan method:** `app/Http/Controllers/PanduanHargaController.php` — Method `index()`

### Kode ORM
```php
$standarBiayaList = StandarBiaya::where('status', 'aktif')
    ->orderBy('id', 'asc')
    ->get();
```

### Query SQL Mentah
```sql
SELECT id, nama_biaya, kategori, jumlah, satuan, status, created_at, updated_at
FROM standar_biaya
WHERE status = ?
ORDER BY id ASC;
```

### Implementasi di Laravel
```php
$standarBiayaList = DB::select(
    'SELECT id, nama_biaya, kategori, jumlah, satuan, status, created_at, updated_at
     FROM standar_biaya
     WHERE status = ?
     ORDER BY id ASC',
    ['aktif']
);
```

> **Penjelasan:**  
> Query ini membaca satu tabel tunggal (`standar_biaya`) untuk memfilter baris data berdasarkan nilai kolom `status` menggunakan parameter binding `?`, kemudian mengurutkan hasilnya dari ID terlama ke terbaru.

---

## Proses 2: ORM dengan Relasi (Resep & Kategori)
Menampilkan daftar resep masakan milik siswa yang sedang login beserta nama kategori resepnya (`Resep` *belongsTo* `KategoriResep`).

- **Lokasi file dan method:** `app/Http/Controllers/ProductionController.php` — Method `index()`

### Kode ORM
```php
$myRecipes = Resep::with('kategori')
    ->where('user_id', $userId)
    ->orderBy('judul_resep', 'asc')
    ->get();
```

### Query SQL Mentah
```sql
SELECT 
    resep.id, 
    resep.judul_resep, 
    resep.porsi, 
    resep.total_biaya, 
    resep.harga_jual, 
    kategori_resep.nama_kategori
FROM resep
INNER JOIN kategori_resep ON kategori_resep.id = resep.kategori_resep_id
WHERE resep.user_id = ?
ORDER BY resep.judul_resep ASC;
```

### Implementasi di Laravel
```php
$myRecipes = DB::select(
    'SELECT 
        resep.id, 
        resep.judul_resep, 
        resep.porsi, 
        resep.total_biaya, 
        resep.harga_jual, 
        kategori_resep.nama_kategori
     FROM resep
     INNER JOIN kategori_resep ON kategori_resep.id = resep.kategori_resep_id
     WHERE resep.user_id = ?
     ORDER BY resep.judul_resep ASC',
    [$userId]
);
```

> **Penjelasan (Jenis JOIN dan Kolom Penghubung):**  
> Menggunakan **INNER JOIN** yang menghubungkan tabel `resep` dengan tabel master `kategori_resep` melalui kolom kunci `kategori_resep.id = resep.kategori_resep_id`, sehingga data nama kategori dapat ditarik langsung dalam satu kali eksekusi query.

---

## Proses 3: ORM dengan Relasi (Pengajuan Bahan & Siswa)
Menampilkan daftar pengajuan bahan baku berstatus `'menunggu'` untuk dimoderasi oleh guru, lengkap dengan identitas nama siswa pemohonnya (`PengajuanBahan` *belongsTo* `User`).

- **Lokasi file dan method:** `app/Http/Controllers/ModerasiBahanController.php` — Method `index()`

### Kode ORM
```php
$pengajuanList = PengajuanBahan::with('user')
    ->where('status', 'menunggu')
    ->orderBy('created_at', 'desc')
    ->get();
```

### Query SQL Mentah
```sql
SELECT 
    pengajuan_bahan.id, 
    pengajuan_bahan.nama_bahan, 
    pengajuan_bahan.harga_diajukan, 
    pengajuan_bahan.status, 
    users.name AS nama_siswa, 
    users.username
FROM pengajuan_bahan
INNER JOIN users ON users.id = pengajuan_bahan.user_id
WHERE pengajuan_bahan.status = ?
ORDER BY pengajuan_bahan.created_at DESC;
```

### Implementasi di Laravel
```php
$pengajuanList = DB::select(
    'SELECT 
        pengajuan_bahan.id, 
        pengajuan_bahan.nama_bahan, 
        pengajuan_bahan.harga_diajukan, 
        pengajuan_bahan.status, 
        users.name AS nama_siswa, 
        users.username
     FROM pengajuan_bahan
     INNER JOIN users ON users.id = pengajuan_bahan.user_id
     WHERE pengajuan_bahan.status = ?
     ORDER BY pengajuan_bahan.created_at DESC',
    ['menunggu']
);
```

> **Penjelasan (Jenis JOIN dan Kolom Penghubung):**  
> Menggunakan **INNER JOIN** antara tabel transaksi `pengajuan_bahan` dan tabel `users` pada relasi kunci `users.id = pengajuan_bahan.user_id` untuk mengambil nama lengkap dan username siswa yang mengajukan bahan.

---

## Proses 4: ORM dengan Database Transaction (ACID)
Persetujuan perubahan harga bahan baku oleh Guru: sistem wajib mencatat riwayat perubahan harga, memperbarui master harga bahan, dan memperbarui status pengajuan secara bersamaan.

- **Lokasi file dan method:** `app/Http/Controllers/ModerasiBahanController.php` — Method `setujui()`

### Kode ORM
```php
DB::transaction(function () use ($pengajuan, $guruId) {
    // 1. Catat riwayat perubahan harga
    RiwayatHarga::create([
        'bahan_id'   => $pengajuan->bahan_baku_id,
        'harga_lama' => $pengajuan->harga_lama,
        'harga_baru' => $pengajuan->harga_diajukan,
    ]);

    // 2. Perbarui harga acuan di tabel master bahan baku
    BahanBaku::where('id', $pengajuan->bahan_baku_id)->update([
        'harga_beli' => $pengajuan->harga_diajukan,
        'updated_at' => now(),
    ]);

    // 3. Ubah status pengajuan menjadi disetujui
    $pengajuan->update([
        'status'        => 'disetujui',
        'guru_id'       => $guruId,
        'diproses_pada' => now(),
    ]);
});
```

### Query SQL Mentah (Transaction Block)
```sql
-- Memulai blok transaksi database
START TRANSACTION;

-- Operasi 1: Catat log riwayat perubahan harga
INSERT INTO riwayat_harga (bahan_id, harga_lama, harga_baru, created_at, updated_at)
VALUES (?, ?, ?, NOW(), NOW());

-- Operasi 2: Update nominal harga pada tabel master bahan baku
UPDATE bahan_baku
SET harga_beli = ?, updated_at = NOW()
WHERE id = ?;

-- Operasi 3: Update status pengajuan beserta ID guru pemroses
UPDATE pengajuan_bahan
SET status = 'disetujui', guru_id = ?, diproses_pada = NOW(), updated_at = NOW()
WHERE id = ?;

-- Eksekusi permanen jika ketiga query berhasil
COMMIT;

-- Batalkan seluruh operasi jika salah satu query gagal
-- ROLLBACK;
```

### Implementasi di Laravel
```php
DB::beginTransaction();
try {
    DB::insert(
        'INSERT INTO riwayat_harga (bahan_id, harga_lama, harga_baru, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())',
        [$pengajuan->bahan_baku_id, $pengajuan->harga_lama, $pengajuan->harga_diajukan]
    );

    DB::update(
        'UPDATE bahan_baku SET harga_beli = ?, updated_at = NOW() WHERE id = ?',
        [$pengajuan->harga_diajukan, $pengajuan->bahan_baku_id]
    );

    DB::update(
        'UPDATE pengajuan_bahan SET status = ?, guru_id = ?, diproses_pada = NOW(), updated_at = NOW() WHERE id = ?',
        ['disetujui', $guruId, $pengajuan->id]
    );

    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();
    throw $e;
}
```

> **Penjelasan (Urutan Operasi & Integritas Transaksi):**  
> Ketiga query (`INSERT riwayat_harga`, `UPDATE bahan_baku`, dan `UPDATE pengajuan_bahan`) wajib berhasil serentak. Jika salah satu query gagal (misal koneksi terputus atau foreign key tidak cocok), perintah `ROLLBACK` otomatis membatalkan seluruh perubahan agar tidak timbul selisih data acuan harga di sistem.

---

## Proses 5: ORM Agregasi & Operasi Kompleks (GROUP BY & HAVING)
Merekapitulasi total pengeluaran praktikum dan jumlah transaksinya per kategori, lalu memfilter kategori yang total belanjanya mencapai batas nominal tertentu.

- **Lokasi file dan method:** `app/Http/Controllers/Guru/FinancialReportController.php` — Method `index()`

### Kode ORM
```php
$expenseByCategory = ProductionExpense::select(
        'category',
        DB::raw('COUNT(*) as total_transaksi'),
        DB::raw('SUM(amount) as total_pengeluaran')
    )
    ->groupBy('category')
    ->havingRaw('SUM(amount) >= ?', [$minNominal])
    ->orderByDesc('total_pengeluaran')
    ->get();
```

### Query SQL Mentah
```sql
SELECT 
    category, 
    COUNT(*) AS total_transaksi, 
    SUM(amount) AS total_pengeluaran
FROM production_expenses
GROUP BY category
HAVING SUM(amount) >= ?
ORDER BY total_pengeluaran DESC;
```

### Implementasi di Laravel
```php
$expenseByCategory = DB::select(
    'SELECT 
        category, 
        COUNT(*) AS total_transaksi, 
        SUM(amount) AS total_pengeluaran
     FROM production_expenses
     GROUP BY category
     HAVING SUM(amount) >= ?
     ORDER BY total_pengeluaran DESC',
    [$minNominal]
);
```

> **Penjelasan (Fungsi Agregat, GROUP BY, dan HAVING):**  
> - **Fungsi Agregat:** `COUNT(*)` menghitung total nota/transaksi belanja, dan `SUM(amount)` menjumlahkan total rupiah yang dikeluarkan.  
> - **GROUP BY:** Mengelompokkan kalkulasi berdasarkan kolom `category` (Bahan Baku, Kemasan, Operasional).  
> - **HAVING:** Memfilter kelompok setelah agregasi (`HAVING SUM(amount) >= ?`) agar hanya kategori dengan total pengeluaran signifikan yang ditampilkan.
