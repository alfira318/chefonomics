<?php

namespace App\Http\Controllers;

use App\Models\StandarBiaya;
use Illuminate\Http\Request;

class PanduanHargaController extends Controller
{
    /**
     * Tampilkan halaman Panduan Standar Biaya
     */
    public function index(Request $request)
    {
        // Ambil data langsung dari tabel database standar_biaya (hanya kategori Bahan Baku & Overhead)
        $standarBiayaList = StandarBiaya::where('status', 'aktif')
            ->whereIn('kategori', ['Bahan Baku', 'Overhead'])
            ->orderBy('id', 'asc')
            ->get();

        $totalAktif = $standarBiayaList->count();
        $totalBahanBaku = $standarBiayaList->where('kategori', 'Bahan Baku')->count();
        $totalOverhead = $standarBiayaList->where('kategori', 'Overhead')->count();

        return view('panduan-harga', [
            'standarBiayaList' => $standarBiayaList,
            'totalAktif' => $totalAktif,
            'totalBahanBaku' => $totalBahanBaku,
            'totalOverhead' => $totalOverhead,
        ]);
    }
}
