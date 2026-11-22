<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\KategoriResep;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $isTeacherOrAdmin = auth()->check() && in_array(strtolower(auth()->user()->role ?? ''), ['admin', 'guru']);

        // Query Resep
        $query = Resep::with(['kategori', 'detailResep.bahan', 'user', 'penilaians']);

        // Jika siswa, prioritaskan resep miliknya atau tampilkan semua resep komunitas
        if ($request->filled('filter_mine') && $userId) {
            $query->where('user_id', $userId);
        }

        // Filter Kategori
        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori_resep_id', $request->kategori);
        }

        // Pencarian judul & deskripsi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_resep', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $reseps = $query->latest()->paginate(6)->withQueryString();

        // Statistik
        $totalResep = Resep::count();
        $avgBiaya = Resep::avg('total_biaya') ?: 0;

        // Cari bahan paling sering digunakan
        $mostUsedBahan = DetailResep::select('bahan_id', DB::raw('count(*) as total'))
            ->groupBy('bahan_id')
            ->orderByDesc('total')
            ->with('bahan')
            ->first();

        $bahanPopuler = $mostUsedBahan && $mostUsedBahan->bahan 
            ? $mostUsedBahan->bahan->nama_bahan 
            : 'Belum ada data';

        // Kategori beserta jumlah resep
        $kategoriList = KategoriResep::withCount('reseps')->get();

        return view('dashboard', compact(
            'reseps',
            'totalResep',
            'avgBiaya',
            'bahanPopuler',
            'kategoriList'
        ));
    }
}

