<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Production;
use App\Models\ProductionDistribution;
use App\Models\ProductionExpense;
use App\Models\ProductionIncome;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public const INCOME_CATEGORIES = [
        'Penjualan Produk',
        'Pemasukan Bazar / Event',
        'Subsidi / Dana Praktikum',
        'Pemasukan Lainnya',
    ];

    public const EXPENSE_CATEGORIES = [
        'Pembelian Bahan Baku',
        'Biaya Kemasan',
        'Biaya Produksi',
        'Biaya Transportasi',
        'Biaya Operasional',
        'Pengeluaran Lainnya',
    ];

    /**
     * Halaman Manajemen Pemasukan & Pengeluaran (Khusus Guru & Admin).
     */
    public function index(Request $request)
    {
        $this->authorizeTeacher();

        $tab       = $request->get('tab', 'all'); // all | income | expense
        $search    = trim((string) $request->get('search', ''));
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');

        // Query Pemasukan
        $incomeQuery = ProductionIncome::with([
            'teacher',
            'production.resep',
            'production.user',
            'distribution',
            'sale',
        ]);

        if ($search !== '') {
            $incomeQuery->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('production.resep', function ($rq) use ($search) {
                        $rq->where('judul_resep', 'like', "%{$search}%");
                    });
            });
        }
        if ($startDate) {
            $incomeQuery->whereDate('transaction_date', '>=', $startDate);
        }
        if ($endDate) {
            $incomeQuery->whereDate('transaction_date', '<=', $endDate);
        }

        // Query Pengeluaran
        $expenseQuery = ProductionExpense::with([
            'teacher',
            'production.resep',
            'production.user',
        ]);

        if ($search !== '') {
            $expenseQuery->where(function ($q) use ($search) {
                $q->where('expense_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('production.resep', function ($rq) use ($search) {
                        $rq->where('judul_resep', 'like', "%{$search}%");
                    });
            });
        }
        if ($startDate) {
            $expenseQuery->whereDate('expense_date', '>=', $startDate);
        }
        if ($endDate) {
            $expenseQuery->whereDate('expense_date', '<=', $endDate);
        }

        // Total sesuai filter aktif (untuk ringkasan akurat)
        $filteredTotalIncome  = (float) (clone $incomeQuery)->sum('amount');
        $filteredTotalExpense = (float) (clone $expenseQuery)->sum('amount');
        $filteredNetBalance   = $filteredTotalIncome - $filteredTotalExpense;

        // Global totals (tanpa filter) untuk informasi menyeluruh
        $globalTotalIncome  = (float) ProductionIncome::sum('amount');
        $globalTotalExpense = (float) ProductionExpense::sum('amount');

        $incomes  = $incomeQuery->latest('transaction_date')->latest('id')->paginate(10, ['*'], 'income_page')->withQueryString();
        $expenses = $expenseQuery->latest('expense_date')->latest('id')->paginate(10, ['*'], 'expense_page')->withQueryString();

        // Daftar produksi & distribusi untuk dropdown opsional di form
        $productions   = Production::with(['user', 'resep'])->latest('production_date')->get();
        $distributions = ProductionDistribution::with(['production.resep', 'production.user'])
            ->latest('distributed_at')
            ->get();

        $incomeCategories  = self::INCOME_CATEGORIES;
        $expenseCategories = self::EXPENSE_CATEGORIES;

        return view('guru.keuangan.index', compact(
            'tab',
            'incomes',
            'expenses',
            'filteredTotalIncome',
            'filteredTotalExpense',
            'filteredNetBalance',
            'globalTotalIncome',
            'globalTotalExpense',
            'productions',
            'distributions',
            'incomeCategories',
            'expenseCategories'
        ));
    }

    /**
     * Simpan catatan pemasukan baru (mencegah duplikasi pemasukan dari penjualan yang sudah tercatat).
     */
    public function storeIncome(Request $request)
    {
        $this->authorizeTeacher();

        $validated = $request->validate([
            'transaction_date' => 'required|date',
            'category'         => 'required|string|max:100',
            'production_id'    => 'nullable|integer|exists:productions,id',
            'distribution_id'  => 'nullable|integer|exists:production_distributions,id',
            'description'      => 'required|string|max:255',
            'amount'           => 'required|numeric|min:1',
            'notes'            => 'nullable|string|max:1000',
        ], [
            'transaction_date.required' => 'Tanggal transaksi pemasukan wajib diisi!',
            'category.required'         => 'Kategori pemasukan wajib dipilih!',
            'description.required'      => 'Keterangan / deskripsi pemasukan wajib diisi!',
            'amount.required'           => 'Nominal pemasukan wajib diisi!',
            'amount.min'                => 'Nominal pemasukan harus lebih dari Rp 0!',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $productionId   = $validated['production_id'] ?? null;
                $distributionId = $validated['distribution_id'] ?? null;

                if ($distributionId) {
                    $dist = ProductionDistribution::where('id', $distributionId)->lockForUpdate()->firstOrFail();

                    // Kaitkan otomatis ke production_id milik distribusi tersebut
                    if (!$productionId) {
                        $productionId = $dist->production_id;
                    }

                    // Cegah duplikasi pemasukan penjualan jika distribusi tersebut sudah memiliki catatan penjualan/pemasukan penjualan
                    if ($validated['category'] === 'Penjualan Produk') {
                        $hasSaleRecord = $dist->sales()->exists();
                        $hasSaleIncome = ProductionIncome::where('distribution_id', $dist->id)
                            ->where('category', 'Penjualan Produk')
                            ->exists();

                        if ($hasSaleRecord || $hasSaleIncome) {
                            throw new \RuntimeException(
                                'Distribusi ini sudah memiliki catatan penjualan/pemasukan penjualan. Untuk mencegah pencatatan ganda, catat tambahan penjualan melalui halaman Distribusi Produk atau pilih kategori pemasukan lain (mis. Pemasukan Lainnya).'
                            );
                        }
                    }
                }

                ProductionIncome::create([
                    'teacher_id'           => Auth::id(),
                    'production_id'        => $productionId,
                    'distribution_id'      => $distributionId,
                    'distribution_sale_id' => null,
                    'transaction_date'     => $validated['transaction_date'],
                    'category'             => trim($validated['category']),
                    'description'          => trim($validated['description']),
                    'amount'               => (float) $validated['amount'],
                    'notes'                => $validated['notes'] ?? null,
                ]);
            });

            return redirect()->route('guru.keuangan.index', ['tab' => 'income'])
                ->with('success', 'Data pemasukan berhasil dicatat.');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal mencatat pemasukan: ' . $e->getMessage());
        }
    }

    /**
     * Hapus catatan pemasukan manual (pemasukan yang terhubung ke penjualan harus dihapus via distribusi).
     */
    public function destroyIncome(ProductionIncome $income)
    {
        $this->authorizeTeacher();

        if ($income->distribution_sale_id !== null) {
            return back()->with('error', 'Pemasukan ini tercatat otomatis dari data Penjualan Distribusi. Batalkan melalui riwayat penjualan pada halaman Distribusi Produk agar stok dan laporan tetap sinkron.');
        }

        $income->delete();

        return redirect()->route('guru.keuangan.index', ['tab' => 'income'])
            ->with('success', 'Catatan pemasukan berhasil dihapus.');
    }

    /**
     * Simpan catatan pengeluaran baru.
     */
    public function storeExpense(Request $request)
    {
        $this->authorizeTeacher();

        $validated = $request->validate([
            'expense_date'  => 'required|date',
            'category'      => 'required|string|max:100',
            'production_id' => 'nullable|integer|exists:productions,id',
            'expense_name'  => 'required|string|max:100',
            'amount'        => 'required|numeric|min:1',
            'notes'         => 'nullable|string|max:1000',
        ], [
            'expense_date.required' => 'Tanggal transaksi pengeluaran wajib diisi!',
            'category.required'     => 'Kategori pengeluaran wajib dipilih!',
            'expense_name.required' => 'Deskripsi / nama pengeluaran wajib diisi!',
            'amount.required'       => 'Nominal pengeluaran wajib diisi!',
            'amount.min'            => 'Nominal pengeluaran harus lebih dari Rp 0!',
        ]);

        ProductionExpense::create([
            'production_id' => $validated['production_id'] ?? null,
            'teacher_id'    => Auth::id(),
            'category'      => trim($validated['category']),
            'expense_name'  => trim($validated['expense_name']),
            'amount'        => (float) $validated['amount'],
            'expense_date'  => $validated['expense_date'],
            'notes'         => $validated['notes'] ?? null,
        ]);

        return redirect()->route('guru.keuangan.index', ['tab' => 'expense'])
            ->with('success', 'Data pengeluaran berhasil dicatat.');
    }

    /**
     * Hapus catatan pengeluaran.
     */
    public function destroyExpense(ProductionExpense $expense)
    {
        $this->authorizeTeacher();

        $expense->delete();

        return redirect()->route('guru.keuangan.index', ['tab' => 'expense'])
            ->with('success', 'Catatan pengeluaran berhasil dihapus.');
    }

    private function authorizeTeacher(): void
    {
        $user = Auth::user();
        if (!$user || !$user->isGuruOrAdmin()) {
            abort(403, 'Akses ditolak! Halaman ini hanya dapat diakses oleh Guru atau Administrator.');
        }
    }
}
