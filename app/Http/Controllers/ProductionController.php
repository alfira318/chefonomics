<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductionController extends Controller
{
    /**
     * Tampilkan riwayat kegiatan produksi khusus siswa yang sedang login.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Query HANYA milik siswa yang terautentikasi
        $query = Production::where('user_id', $userId)->with(['resep.kategori']);

        // Filter pencarian berdasarkan nama resep atau catatan
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereHas('resep', function ($rq) use ($search) {
                    $rq->where('judul_resep', 'like', "%{$search}%");
                })->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Filter tanggal produksi
        if ($request->filled('date')) {
            $query->whereDate('production_date', $request->date);
        }

        // Statistik riil dari database milik siswa ini
        $totalActivities     = Production::where('user_id', $userId)->count();
        $totalQuantity       = (int) Production::where('user_id', $userId)->sum('quantity');
        $distinctRecipesCount = Production::where('user_id', $userId)->distinct('resep_id')->count('resep_id');

        // Resep milik siswa ini untuk opsi pilihan form tambah/edit produksi
        $myRecipes = Resep::where('user_id', $userId)
            ->with('kategori')
            ->orderBy('judul_resep')
            ->get();

        // Data produksi dengan pagination
        $productions = $query->latest('production_date')->latest('id')->paginate(10)->withQueryString();

        return view('produksi.index', compact(
            'productions',
            'totalActivities',
            'totalQuantity',
            'distinctRecipesCount',
            'myRecipes'
        ));
    }

    /**
     * Simpan catatan produksi baru.
     */
    public function store(Request $request)
    {
        $userId = Auth::id();

        $request->validate([
            'resep_id'        => 'required|integer|exists:resep,id',
            'production_date' => 'required|date',
            'quantity'        => 'required|integer|min:1',
            'notes'           => 'nullable|string|max:1000',
        ], [
            'resep_id.required'        => 'Pilih resep masakan yang diproduksi!',
            'resep_id.exists'          => 'Resep tidak ditemukan di sistem!',
            'production_date.required' => 'Tanggal produksi wajib diisi!',
            'production_date.date'     => 'Format tanggal produksi tidak valid!',
            'quantity.required'        => 'Jumlah kuantitas produksi wajib diisi!',
            'quantity.integer'         => 'Jumlah kuantitas harus berupa angka bulat!',
            'quantity.min'             => 'Jumlah kuantitas minimal 1 porsi/unit!',
        ]);

        // Verifikasi kepemilikan resep: Siswa dilarang keras mencatat produksi dari resep siswa lain
        $resep = Resep::where('id', $request->resep_id)
            ->where('user_id', $userId)
            ->first();

        if (!$resep) {
            return back()->withInput()->withErrors([
                'resep_id' => 'Resep masakan tidak valid atau bukan milik Anda!',
            ])->with('error', 'Gagal mencatat produksi! Anda hanya dapat menggunakan resep buatan Anda sendiri.');
        }

        // Simpan catatan produksi baru
        $production = Production::create([
            'user_id'         => $userId,
            'resep_id'        => $resep->id,
            'production_date' => $request->production_date,
            'quantity'        => $request->quantity,
            'notes'           => $request->notes,
        ]);

        return redirect()->route('produksi.index')->with('success', "Kegiatan produksi untuk resep '{$resep->judul_resep}' sebanyak {$production->quantity} porsi berhasil dicatat!");
    }

    /**
     * Tampilkan detail catatan produksi (jika diakses langsung atau via JSON).
     */
    public function show(Production $production)
    {
        // Proteksi kepemilikan data
        if ($production->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak! Anda tidak memiliki izin untuk melihat catatan produksi ini.');
        }

        if (request()->wantsJson()) {
            return response()->json($production->load(['resep.kategori', 'resep.detailResep.bahan.satuan']));
        }

        return redirect()->route('produksi.index');
    }

    /**
     * Perbarui data catatan produksi yang sudah ada.
     */
    public function update(Request $request, Production $production)
    {
        $userId = Auth::id();

        // Proteksi kepemilikan: Hanya siswa pembuat yang bisa mengedit
        if ($production->user_id !== $userId) {
            abort(403, 'Akses ditolak! Anda tidak memiliki izin untuk memperbarui catatan produksi ini.');
        }

        $request->validate([
            'resep_id'        => 'required|integer|exists:resep,id',
            'production_date' => 'required|date',
            'quantity'        => 'required|integer|min:1',
            'notes'           => 'nullable|string|max:1000',
        ], [
            'resep_id.required'        => 'Pilih resep masakan yang diproduksi!',
            'resep_id.exists'          => 'Resep tidak ditemukan di sistem!',
            'production_date.required' => 'Tanggal produksi wajib diisi!',
            'production_date.date'     => 'Format tanggal produksi tidak valid!',
            'quantity.required'        => 'Jumlah kuantitas produksi wajib diisi!',
            'quantity.integer'         => 'Jumlah kuantitas harus berupa angka bulat!',
            'quantity.min'             => 'Jumlah kuantitas minimal 1 porsi/unit!',
        ]);

        // Verifikasi kepemilikan resep
        $resep = Resep::where('id', $request->resep_id)
            ->where('user_id', $userId)
            ->first();

        if (!$resep) {
            return back()->withInput()->withErrors([
                'resep_id' => 'Resep masakan tidak valid atau bukan milik Anda!',
            ])->with('error', 'Gagal memperbarui! Anda hanya dapat memilih resep buatan Anda sendiri.');
        }

        $production->update([
            'resep_id'        => $resep->id,
            'production_date' => $request->production_date,
            'quantity'        => $request->quantity,
            'notes'           => $request->notes,
        ]);

        return redirect()->route('produksi.index')->with('success', "Catatan kegiatan produksi berhasil diperbarui.");
    }

    /**
     * Hapus catatan kegiatan produksi.
     */
    public function destroy(Production $production)
    {
        // Proteksi kepemilikan
        if ($production->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak! Anda tidak memiliki izin untuk menghapus catatan produksi ini.');
        }

        $recipeTitle = $production->resep?->judul_resep ?? 'Resep';
        $production->delete();

        return redirect()->route('produksi.index')->with('success', "Catatan produksi untuk '{$recipeTitle}' berhasil dihapus.");
    }

    // ====================================================================
    // RIWAYAT PRODUKSI SISWA — KHUSUS GURU & ADMIN
    // ====================================================================

    /**
     * Tampilkan seluruh data produksi dari semua siswa (untuk Guru/Admin).
     */
    public function guruIndex(Request $request)
    {
        $query = Production::with(['user', 'resep.kategori'])
            ->withSum('distributions', 'quantity');

        // Pencarian berdasarkan nama siswa atau nama resep
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                })->orWhereHas('resep', function ($rq) use ($search) {
                    $rq->where('judul_resep', 'like', "%{$search}%");
                });
            });
        }

        // Filter berdasarkan tanggal produksi
        if ($request->filled('date')) {
            $query->whereDate('production_date', $request->date);
        }

        // Statistik ringkasan dari seluruh database
        $totalActivities   = Production::count();
        $totalQuantity     = (int) Production::sum('quantity');
        $distinctStudents  = Production::distinct('user_id')->count('user_id');

        // Data produksi dengan pagination
        $productions = $query->latest('production_date')->latest('id')->paginate(10)->withQueryString();

        return view('produksi.guru-index', compact(
            'productions',
            'totalActivities',
            'totalQuantity',
            'distinctStudents'
        ));
    }

    /**
     * Tampilkan detail produksi untuk Guru/Admin (via JSON untuk modal).
     */
    public function guruShow(Production $production)
    {
        $production->load(['user', 'resep.kategori', 'resep.detailResep.bahan.satuan']);

        if (request()->wantsJson()) {
            return response()->json($production);
        }

        return redirect()->route('guru.produksi.index');
    }
}
