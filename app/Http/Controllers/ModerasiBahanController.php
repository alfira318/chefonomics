<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\KategoriBahan;
use App\Models\PengajuanBahan;
use App\Models\RiwayatHarga;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ModerasiBahanController extends Controller
{
    /**
     * Tampilkan halaman utama Moderasi Bahan Baku untuk Guru/Admin
     */
    public function index(Request $request)
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        // 1. Ringkasan Statistik
        $perluDitinjau = PengajuanBahan::where('status', 'menunggu')->count();
        $diajukanHariIni = PengajuanBahan::where('status', 'menunggu')
            ->whereDate('created_at', $today)
            ->count();

        $disetujuiMingguIni = PengajuanBahan::where('status', 'disetujui')
            ->whereBetween('diproses_pada', [$startOfWeek, $endOfWeek])
            ->count();
        $avgDisetujuiPerHari = $disetujuiMingguIni > 0 ? max(1, round($disetujuiMingguIni / 7)) : 0;

        $perluKlarifikasi = PengajuanBahan::where('status', 'perlu_klarifikasi')->count();

        $ditolakMingguIni = PengajuanBahan::where('status', 'ditolak')
            ->whereBetween('diproses_pada', [$startOfWeek, $endOfWeek])
            ->count();

        $totalDiprosesMingguIni = $disetujuiMingguIni + $ditolakMingguIni;
        $persenDitolak = $totalDiprosesMingguIni > 0
            ? round(($ditolakMingguIni / $totalDiprosesMingguIni) * 100, 1)
            : 0;

        // 2. Kategori untuk filter dropdown
        $kategoriList = KategoriBahan::orderBy('nama_kategori')->get();

        // 3. Query Pengajuan dengan Relasi
        $query = PengajuanBahan::with(['user', 'kategori', 'satuan', 'bahanBaku', 'guru']);

        // Filter Pencarian (Nama bahan, nama siswa, atau username/NIS)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_bahan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($qu) use ($search) {
                      $qu->where('name', 'like', "%{$search}%")
                         ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Kategori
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

        // Filter Status (default 'menunggu' jika belum difilter, sesuai desain Figma)
        $selectedStatus = $request->has('status') ? $request->status : 'menunggu';
        if ($selectedStatus !== 'semua') {
            $query->where('status', $selectedStatus);
        }

        // Urutan: terbaru diajukan
        $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');

        // Pagination 4 item per halaman sesuai mockup Figma
        $pengajuanList = $query->paginate(4)->withQueryString();

        return view('admin.moderasi', [
            'pengajuanList' => $pengajuanList,
            'perluDitinjau' => $perluDitinjau,
            'diajukanHariIni' => $diajukanHariIni,
            'disetujuiMingguIni' => $disetujuiMingguIni,
            'avgDisetujuiPerHari' => $avgDisetujuiPerHari,
            'perluKlarifikasi' => $perluKlarifikasi,
            'ditolakMingguIni' => $ditolakMingguIni,
            'persenDitolak' => $persenDitolak,
            'kategoriList' => $kategoriList,
            'selectedSearch' => $request->search ?? '',
            'selectedKategori' => $request->kategori ?? '',
            'selectedStatus' => $selectedStatus,
        ]);
    }

    /**
     * Setujui satu pengajuan bahan
     */
    public function approve(Request $request, PengajuanBahan $pengajuan)
    {
        if (in_array($pengajuan->status, ['disetujui', 'ditolak'], true)) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($pengajuan, $request) {
            $pengajuan = PengajuanBahan::whereKey($pengajuan->id)->lockForUpdate()->firstOrFail();
            if (in_array($pengajuan->status, ['disetujui', 'ditolak'], true)) {
                return;
            }

            if ($pengajuan->jenis_pengajuan === 'perubahan_harga') {
                // Update harga bahan baku yang sudah ada
                $bahan = BahanBaku::whereKey($pengajuan->bahan_baku_id)->lockForUpdate()->firstOrFail();

                // Catat riwayat harga
                RiwayatHarga::create([
                    'bahan_id' => $bahan->id,
                    'harga_lama' => $bahan->harga_beli,
                    'harga_baru' => $pengajuan->harga_diajukan,
                ]);

                $bahan->harga_beli = $pengajuan->harga_diajukan;
                $bahan->status = 'aktif';
                $bahan->save();
                $bahan->touch();
            } else {
                // Pengajuan bahan baru: masukkan ke tabel bahan_baku utama
                $sku = $pengajuan->kode_sku ?: BahanBaku::generateSku($pengajuan->kategori?->nama_kategori);
                while (BahanBaku::where('kode_sku', $sku)->exists()) {
                    $sku = BahanBaku::generateSku($pengajuan->kategori?->nama_kategori, rand(100, 999));
                }

                $newBahan = BahanBaku::create([
                    'user_id' => $pengajuan->user_id,
                    'kategori_bahan_id' => $pengajuan->kategori_bahan_id,
                    'satuan_id' => $pengajuan->satuan_id,
                    'nama_bahan' => $pengajuan->nama_bahan,
                    'kode_sku' => $sku,
                    'harga_beli' => $pengajuan->harga_diajukan,
                    'kuantitas_beli' => $pengajuan->kuantitas ?: 1,
                    'status' => 'aktif',
                ]);

                RiwayatHarga::create([
                    'bahan_id' => $newBahan->id,
                    'harga_lama' => $newBahan->harga_beli,
                    'harga_baru' => $newBahan->harga_beli,
                ]);

                $pengajuan->bahan_baku_id = $newBahan->id;
            }

            $pengajuan->status = 'disetujui';
            $pengajuan->guru_id = auth()->id();
            $pengajuan->diproses_pada = now();
            $pengajuan->catatan_guru = $request->catatan_guru ?? 'Disetujui. Telah diverifikasi oleh Guru.';
            $pengajuan->save();
        });

        return back()->with('success', 'Pengajuan bahan "' . $pengajuan->nama_bahan . '" berhasil disetujui.');
    }

    /**
     * Tolak satu pengajuan bahan
     */
    public function reject(Request $request, PengajuanBahan $pengajuan)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ], [
            'alasan_penolakan.required' => 'Wajib mengisi alasan penolakan agar siswa memahami alasannya.',
        ]);

        if (in_array($pengajuan->status, ['disetujui', 'ditolak'])) {
            return back()->withInput()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $pengajuan->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
            'catatan_guru' => $request->catatan_guru ?? $request->alasan_penolakan,
            'guru_id' => auth()->id(),
            'diproses_pada' => now(),
        ]);

        return back()->with('success', 'Pengajuan bahan "' . $pengajuan->nama_bahan . '" telah ditolak.');
    }

    /**
     * Minta klarifikasi ke siswa
     */
    public function clarify(Request $request, PengajuanBahan $pengajuan)
    {
        $request->validate([
            'catatan_guru' => 'required|string|max:500',
        ], [
            'catatan_guru.required' => 'Catatan klarifikasi wajib diisi untuk siswa.',
        ]);

        $pengajuan->update([
            'status' => 'perlu_klarifikasi',
            'catatan_guru' => $request->catatan_guru,
            'guru_id' => auth()->id(),
        ]);

        return back()->with('success', 'Permintaan klarifikasi telah dikirimkan ke siswa.');
    }

    /**
     * Setujui beberapa pengajuan terpilih (Bulk Approve)
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:pengajuan_bahan,id',
        ], [
            'ids.required' => 'Pilih minimal satu pengajuan untuk disetujui.',
        ]);

        $approvedCount = 0;

        DB::transaction(function () use ($request, &$approvedCount) {
            $pengajuans = PengajuanBahan::whereIn('id', $request->ids)
                ->whereIn('status', ['menunggu', 'perlu_klarifikasi'])
                ->get();

            foreach ($pengajuans as $pengajuan) {
                if ($pengajuan->jenis_pengajuan === 'perubahan_harga') {
                    $bahan = BahanBaku::find($pengajuan->bahan_baku_id);
                    if ($bahan) {
                        RiwayatHarga::create([
                            'bahan_id' => $bahan->id,
                            'harga_lama' => $bahan->harga_beli,
                            'harga_baru' => $pengajuan->harga_diajukan,
                        ]);
                        $bahan->harga_beli = $pengajuan->harga_diajukan;
                        $bahan->status = 'aktif';
                        $bahan->save();
                    }
                } else {
                    $sku = $pengajuan->kode_sku ?: BahanBaku::generateSku($pengajuan->kategori?->nama_kategori);
                    while (BahanBaku::where('kode_sku', $sku)->exists()) {
                        $sku = BahanBaku::generateSku($pengajuan->kategori?->nama_kategori, rand(100, 999));
                    }
                    $newBahan = BahanBaku::create([
                        'user_id' => $pengajuan->user_id,
                        'kategori_bahan_id' => $pengajuan->kategori_bahan_id,
                        'satuan_id' => $pengajuan->satuan_id,
                        'nama_bahan' => $pengajuan->nama_bahan,
                        'kode_sku' => $sku,
                        'harga_beli' => $pengajuan->harga_diajukan,
                        'kuantitas_beli' => $pengajuan->kuantitas ?: 1,
                        'status' => 'aktif',
                    ]);

                    RiwayatHarga::create([
                        'bahan_id' => $newBahan->id,
                        'harga_lama' => $newBahan->harga_beli,
                        'harga_baru' => $newBahan->harga_beli,
                    ]);

                    $pengajuan->bahan_baku_id = $newBahan->id;
                }

                $pengajuan->status = 'disetujui';
                $pengajuan->guru_id = auth()->id();
                $pengajuan->diproses_pada = now();
                $pengajuan->catatan_guru = 'Disetujui melalui aksi persetujuan massal.';
                $pengajuan->save();
                $approvedCount++;
            }
        });

        return back()->with('success', "{$approvedCount} pengajuan bahan berhasil disetujui sekaligus.");
    }
}
