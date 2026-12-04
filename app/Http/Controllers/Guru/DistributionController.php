<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\DistributionDestination;
use App\Models\DistributionSale;
use App\Models\Production;
use App\Models\ProductionDistribution;
use App\Models\ProductionIncome;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DistributionController extends Controller
{
    /**
     * Halaman utama Distribusi & Pencatatan Penjualan Produk (Khusus Guru & Admin).
     */
    public function index(Request $request)
    {
        $this->authorizeTeacher();

        $query = ProductionDistribution::with([
            'production.user',
            'production.resep.kategori',
            'teacher',
            'destinationMaster',
            'sales.teacher',
        ]);

        // Filter pencarian (nama siswa, nama resep, tujuan, nama tempat/pelanggan, catatan)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('destination', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('production.user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('production.resep', function ($rq) use ($search) {
                        $rq->where('judul_resep', 'like', "%{$search}%");
                    });
            });
        }

        // Filter tujuan
        if ($request->filled('destination')) {
            $query->where('destination', $request->destination);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal distribusi
        if ($request->filled('date')) {
            $query->whereDate('distributed_at', $request->date);
        }

        $distributions = $query->latest('distributed_at')->latest('id')->paginate(10)->withQueryString();

        // Daftar produksi siswa beserta sisa stok yang tersedia untuk form distribusi
        $allProductions = Production::with(['user', 'resep.kategori'])
            ->withSum('distributions', 'quantity')
            ->latest('production_date')
            ->latest('id')
            ->get();

        $availableProductions = $allProductions->filter(function ($prod) {
            return $prod->remaining_quantity > 0;
        })->values();

        // Pagination khusus daftar kartu "Stok Produksi Siswa Siap Disalurkan" (maksimal 4 produk/halaman)
        $availableStockQuery = Production::with(['user', 'resep.kategori'])
            ->withSum('distributions', 'quantity')
            ->whereRaw('quantity > COALESCE((SELECT SUM(pd.quantity) FROM production_distributions pd WHERE pd.production_id = productions.id), 0)')
            ->latest('production_date')
            ->latest('id');

        $availableProductionsPaginated = (clone $availableStockQuery)
            ->paginate(4, ['*'], 'stok_page')
            ->withQueryString();

        if ($availableProductionsPaginated->isEmpty() && $availableProductionsPaginated->total() > 0 && $availableProductionsPaginated->currentPage() > 1) {
            $availableProductionsPaginated = $availableStockQuery
                ->paginate(4, ['*'], 'stok_page', 1)
                ->withQueryString();
        }

        // Daftar tujuan distribusi aktif & seluruh daftar tujuan untuk manajemen opsi
        $activeDestinations = DistributionDestination::where('is_active', true)->orderBy('id')->get();
        $allDestinations    = DistributionDestination::withCount('distributions')->orderBy('id')->get();

        // Ringkasan statistik real-time dari database
        $totalDistributions  = ProductionDistribution::count();
        $totalDistributedQty = (int) ProductionDistribution::sum('quantity');
        $totalSoldQty        = (int) ProductionDistribution::sum('quantity_sold');
        $totalReturnedQty    = (int) ProductionDistribution::sum('quantity_returned');
        $totalSalesReceived  = (float) ProductionDistribution::sum('total_received');

        return view('guru.distribusi.index', compact(
            'distributions',
            'availableProductions',
            'availableProductionsPaginated',
            'allProductions',
            'activeDestinations',
            'allDestinations',
            'totalDistributions',
            'totalDistributedQty',
            'totalSoldQty',
            'totalReturnedQty',
            'totalSalesReceived'
        ));
    }

    /**
     * Simpan data distribusi produk baru dari produksi siswa.
     */
    public function store(Request $request)
    {
        $this->authorizeTeacher();

        $validated = $request->validate([
            'production_id'    => 'required|integer|exists:productions,id',
            'distributed_at'   => 'required|date',
            'destination_id'   => 'nullable|integer|exists:distribution_destinations,id',
            'custom_destination' => 'nullable|string|max:100',
            'customer_name'    => 'nullable|string|max:150',
            'quantity'         => 'required|integer|min:1',
            'unit_price'       => 'required|numeric|min:0',
            'notes'            => 'nullable|string|max:1000',
        ], [
            'production_id.required'  => 'Pilih data produksi siswa terlebih dahulu!',
            'distributed_at.required' => 'Tanggal distribusi wajib diisi!',
            'quantity.required'       => 'Jumlah produk yang didistribusikan wajib diisi!',
            'quantity.integer'        => 'Jumlah produk harus berupa angka bulat!',
            'quantity.min'            => 'Jumlah distribusi minimal 1 unit/porsi!',
            'unit_price.required'     => 'Harga jual per unit wajib diisi!',
            'unit_price.min'          => 'Harga jual tidak boleh bernilai negatif!',
        ]);

        // Tentukan label tujuan distribusi
        $destinationMaster = null;
        $destinationLabel  = trim((string) ($validated['custom_destination'] ?? ''));

        if (!empty($validated['destination_id'])) {
            $destinationMaster = DistributionDestination::find($validated['destination_id']);
            if ($destinationMaster) {
                $destinationLabel = $destinationMaster->name;
            }
        }

        if ($destinationLabel === '') {
            return back()->withInput()->withErrors([
                'destination_id' => 'Pilih tujuan distribusi dari daftar atau ketik tujuan secara manual!',
            ])->with('error', 'Tujuan distribusi wajib dipilih atau diisi.');
        }

        try {
            $distribution = DB::transaction(function () use ($validated, $destinationMaster, $destinationLabel) {
                // Lock record produksi untuk mencegah race-condition kelebihan distribusi stok
                $production = Production::where('id', $validated['production_id'])
                    ->lockForUpdate()
                    ->with(['resep', 'user'])
                    ->firstOrFail();

                $alreadyDistributed = (int) ProductionDistribution::where('production_id', $production->id)->sum('quantity');
                $remainingStock     = (int) $production->quantity - $alreadyDistributed;

                if ((int) $validated['quantity'] > $remainingStock) {
                    throw new \RuntimeException(
                        "Jumlah distribusi ({$validated['quantity']} unit) melebihi sisa stok produksi yang tersedia ({$remainingStock} unit dari total {$production->quantity} unit)."
                    );
                }

                return ProductionDistribution::create([
                    'production_id'     => $production->id,
                    'teacher_id'        => Auth::id(),
                    'destination_id'    => $destinationMaster?->id,
                    'destination'       => $destinationLabel,
                    'customer_name'     => !empty($validated['customer_name']) ? trim($validated['customer_name']) : null,
                    'quantity'          => (int) $validated['quantity'],
                    'quantity_sold'     => 0,
                    'quantity_returned' => 0,
                    'unit_price'        => (float) $validated['unit_price'],
                    'actual_unit_price' => null,
                    'total_received'    => 0,
                    'distributed_at'    => $validated['distributed_at'] . ' ' . now()->format('H:i:s'),
                    'notes'             => $validated['notes'] ?? null,
                    'status'            => 'distributed',
                ]);
            });

            $recipeName = $distribution->production?->resep?->judul_resep ?? 'Produk';
            return redirect()->route('guru.distribusi.index')
                ->with('success', "Berhasil mendistribusikan {$distribution->quantity} unit '{$recipeName}' ke {$distribution->destination}.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()])->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan distribusi: ' . $e->getMessage());
        }
    }

    /**
     * Hapus distribusi (hanya diizinkan jika belum ada catatan penjualan).
     */
    public function destroy(ProductionDistribution $distribution)
    {
        $this->authorizeTeacher();

        if ($distribution->sales()->exists() || $distribution->incomes()->exists()) {
            return back()->with('error', 'Distribusi yang sudah memiliki catatan penjualan atau pemasukan tidak dapat dihapus. Hapus catatan penjualannya terlebih dahulu jika ingin membatalkan.');
        }

        $dest = $distribution->destination;
        $distribution->delete();

        return redirect()->route('guru.distribusi.index')
            ->with('success', "Data distribusi ke '{$dest}' berhasil dihapus dan stok dikembalikan ke produksi.");
    }

    /**
     * Catat hasil penjualan & retur untuk satu distribusi produk.
     */
    public function storeSale(Request $request, ProductionDistribution $distribution)
    {
        $this->authorizeTeacher();

        $validated = $request->validate([
            'sale_date'         => 'required|date',
            'quantity_sold'     => 'required|integer|min:0',
            'quantity_unsold'   => 'required|integer|min:0',
            'actual_unit_price' => 'required|numeric|min:0',
            'total_received'    => 'required|numeric|min:0',
            'notes'             => 'nullable|string|max:1000',
        ], [
            'sale_date.required'         => 'Tanggal penjualan wajib diisi!',
            'quantity_sold.required'     => 'Jumlah terjual wajib diisi (isi 0 jika tidak ada yang terjual)!',
            'quantity_unsold.required'   => 'Jumlah retur / tidak terjual wajib diisi (isi 0 jika terjual semua)!',
            'actual_unit_price.required' => 'Harga jual aktual wajib diisi!',
            'total_received.required'    => 'Total uang diterima wajib diisi!',
        ]);

        $qtySold   = (int) $validated['quantity_sold'];
        $qtyUnsold = (int) $validated['quantity_unsold'];

        if (($qtySold + $qtyUnsold) <= 0) {
            return back()->withInput()->with('error', 'Minimal harus ada 1 unit terjual atau tidak terjual/retur yang dicatat.');
        }

        $actualPrice   = (float) $validated['actual_unit_price'];
        $totalReceived = (float) $validated['total_received'];

        if ($qtySold === 0 && $totalReceived > 0) {
            return back()->withInput()->with('error', 'Produk tidak terjual / retur tidak boleh dicatat sebagai uang diterima penjualan!');
        }

        try {
            DB::transaction(function () use ($distribution, $validated, $qtySold, $qtyUnsold, $actualPrice, $totalReceived) {
                $lockedDist = ProductionDistribution::where('id', $distribution->id)
                    ->lockForUpdate()
                    ->with(['production.resep'])
                    ->firstOrFail();

                $alreadyAccounted  = (int) DistributionSale::where('distribution_id', $lockedDist->id)
                    ->sum(DB::raw('quantity_sold + quantity_unsold'));
                $remainingToSettle = max(0, (int) $lockedDist->quantity - $alreadyAccounted);

                if (($qtySold + $qtyUnsold) > $remainingToSettle) {
                    throw new \RuntimeException(
                        "Total terjual + tidak terjual (" . ($qtySold + $qtyUnsold) . " unit) melebihi sisa stok distribusi yang belum dilaporkan ({$remainingToSettle} unit). Produk yang sama tidak dapat dihitung lebih dari satu kali."
                    );
                }

                $expectedAmount = $qtySold * $actualPrice;

                $sale = DistributionSale::create([
                    'distribution_id'   => $lockedDist->id,
                    'teacher_id'        => Auth::id(),
                    'sale_date'         => $validated['sale_date'],
                    'quantity_sold'     => $qtySold,
                    'quantity_unsold'   => $qtyUnsold,
                    'actual_unit_price' => $actualPrice,
                    'expected_amount'   => $expectedAmount,
                    'total_received'    => $totalReceived,
                    'notes'             => $validated['notes'] ?? null,
                ]);

                // Perbarui ringkasan penjualan & status distribusi secara otomatis
                $lockedDist->refreshSaleAggregates();

                // Hubungkan langsung ke tabel Pemasukan hanya jika ada produk terjual dan uang diterima > 0
                if ($qtySold > 0 && $totalReceived > 0) {
                    $recipeTitle = $lockedDist->production?->resep?->judul_resep ?? 'Produk Kuliner';
                    $destDesc    = $lockedDist->customer_name
                        ? "{$lockedDist->destination} ({$lockedDist->customer_name})"
                        : $lockedDist->destination;

                    ProductionIncome::create([
                        'teacher_id'           => Auth::id(),
                        'production_id'        => $lockedDist->production_id,
                        'distribution_id'      => $lockedDist->id,
                        'distribution_sale_id' => $sale->id,
                        'transaction_date'     => $sale->sale_date,
                        'category'             => 'Penjualan Produk',
                        'description'          => "Penjualan {$qtySold} unit {$recipeTitle} - {$destDesc}",
                        'amount'               => $totalReceived,
                        'notes'                => $validated['notes'] ?? null,
                    ]);
                }
            });

            return redirect()->route('guru.distribusi.index')
                ->with('success', "Catatan penjualan berhasil disimpan ({$qtySold} terjual, {$qtyUnsold} tidak terjual/retur) dan pemasukan tersinkronisasi otomatis.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal mencatat penjualan: ' . $e->getMessage());
        }
    }

    /**
     * Batalkan / hapus catatan penjualan dan pemasukan yang terhubung secara atomik.
     */
    public function destroySale(DistributionSale $sale)
    {
        $this->authorizeTeacher();

        try {
            DB::transaction(function () use ($sale) {
                $lockedSale = DistributionSale::where('id', $sale->id)->lockForUpdate()->firstOrFail();
                $dist       = ProductionDistribution::where('id', $lockedSale->distribution_id)->lockForUpdate()->firstOrFail();

                // Hapus pemasukan terkait secara eksplisit
                ProductionIncome::where('distribution_sale_id', $lockedSale->id)->delete();
                $lockedSale->delete();

                // Hitung ulang agregat dan status distribusi
                $dist->refreshSaleAggregates();
            });

            return redirect()->route('guru.distribusi.index')
                ->with('success', 'Catatan penjualan dan pemasukan terkait berhasil dibatalkan.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membatalkan catatan penjualan: ' . $e->getMessage());
        }
    }

    /**
     * Tambah master tujuan distribusi baru (Guru / Admin).
     */
    public function storeDestination(Request $request)
    {
        $this->authorizeTeacher();

        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:distribution_destinations,name',
            'description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Nama tujuan distribusi wajib diisi!',
            'name.unique'   => 'Tujuan distribusi tersebut sudah terdaftar!',
        ]);

        DistributionDestination::create([
            'name'        => trim($validated['name']),
            'description' => !empty($validated['description']) ? trim($validated['description']) : null,
            'is_active'   => true,
        ]);

        return redirect()->route('guru.distribusi.index')
            ->with('success', "Tujuan distribusi '{$validated['name']}' berhasil ditambahkan.");
    }

    /**
     * Aktifkan / nonaktifkan master tujuan distribusi.
     */
    public function toggleDestination(DistributionDestination $destination)
    {
        $this->authorizeTeacher();

        $destination->update(['is_active' => !$destination->is_active]);
        $statusText = $destination->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('guru.distribusi.index')
            ->with('success', "Tujuan distribusi '{$destination->name}' berhasil {$statusText}.");
    }

    /**
     * Hapus master tujuan distribusi jika belum pernah digunakan.
     */
    public function destroyDestination(DistributionDestination $destination)
    {
        $this->authorizeTeacher();

        if ($destination->distributions()->exists()) {
            return back()->with('error', "Tujuan '{$destination->name}' sudah digunakan pada riwayat distribusi. Anda dapat menonaktifkannya saja.");
        }

        $name = $destination->name;
        $destination->delete();

        return redirect()->route('guru.distribusi.index')
            ->with('success', "Tujuan distribusi '{$name}' berhasil dihapus.");
    }

    private function authorizeTeacher(): void
    {
        $user = Auth::user();
        if (!$user || !$user->isGuruOrAdmin()) {
            abort(403, 'Akses ditolak! Halaman ini hanya dapat diakses oleh Guru atau Administrator.');
        }
    }
}
