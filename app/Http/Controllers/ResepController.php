<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\InstruksiResep;
use App\Models\KategoriResep;
use App\Models\Resep;
use App\Models\Satuan;
use App\Services\ResepCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ResepController extends Controller
{
    /**
     * Tampilkan daftar resep (atau dialihkan dari menu).
     */
    public function index(Request $request)
    {
        $query = Resep::with(['kategori', 'detailResep.bahan', 'user']);

        // Filter berdasarkan kategori jika ada
        if ($request->filled('kategori')) {
            $query->where('kategori_resep_id', $request->kategori);
        }

        // Pencarian berdasarkan judul resep
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_resep', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $reseps = $query->latest()->paginate(8)->withQueryString();
        $kategoriList = KategoriResep::all();

        return view('resep.index', compact('reseps', 'kategoriList'));
    }

    /**
     * Halaman form untuk membuat resep baru.
     */
    public function create()
    {
        $kategoriResep = KategoriResep::all();
        $satuanList = Satuan::all();
        
        // Ambil semua bahan baku aktif yang berstatus approved / aktif
        $bahanBakuList = BahanBaku::with('satuan')
            ->whereIn('status', ['approved', 'aktif'])
            ->orderBy('nama_bahan', 'asc')
            ->get()
            ->map(function ($bahan) {
                return [
                    'id' => $bahan->id,
                    'nama_bahan' => $bahan->nama_bahan,
                    'harga_beli' => (float) $bahan->harga_beli,
                    'kuantitas_beli' => (float) $bahan->kuantitas_beli,
                    'satuan_id' => $bahan->satuan_id,
                    'satuan_simbol' => $bahan->satuan ? $bahan->satuan->simbol : '',
                    'satuan_nama' => $bahan->satuan ? $bahan->satuan->nama_satuan : '',
                    'harga_dasar' => $bahan->harga_satuan_dasar,
                ];
            });

        return view('resep', [
            'mode' => 'create',
            'resep' => new Resep(['porsi' => 6]),
            'kategoriResep' => $kategoriResep,
            'satuanList' => $satuanList,
            'bahanBakuList' => $bahanBakuList,
            'existingDetails' => [],
            'existingInstruksi' => [],
        ]);
    }

    /**
     * Simpan data resep baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $this->validateResep($request, false);

        DB::beginTransaction();
        try {
            // 1. Upload Foto jika ada
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $this->handleUploadFoto($request->file('foto'));
            }

            // 2. Hitung total biaya & biaya per porsi secara aman di Backend
            $porsi = (int) $validated['porsi'];
            $calculatedBahan = $this->calculateAndPrepareBahan($request);
            $totalBiaya = $calculatedBahan['total_biaya'];
            $biayaPerPorsi = $porsi > 0 ? round($totalBiaya / $porsi, 2) : 0;

            // 3. Simpan Profil Resep
            $resep = Resep::create([
                'user_id' => auth()->id() ?: 1,
                'kategori_resep_id' => $validated['kategori_resep_id'],
                'judul_resep' => $validated['judul_resep'],
                'porsi' => $porsi,
                'foto' => $fotoPath,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'total_biaya' => $totalBiaya,
                'biaya_per_porsi' => $biayaPerPorsi,
            ]);

            // 4. Simpan Bahan Baku (Detail Resep)
            foreach ($calculatedBahan['items'] as $item) {
                DetailResep::create([
                    'resep_id' => $resep->id,
                    'bahan_id' => $item['bahan_id'],
                    'satuan_id' => $item['satuan_id'],
                    'takaran' => $item['takaran'],
                    'subtotal_biaya' => $item['subtotal_biaya'],
                ]);
            }

            // 5. Simpan Langkah-Langkah Pembuatan (Instruksi Resep)
            $this->saveInstruksi($resep->id, $request->input('instruksi', []), $request->input('judul_langkah', []));

            DB::commit();

            return redirect()->route('dashboard')
                ->with('success', 'Resep "' . $resep->judul_resep . '" berhasil disimpan dan kini tampil di Dashboard!');
        } catch (\Throwable $e) {
            DB::rollBack();

            // Hapus file foto jika transaksi gagal
            if ($fotoPath && file_exists(public_path($fotoPath))) {
                @unlink(public_path($fotoPath));
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan resep: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail resep lengkap.
     */
    public function show(Resep $resep)
    {
        $resep->load([
            'kategori',
            'user',
            'detailResep.bahan.satuan',
            'detailResep.satuan',
            'instruksi',
            'favorits',
            'penilaians.guru',
        ]);

        return view('resep.show', compact('resep'));
    }

    /**
     * Halaman form edit resep.
     */
    public function edit(Resep $resep)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Keamanan: Siswa hanya dapat mengubah resep miliknya sendiri, Admin dapat mengelola semua resep
        if ($resep->user_id !== $user->id && !$user->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak! Anda hanya dapat mengubah resep masakan buatan Anda sendiri.');
        }

        $resep->load(['detailResep.bahan.satuan', 'detailResep.satuan', 'instruksi']);

        $kategoriResep = KategoriResep::all();
        $satuanList = Satuan::all();
        
        $bahanBakuList = BahanBaku::with('satuan')
            ->whereIn('status', ['approved', 'aktif'])
            ->orderBy('nama_bahan', 'asc')
            ->get()
            ->map(function ($bahan) {
                return [
                    'id' => $bahan->id,
                    'nama_bahan' => $bahan->nama_bahan,
                    'harga_beli' => (float) $bahan->harga_beli,
                    'kuantitas_beli' => (float) $bahan->kuantitas_beli,
                    'satuan_id' => $bahan->satuan_id,
                    'satuan_simbol' => $bahan->satuan ? $bahan->satuan->simbol : '',
                    'satuan_nama' => $bahan->satuan ? $bahan->satuan->nama_satuan : '',
                    'harga_dasar' => $bahan->harga_satuan_dasar,
                ];
            });

        // Format data detail yang sudah ada
        $existingDetails = $resep->detailResep->map(function ($d) {
            return [
                'bahan_id' => $d->bahan_id,
                'takaran' => (float) $d->takaran,
                'satuan_id' => $d->satuan_id ?: ($d->bahan ? $d->bahan->satuan_id : null),
                'subtotal_biaya' => (float) $d->subtotal_biaya,
            ];
        })->toArray();

        // Format instruksi yang sudah ada
        $existingInstruksi = $resep->instruksi->map(function ($i) {
            return [
                'nomor_langkah' => $i->nomor_langkah,
                'judul_langkah' => $i->judul_langkah,
                'deskripsi' => $i->deskripsi,
            ];
        })->toArray();

        return view('resep', [
            'mode' => 'edit',
            'resep' => $resep,
            'kategoriResep' => $kategoriResep,
            'satuanList' => $satuanList,
            'bahanBakuList' => $bahanBakuList,
            'existingDetails' => $existingDetails,
            'existingInstruksi' => $existingInstruksi,
        ]);
    }

    /**
     * Perbarui data resep.
     */
    public function update(Request $request, Resep $resep)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Keamanan: Siswa hanya dapat mengubah resep miliknya sendiri, Admin dapat mengelola semua resep
        if ($resep->user_id !== $user->id && !$user->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak! Anda hanya dapat mengubah resep masakan buatan Anda sendiri.');
        }

        $validated = $this->validateResep($request, true);

        DB::beginTransaction();
        try {
            $fotoPath = $resep->foto;

            // Jika ada foto baru yang diunggah
            if ($request->hasFile('foto')) {
                // Hapus foto lama jika tersimpan di disk lokal
                if ($resep->foto && file_exists(public_path($resep->foto))) {
                    @unlink(public_path($resep->foto));
                }
                $fotoPath = $this->handleUploadFoto($request->file('foto'));
            }

            // Hitung ulang total biaya dan biaya per porsi
            $porsi = (int) $validated['porsi'];
            $calculatedBahan = $this->calculateAndPrepareBahan($request);
            $totalBiaya = $calculatedBahan['total_biaya'];
            $biayaPerPorsi = $porsi > 0 ? round($totalBiaya / $porsi, 2) : 0;

            // Update profil resep
            $resep->update([
                'kategori_resep_id' => $validated['kategori_resep_id'],
                'judul_resep' => $validated['judul_resep'],
                'porsi' => $porsi,
                'foto' => $fotoPath,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'total_biaya' => $totalBiaya,
                'biaya_per_porsi' => $biayaPerPorsi,
            ]);

            // Sinkronisasi Detail Resep (Hapus lama, buat baru)
            $resep->detailResep()->delete();
            foreach ($calculatedBahan['items'] as $item) {
                DetailResep::create([
                    'resep_id' => $resep->id,
                    'bahan_id' => $item['bahan_id'],
                    'satuan_id' => $item['satuan_id'],
                    'takaran' => $item['takaran'],
                    'subtotal_biaya' => $item['subtotal_biaya'],
                ]);
            }

            // Sinkronisasi Instruksi
            $resep->instruksi()->delete();
            $this->saveInstruksi($resep->id, $request->input('instruksi', []), $request->input('judul_langkah', []));

            DB::commit();

            return redirect()->route('dashboard')
                ->with('success', 'Resep "' . $resep->judul_resep . '" berhasil diperbarui!');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui resep: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data resep beserta seluruh relasi dan file fotonya.
     */
    public function destroy(Resep $resep)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Keamanan: Siswa hanya dapat menghapus resep miliknya sendiri, Admin dapat mengelola semua resep
        if ($resep->user_id !== $user->id && !$user->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak! Anda hanya dapat menghapus resep masakan buatan Anda sendiri.');
        }

        try {
            DB::beginTransaction();

            $judul = $resep->judul_resep;
            $foto = $resep->foto;

            // Hapus file gambar jika ada
            if ($foto && file_exists(public_path($foto))) {
                @unlink(public_path($foto));
            }

            // Bersihkan data produksi dan relasi turunannya jika ada
            $productionIds = $resep->productions()->pluck('id');
            if ($productionIds->isNotEmpty()) {
                DB::table('production_distributions')->whereIn('production_id', $productionIds)->delete();
                DB::table('production_expenses')->whereIn('production_id', $productionIds)->delete();
                DB::table('productions')->whereIn('id', $productionIds)->delete();
            }

            // Bersihkan relasi resep lainnya secara eksplisit untuk menjaga integritas database
            $resep->detailResep()->delete();
            $resep->instruksi()->delete();
            $resep->favorits()->delete();
            $resep->penilaians()->delete();

            // Hapus resep (cascade onDelete juga menjamin tidak ada data tertinggal)
            $resep->delete();

            DB::commit();

            return redirect()->route('dashboard')
                ->with('success', 'Resep "' . $judul . '" berhasil dihapus!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus resep: ' . $e->getMessage());
        }
    }

    /**
     * Validasi data form resep
     */
    protected function validateResep(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'judul_resep' => 'required|string|min:3|max:255',
            'kategori_resep_id' => 'required|exists:kategori_resep,id',
            'porsi' => 'required|integer|min:1|max:1000',
            'deskripsi' => 'nullable|string|max:1500',
            'foto' => ($isUpdate ? 'nullable' : 'nullable') . '|image|mimes:jpeg,png,jpg,webp|max:2048',
            'bahan_id' => 'required|array|min:1',
            'bahan_id.*' => 'required|exists:bahan_baku,id',
            'takaran' => 'required|array|min:1',
            'takaran.*' => 'required|numeric|gt:0',
            'satuan_id' => 'required|array|min:1',
            'satuan_id.*' => 'required|exists:satuan,id',
            'instruksi' => 'required|array|min:1',
            'instruksi.*' => 'required|string|min:3',
        ];

        $messages = [
            'judul_resep.required' => 'Nama masakan wajib diisi.',
            'judul_resep.min' => 'Nama masakan minimal 3 karakter.',
            'kategori_resep_id.required' => 'Kategori menu wajib dipilih.',
            'kategori_resep_id.exists' => 'Kategori menu yang dipilih tidak valid.',
            'porsi.required' => 'Jumlah porsi wajib diisi.',
            'porsi.integer' => 'Jumlah porsi harus berupa bilangan bulat positif.',
            'porsi.min' => 'Jumlah porsi minimal 1 porsi.',
            'foto.image' => 'File foto harus berupa gambar valid.',
            'foto.mimes' => 'Format foto harus berupa JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal adalah 2MB.',
            'bahan_id.required' => 'Resep wajib memiliki minimal 1 bahan baku.',
            'bahan_id.min' => 'Resep wajib memiliki minimal 1 bahan baku.',
            'bahan_id.*.exists' => 'Bahan baku yang dipilih tidak terdaftar di database.',
            'takaran.*.required' => 'Jumlah takaran bahan wajib diisi.',
            'takaran.*.numeric' => 'Takaran bahan harus berupa angka.',
            'takaran.*.gt' => 'Takaran bahan harus lebih besar dari 0.',
            'satuan_id.*.required' => 'Satuan bahan wajib dipilih.',
            'satuan_id.*.exists' => 'Satuan bahan tidak valid.',
            'instruksi.required' => 'Resep wajib memiliki minimal 1 langkah pembuatan.',
            'instruksi.min' => 'Resep wajib memiliki minimal 1 langkah pembuatan.',
            'instruksi.*.required' => 'Instruksi langkah pembuatan tidak boleh kosong.',
            'instruksi.*.min' => 'Instruksi langkah pembuatan terlalu pendek.',
        ];

        return $request->validate($rules, $messages);
    }

    /**
     * Upload dan simpan file gambar masakan
     */
    protected function handleUploadFoto($file): string
    {
        $folder = public_path('uploads/resep');
        if (!File::isDirectory($folder)) {
            File::makeDirectory($folder, 0755, true, true);
        }

        $filename = 'resep_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($folder, $filename);

        return 'uploads/resep/' . $filename;
    }

    /**
     * Hitung ulang seluruh subtotal bahan dari backend
     */
    protected function calculateAndPrepareBahan(Request $request): array
    {
        $bahanIds = $request->input('bahan_id', []);
        $takarans = $request->input('takaran', []);
        $satuanIds = $request->input('satuan_id', []);

        $items = [];
        $totalBiaya = 0.0;

        // Preload bahan & satuan untuk efisiensi
        $bahanModels = BahanBaku::with('satuan')->whereIn('id', $bahanIds)->get()->keyBy('id');
        $satuanModels = Satuan::whereIn('id', $satuanIds)->get()->keyBy('id');

        foreach ($bahanIds as $index => $bahanId) {
            $bahan = $bahanModels->get($bahanId);
            if (!$bahan) {
                continue;
            }

            $takaran = isset($takarans[$index]) ? (float) $takarans[$index] : 0.0;
            $satuanId = $satuanIds[$index] ?? $bahan->satuan_id;
            $satuan = $satuanModels->get($satuanId);

            $subtotal = ResepCalculator::calculateSubtotal($bahan, $takaran, $satuan);
            $totalBiaya += $subtotal;

            $items[] = [
                'bahan_id' => $bahan->id,
                'satuan_id' => $satuanId,
                'takaran' => $takaran,
                'subtotal_biaya' => $subtotal,
            ];
        }

        return [
            'total_biaya' => round($totalBiaya, 2),
            'items' => $items,
        ];
    }

    /**
     * Simpan langkah-langkah pembuatan resep dengan nomor langkah berurutan
     */
    protected function saveInstruksi(int $resepId, array $instruksiList, array $judulList = []): void
    {
        $stepNumber = 1;
        foreach ($instruksiList as $index => $deskripsi) {
            $deskripsiClean = trim($deskripsi);
            $judulClean = isset($judulList[$index]) ? trim($judulList[$index]) : null;

            if (empty($deskripsiClean) && empty($judulClean)) {
                continue;
            }

            InstruksiResep::create([
                'resep_id' => $resepId,
                'nomor_langkah' => $stepNumber,
                'judul_langkah' => $judulClean,
                'deskripsi' => $deskripsiClean ?: ($judulClean ?? ''),
            ]);

            $stepNumber++;
        }
    }
}

