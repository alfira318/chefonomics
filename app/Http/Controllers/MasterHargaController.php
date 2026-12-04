<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\KategoriBahan;
use App\Models\PengajuanBahan;
use App\Models\RiwayatHarga;
use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterHargaController extends Controller
{
    /**
     * Tampilkan halaman utama Master Harga Global
     */
    public function index(Request $request)
    {
        // 1. Ringkasan Statistik
        $totalBahan = BahanBaku::count();
        $totalAktif = BahanBaku::whereIn('status', ['aktif', 'approved'])->count();
        $persenAktif = $totalBahan > 0 ? round(($totalAktif / $totalBahan) * 100, 1) : 0;
        $perluDitinjau = BahanBaku::whereNotIn('status', ['aktif', 'approved'])->count();

        // 2. Data Kategori & Satuan untuk Filter dan Form
        $kategoriList = KategoriBahan::withCount('bahanBaku')->orderBy('nama_kategori')->get();
        $satuanList = Satuan::orderBy('nama_satuan')->get();

        // 3. Query Master Bahan Baku dengan Relasi
        $query = BahanBaku::with(['kategori', 'satuan']);

        // Filter Pencarian (Nama Bahan atau Kode SKU)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_bahan', 'like', "%{$search}%")
                  ->orWhere('kode_sku', 'like', "%{$search}%");
            });
        }

        // Filter Kategori (bisa via id atau nama kategori dari chip)
        if ($request->filled('kategori') && $request->kategori !== 'semua') {
            $kategoriParam = $request->kategori;
            if (is_numeric($kategoriParam)) {
                $query->where('kategori_bahan_id', $kategoriParam);
            } else {
                $query->whereHas('kategori', function ($q) use ($kategoriParam) {
                    $q->where('nama_kategori', $kategoriParam);
                });
            }
        }

        // Filter Status
        if ($request->filled('status') && $request->status !== 'semua') {
            $statusParam = strtolower($request->status);
            if ($statusParam === 'aktif') {
                $query->whereIn('status', ['aktif', 'approved']);
            } elseif (in_array($statusParam, ['perlu_ditinjau', 'perlu tinjau', 'pending', 'review'])) {
                $query->whereNotIn('status', ['aktif', 'approved']);
            } else {
                $query->where('status', $statusParam);
            }
        }

        // Urutan: sesuai urutan database (id asc) agar sama persis dengan tabel bahan_baku
        $query->orderBy('id', 'asc');

        // Pagination 6 item per halaman sesuai mockup Figma
        $bahanList = $query->paginate(6)->withQueryString();

        // Pengajuan milik user saat ini (untuk Siswa) & total pengajuan menunggu (untuk notifikasi Guru)
        $pengajuanSaya = auth()->check()
            ? PengajuanBahan::with(['kategori', 'satuan'])->where('user_id', auth()->id())->latest()->get()
            : collect();
        $pendingPengajuanCount = PengajuanBahan::where('status', 'menunggu')->count();

        return view('master-harga', [
            'bahanList' => $bahanList,
            'totalBahan' => $totalBahan,
            'totalAktif' => $totalAktif,
            'persenAktif' => $persenAktif,
            'perluDitinjau' => $perluDitinjau,
            'kategoriList' => $kategoriList,
            'satuanList' => $satuanList,
            'selectedSearch' => $request->search ?? '',
            'selectedKategori' => $request->kategori ?? '',
            'selectedStatus' => $request->status ?? '',
            'pengajuanSaya' => $pengajuanSaya,
            'pendingPengajuanCount' => $pendingPengajuanCount,
        ]);
    }

    /**
     * Simpan data harga bahan baru langsung (Khusus Guru / Admin)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kode_sku' => 'nullable|string|max:50|unique:bahan_baku,kode_sku',
            'kategori_bahan_id' => 'required|exists:kategori_bahan,id',
            'satuan_id' => 'required|exists:satuan,id',
            'harga_beli' => 'required|numeric|min:0',
            'status' => 'required|string|in:aktif,perlu_ditinjau,approved,pending',
        ], [
            'nama_bahan.required' => 'Nama bahan baku wajib diisi.',
            'kode_sku.unique' => 'Kode SKU sudah digunakan oleh bahan lain.',
            'kategori_bahan_id.required' => 'Pilih kategori bahan.',
            'satuan_id.required' => 'Pilih satuan bahan.',
            'harga_beli.required' => 'Harga acuan wajib diisi.',
            'harga_beli.min' => 'Harga acuan tidak boleh kurang dari 0.',
        ]);

        // Jika SKU kosong, generate otomatis
        if (empty($validated['kode_sku'])) {
            $kategori = KategoriBahan::find($validated['kategori_bahan_id']);
            $sku = BahanBaku::generateSku($kategori?->nama_kategori);
            while (BahanBaku::where('kode_sku', $sku)->exists()) {
                $sku = BahanBaku::generateSku($kategori?->nama_kategori, rand(100, 999));
            }
            $validated['kode_sku'] = $sku;
        }

        $validated['user_id'] = auth()->id() ?? 1;
        $validated['kuantitas_beli'] = 1;

        $bahan = BahanBaku::create($validated);

        // Catat riwayat harga awal
        RiwayatHarga::create([
            'bahan_id' => $bahan->id,
            'harga_lama' => $bahan->harga_beli,
            'harga_baru' => $bahan->harga_beli,
        ]);

        return redirect()->route('master-harga')->with('success', 'Data bahan "' . $bahan->nama_bahan . '" berhasil ditambahkan ke Master Harga.');
    }

    /**
     * Perbarui data harga bahan baku langsung (Khusus Guru / Admin)
     */
    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kode_sku' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('bahan_baku', 'kode_sku')->ignore($bahanBaku->id),
            ],
            'kategori_bahan_id' => 'required|exists:kategori_bahan,id',
            'satuan_id' => 'required|exists:satuan,id',
            'harga_beli' => 'required|numeric|min:0',
            'status' => 'required|string|in:aktif,perlu_ditinjau,approved,pending',
        ], [
            'nama_bahan.required' => 'Nama bahan baku wajib diisi.',
            'kode_sku.unique' => 'Kode SKU sudah digunakan oleh bahan lain.',
            'kategori_bahan_id.required' => 'Pilih kategori bahan.',
            'satuan_id.required' => 'Pilih satuan bahan.',
            'harga_beli.required' => 'Harga acuan wajib diisi.',
            'harga_beli.min' => 'Harga acuan tidak boleh kurang dari 0.',
        ]);

        // Catat riwayat harga jika ada perubahan harga
        if ((float) $bahanBaku->harga_beli != (float) $validated['harga_beli']) {
            RiwayatHarga::create([
                'bahan_id' => $bahanBaku->id,
                'harga_lama' => $bahanBaku->harga_beli,
                'harga_baru' => $validated['harga_beli'],
            ]);
        }

        if (empty($validated['kode_sku'])) {
            $validated['kode_sku'] = $bahanBaku->kode_sku ?: BahanBaku::generateSku(null, $bahanBaku->id);
        }

        $bahanBaku->update($validated);
        $bahanBaku->touch(); // Perbarui tanggal updated_at

        return redirect()->route('master-harga')->with('success', 'Harga acuan bahan "' . $bahanBaku->nama_bahan . '" berhasil diperbarui.');
    }

    /**
     * Siswa: Ajukan Perubahan Harga Bahan yang Sudah Ada
     */
    public function ajukanPerubahanHarga(Request $request, BahanBaku $bahanBaku)
    {
        if (!auth()->check() || strtolower(auth()->user()->role ?? '') !== 'siswa') {
            return redirect()->route('master-harga')->with('error', 'Hanya siswa yang dapat mengajukan perubahan harga.');
        }

        $validated = $request->validate([
            'harga_diajukan' => 'required|numeric|min:0',
            'catatan_siswa' => 'nullable|string|max:500',
        ], [
            'harga_diajukan.required' => 'Nominal harga yang diajukan wajib diisi.',
            'harga_diajukan.min' => 'Harga yang diajukan tidak boleh kurang dari 0.',
        ]);

        // Cek apakah ada pengajuan perubahan harga untuk bahan ini yang masih menunggu dari siswa yang sama
        $cekExisting = PengajuanBahan::where('user_id', auth()->id())
            ->where('bahan_baku_id', $bahanBaku->id)
            ->where('status', 'menunggu')
            ->first();

        if ($cekExisting) {
            return back()->withInput()->with('error', 'Anda sudah memiliki pengajuan harga untuk bahan "' . $bahanBaku->nama_bahan . '" yang sedang menunggu persetujuan Guru.');
        }

        PengajuanBahan::create([
            'user_id' => auth()->id(),
            'bahan_baku_id' => $bahanBaku->id,
            'jenis_pengajuan' => 'perubahan_harga',
            'nama_bahan' => $bahanBaku->nama_bahan,
            'kode_sku' => $bahanBaku->kode_sku,
            'kategori_bahan_id' => $bahanBaku->kategori_bahan_id,
            'satuan_id' => $bahanBaku->satuan_id,
            'kuantitas' => $bahanBaku->kuantitas_beli ?: 1,
            'harga_lama' => $bahanBaku->harga_beli,
            'harga_diajukan' => $validated['harga_diajukan'],
            'catatan_siswa' => $validated['catatan_siswa'] ?? null,
            'status' => 'menunggu',
        ]);

        return redirect()->route('master-harga')->with('success', 'Pengajuan perubahan harga untuk "' . $bahanBaku->nama_bahan . '" berhasil dikirimkan ke Guru. Status saat ini: Menunggu.');
    }

    /**
     * Siswa: Ajukan Bahan Baku Baru yang Belum Ada di Master
     */
    public function ajukanBahanBaru(Request $request)
    {
        if (!auth()->check() || strtolower(auth()->user()->role ?? '') !== 'siswa') {
            return redirect()->route('master-harga')->with('error', 'Hanya siswa yang dapat mengajukan bahan baru.');
        }

        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kategori_bahan_id' => 'required|exists:kategori_bahan,id',
            'satuan_id' => 'required|exists:satuan,id',
            'kuantitas' => 'nullable|numeric|min:0.01',
            'harga_diajukan' => 'required|numeric|min:0',
            'catatan_siswa' => 'nullable|string|max:500',
        ], [
            'nama_bahan.required' => 'Nama bahan baku wajib diisi.',
            'kategori_bahan_id.required' => 'Pilih kategori bahan.',
            'satuan_id.required' => 'Pilih satuan bahan.',
            'harga_diajukan.required' => 'Harga acuan bahan wajib diisi.',
        ]);

        $kategori = KategoriBahan::find($validated['kategori_bahan_id']);
        $sku = BahanBaku::generateSku($kategori?->nama_kategori);

        PengajuanBahan::create([
            'user_id' => auth()->id(),
            'jenis_pengajuan' => 'bahan_baru',
            'nama_bahan' => $validated['nama_bahan'],
            'kode_sku' => $sku,
            'kategori_bahan_id' => $validated['kategori_bahan_id'],
            'satuan_id' => $validated['satuan_id'],
            'kuantitas' => $validated['kuantitas'] ?: 1,
            'harga_lama' => null,
            'harga_diajukan' => $validated['harga_diajukan'],
            'catatan_siswa' => $validated['catatan_siswa'] ?? null,
            'status' => 'menunggu',
        ]);

        return redirect()->route('master-harga')->with('success', 'Pengajuan bahan baku baru "' . $validated['nama_bahan'] . '" berhasil diajukan ke Guru. Status saat ini: Menunggu.');
    }
}
