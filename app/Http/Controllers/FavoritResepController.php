<?php

namespace App\Http\Controllers;

use App\Models\FavoritResep;
use App\Models\KategoriResep;
use App\Models\Resep;
use Illuminate\Http\Request;

class FavoritResepController extends Controller
{
    /**
     * Tampilkan halaman daftar resep favorit milik user yang sedang login
     */
    public function index(Request $request)
    {
        $userId = auth()->id();

        // Query resep yang difavoritkan oleh user saat ini
        $query = Resep::whereHas('favorits', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['kategori', 'detailResep.bahan', 'user', 'penilaians']);

        // Filter Kategori
        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori_resep_id', $request->kategori);
        }

        // Filter Pencarian
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('judul_resep', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $reseps = $query->latest()->paginate(6)->withQueryString();

        $totalFavorit = Resep::whereHas('favorits', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();

        // Daftar kategori dari resep-resep yang difavoritkan user
        $kategoriList = KategoriResep::whereHas('reseps.favorits', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->withCount(['reseps' => function ($q) use ($userId) {
            $q->whereHas('favorits', fn($fq) => $fq->where('user_id', $userId));
        }])->get();

        return view('resep.favorit', compact('reseps', 'totalFavorit', 'kategoriList'));
    }

    /**
     * Toggle status favorit untuk suatu resep
     */
    public function toggle($resepId)
    {
        $userId = auth()->id();
        $favorit = FavoritResep::where('user_id', $userId)
                    ->where('resep_id', $resepId)
                    ->first();

        if ($favorit) {
            $favorit->delete();
            return redirect()->back()->with('success', 'Resep berhasil dihapus dari daftar favorit.');
        }

        FavoritResep::create([
            'user_id' => $userId,
            'resep_id' => $resepId,
        ]);

        return redirect()->back()->with('success', 'Resep berhasil ditambahkan ke daftar favorit!');
    }
}
