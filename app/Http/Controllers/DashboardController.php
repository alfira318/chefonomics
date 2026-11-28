<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\KategoriResep;
use App\Models\PengajuanBahan;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $userId = $user?->id;
        $role = strtolower($user?->role ?? 'siswa');

        // Jika mengakses route umum '/dashboard', arahkan ke dashboard spesifik perannya
        if ($request->routeIs('dashboard')) {
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'guru') {
                return redirect()->route('guru.dashboard');
            }
        }

        // Query Resep
        $query = Resep::with(['kategori', 'detailResep.bahan', 'user', 'penilaians']);

        // Jika siswa dan memilih filter milik saya, tampilkan resep milik siswa tersebut
        if ($request->filled('filter_mine') && $userId) {
            $query->where('user_id', $userId);
        }

        // Filter Kategori
        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori_resep_id', $request->kategori);
        }

        // Pencarian judul & deskripsi resep
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_resep', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $reseps = $query->latest()->paginate(6)->withQueryString();

        // Statistik Resep
        $totalResep = Resep::count();
        $avgBiaya   = Resep::avg('total_biaya') ?: 0;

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

        // Statistik khusus peran Admin & Guru
        $totalUsers      = User::count();
        $totalAdmin      = User::where('role', 'admin')->count();
        $totalGuru       = User::where('role', 'guru')->count();
        $totalSiswa      = User::where('role', 'siswa')->count();
        $pendingModerasi = PengajuanBahan::where('status', 'menunggu')->count();
        $totalBahan      = BahanBaku::count();

        return view('dashboard', compact(
            'reseps',
            'totalResep',
            'avgBiaya',
            'bahanPopuler',
            'kategoriList',
            'totalUsers',
            'totalAdmin',
            'totalGuru',
            'totalSiswa',
            'pendingModerasi',
            'totalBahan'
        ));
    }
}
