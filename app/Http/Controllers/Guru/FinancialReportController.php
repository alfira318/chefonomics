<?php

namespace App\Http\Controllers\Guru;

use App\Exports\FinancialReportExport;
use App\Http\Controllers\Controller;
use App\Models\DistributionSale;
use App\Models\Production;
use App\Models\ProductionDistribution;
use App\Models\ProductionExpense;
use App\Models\ProductionIncome;
use App\Models\Resep;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class FinancialReportController extends Controller
{
    /**
     * Laporan Keuangan Otomatis dari Transaksi Riil Database (Khusus Guru & Admin).
     */
    public function index(Request $request)
    {
        $this->authorizeTeacher();

        [
            'filterType'  => $filterType,
            'date'        => $date,
            'month'       => $month,
            'startDate'   => $startDate,
            'endDate'     => $endDate,
            'rangeStart'  => $rangeStart,
            'rangeEnd'    => $rangeEnd,
            'periodLabel' => $periodLabel,
        ] = $this->resolvePeriodFilter($request);

        // Helper closure filter tanggal
        $applyDateFilter = function ($query, string $column) use ($rangeStart, $rangeEnd) {
            if ($rangeStart) {
                $query->whereDate($column, '>=', $rangeStart);
            }
            if ($rangeEnd) {
                $query->whereDate($column, '<=', $rangeEnd);
            }
            return $query;
        };

        // 1. KPI UTAMA (100% dari transaksi riil database)
        $totalProductionQty  = (int) $applyDateFilter(Production::query(), 'production_date')->sum('quantity');
        $totalDistributedQty = (int) $applyDateFilter(ProductionDistribution::query(), 'distributed_at')->sum('quantity');
        $totalSoldQty        = (int) $applyDateFilter(DistributionSale::query(), 'sale_date')->sum('quantity_sold');
        $totalUnsoldQty      = (int) $applyDateFilter(DistributionSale::query(), 'sale_date')->sum('quantity_unsold');

        // Total Pemasukan HANYA menghitung uang pemasukan aktual tercatat (bukan expected sales!)
        $totalIncome   = (float) $applyDateFilter(ProductionIncome::query(), 'transaction_date')->sum('amount');
        $totalExpenses = (float) $applyDateFilter(ProductionExpense::query(), 'expense_date')->sum('amount');
        $netProfitLoss = $totalIncome - $totalExpenses;

        // Referensi informasi expected sales (terpisah, TIDAK dimasukkan ke totalIncome)
        $totalExpectedSales = (float) $applyDateFilter(DistributionSale::query(), 'sale_date')->sum('expected_amount');

        // 2. Ringkasan Pemasukan & Pengeluaran per Tanggal
        $incomeByDate = $applyDateFilter(
            ProductionIncome::selectRaw('DATE(transaction_date) as tx_date, SUM(amount) as total_income'),
            'transaction_date'
        )->groupBy('tx_date')->pluck('total_income', 'tx_date')->toArray();

        $expenseByDate = $applyDateFilter(
            ProductionExpense::selectRaw('DATE(expense_date) as tx_date, SUM(amount) as total_expense'),
            'expense_date'
        )->groupBy('tx_date')->pluck('total_expense', 'tx_date')->toArray();

        $allDates = collect(array_unique(array_merge(array_keys($incomeByDate), array_keys($expenseByDate))))
            ->sortDesc()
            ->values();

        $dateSummary = $allDates->map(function ($d) use ($incomeByDate, $expenseByDate) {
            $inc = (float) ($incomeByDate[$d] ?? 0);
            $exp = (float) ($expenseByDate[$d] ?? 0);
            return [
                'date'    => $d,
                'income'  => $inc,
                'expense' => $exp,
                'net'     => $inc - $exp,
            ];
        });

        // 3. Rincian Pemasukan berdasarkan Tujuan Distribusi
        $incomeByDestination = $applyDateFilter(
            ProductionIncome::leftJoin('production_distributions', 'production_incomes.distribution_id', '=', 'production_distributions.id')
                ->selectRaw("COALESCE(production_distributions.destination, 'Pemasukan Non-Distribusi / Lainnya') as destination_label, COUNT(production_incomes.id) as tx_count, SUM(production_incomes.amount) as total_amount"),
            'production_incomes.transaction_date'
        )->groupBy('destination_label')
            ->orderByDesc('total_amount')
            ->get();

        // Statistik stok distribusi per tujuan (di rentang tanggal distribusi)
        $stockByDestination = $applyDateFilter(
            ProductionDistribution::selectRaw('destination, SUM(quantity) as distributed_qty, SUM(quantity_sold) as sold_qty, SUM(quantity_returned) as returned_qty'),
            'distributed_at'
        )->groupBy('destination')->get()->keyBy('destination');

        // 4. Rincian Pengeluaran berdasarkan Kategori
        $expenseByCategory = $applyDateFilter(
            ProductionExpense::selectRaw('category, COUNT(*) as tx_count, SUM(amount) as total_amount'),
            'expense_date'
        )->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        // 5. Performa Penjualan per Produk (Resep)
        $resepIdsFromProd = $applyDateFilter(Production::query(), 'production_date')->pluck('resep_id')->toArray();
        $resepIdsFromDist = ProductionDistribution::with('production')
            ->when($rangeStart, fn($q) => $q->whereDate('distributed_at', '>=', $rangeStart))
            ->when($rangeEnd, fn($q) => $q->whereDate('distributed_at', '<=', $rangeEnd))
            ->get()
            ->pluck('production.resep_id')
            ->filter()
            ->toArray();

        $activeResepIds = array_unique(array_merge($resepIdsFromProd, $resepIdsFromDist));
        $reseps = Resep::with('kategori')->whereIn('id', $activeResepIds)->get();

        $productPerformance = $reseps->map(function ($resep) use ($rangeStart, $rangeEnd) {
            $prodIds = Production::where('resep_id', $resep->id)->pluck('id');

            $producedQty = (int) Production::where('resep_id', $resep->id)
                ->when($rangeStart, fn($q) => $q->whereDate('production_date', '>=', $rangeStart))
                ->when($rangeEnd, fn($q) => $q->whereDate('production_date', '<=', $rangeEnd))
                ->sum('quantity');

            $distQuery = ProductionDistribution::whereIn('production_id', $prodIds);
            $distIdsAll = (clone $distQuery)->pluck('id');

            $distributedQty = (int) (clone $distQuery)
                ->when($rangeStart, fn($q) => $q->whereDate('distributed_at', '>=', $rangeStart))
                ->when($rangeEnd, fn($q) => $q->whereDate('distributed_at', '<=', $rangeEnd))
                ->sum('quantity');

            $salesAgg = DistributionSale::whereIn('distribution_id', $distIdsAll)
                ->when($rangeStart, fn($q) => $q->whereDate('sale_date', '>=', $rangeStart))
                ->when($rangeEnd, fn($q) => $q->whereDate('sale_date', '<=', $rangeEnd))
                ->selectRaw('COALESCE(SUM(quantity_sold), 0) as sold_qty, COALESCE(SUM(quantity_unsold), 0) as unsold_qty')
                ->first();

            // Pendapatan aktual tercatat untuk produk ini (dari tabel production_incomes!)
            $actualIncome = (float) ProductionIncome::where(function ($q) use ($prodIds, $distIdsAll) {
                $q->whereIn('production_id', $prodIds)
                  ->orWhereIn('distribution_id', $distIdsAll);
            })
                ->when($rangeStart, fn($q) => $q->whereDate('transaction_date', '>=', $rangeStart))
                ->when($rangeEnd, fn($q) => $q->whereDate('transaction_date', '<=', $rangeEnd))
                ->sum('amount');

            return [
                'resep_id'        => $resep->id,
                'judul_resep'     => $resep->judul_resep,
                'kategori'        => $resep->kategori?->nama_kategori ?? 'Kuliner',
                'produced_qty'    => $producedQty,
                'distributed_qty' => $distributedQty,
                'sold_qty'        => (int) ($salesAgg->sold_qty ?? 0),
                'unsold_qty'      => (int) ($salesAgg->unsold_qty ?? 0),
                'actual_income'   => $actualIncome,
            ];
        })->sortByDesc('actual_income')->values();

        // 6. Riwayat Transaksi Pemasukan & Pengeluaran sesuai periode
        $incomeTransactions = $applyDateFilter(
            ProductionIncome::with(['production.resep', 'distribution', 'teacher']),
            'transaction_date'
        )->latest('transaction_date')->latest('id')->paginate(10, ['*'], 'income_page')->withQueryString();

        $expenseTransactions = $applyDateFilter(
            ProductionExpense::with(['production.resep', 'teacher']),
            'expense_date'
        )->latest('expense_date')->latest('id')->paginate(10, ['*'], 'expense_page')->withQueryString();

        // 6. Data Chart Finansial (Chart.js)
        // A. Bar Chart: Perbandingan Pemasukan vs Pengeluaran
        $chartComparison = [
            'income'        => $totalIncome,
            'expenses'      => $totalExpenses,
            'netProfitLoss' => $netProfitLoss,
            'hasData'       => ($totalIncome > 0 || $totalExpenses > 0),
        ];

        // B. Line Chart: Tren Arus Kas Berkala
        $trendLabels = [];
        $trendIncome = [];
        $trendExpenses = [];

        if ($filterType === 'daily' && $date) {
            // Tampilkan tren 7 hari hingga tanggal terpilih agar tren visual bermakna
            $startDateObj = Carbon::parse($date)->subDays(6);
            $endDateObj   = Carbon::parse($date);
            $currentDate  = $startDateObj->copy();

            while ($currentDate <= $endDateObj) {
                $dStr = $currentDate->toDateString();
                $trendLabels[]   = $currentDate->translatedFormat('d M');
                $trendIncome[]   = (float) ($incomeByDate[$dStr] ?? 0);
                $trendExpenses[] = (float) ($expenseByDate[$dStr] ?? 0);
                $currentDate->addDay();
            }
        } elseif ($filterType === 'monthly' && $rangeStart && $rangeEnd) {
            // Tampilkan hari-hari dalam bulan terpilih
            $currentDate = Carbon::parse($rangeStart);
            $endDateObj  = Carbon::parse($rangeEnd);

            while ($currentDate <= $endDateObj) {
                $dStr = $currentDate->toDateString();
                $trendLabels[]   = $currentDate->format('d M');
                $trendIncome[]   = (float) ($incomeByDate[$dStr] ?? 0);
                $trendExpenses[] = (float) ($expenseByDate[$dStr] ?? 0);
                $currentDate->addDay();
            }
        } elseif ($filterType === 'custom' && $rangeStart && $rangeEnd) {
            $startDateObj = Carbon::parse($rangeStart);
            $endDateObj   = Carbon::parse($rangeEnd);
            $diffInDays   = $startDateObj->diffInDays($endDateObj);

            if ($diffInDays <= 31) {
                $currentDate = $startDateObj->copy();
                while ($currentDate <= $endDateObj) {
                    $dStr = $currentDate->toDateString();
                    $trendLabels[]   = $currentDate->translatedFormat('d M');
                    $trendIncome[]   = (float) ($incomeByDate[$dStr] ?? 0);
                    $trendExpenses[] = (float) ($expenseByDate[$dStr] ?? 0);
                    $currentDate->addDay();
                }
            } else {
                $currentDate = $startDateObj->copy()->startOfMonth();
                while ($currentDate <= $endDateObj) {
                    $mStart = $currentDate->copy()->startOfMonth()->toDateString();
                    $mEnd   = $currentDate->copy()->endOfMonth()->toDateString();
                    $trendLabels[]   = $currentDate->translatedFormat('M Y');
                    $trendIncome[]   = (float) ProductionIncome::whereDate('transaction_date', '>=', $mStart)->whereDate('transaction_date', '<=', $mEnd)->sum('amount');
                    $trendExpenses[] = (float) ProductionExpense::whereDate('expense_date', '>=', $mStart)->whereDate('expense_date', '<=', $mEnd)->sum('amount');
                    $currentDate->addMonth();
                }
            }
        } else {
            // Filter 'all' / default
            if (!empty($incomeByDate) || !empty($expenseByDate)) {
                $sortedActiveDates = collect(array_unique(array_merge(array_keys($incomeByDate), array_keys($expenseByDate))))
                    ->sort()
                    ->values();

                foreach ($sortedActiveDates as $dStr) {
                    $trendLabels[]   = Carbon::parse($dStr)->translatedFormat('d M Y');
                    $trendIncome[]   = (float) ($incomeByDate[$dStr] ?? 0);
                    $trendExpenses[] = (float) ($expenseByDate[$dStr] ?? 0);
                }
            } else {
                for ($i = 6; $i >= 0; $i--) {
                    $d = now()->subDays($i);
                    $trendLabels[]   = $d->translatedFormat('d M');
                    $trendIncome[]   = 0;
                    $trendExpenses[] = 0;
                }
            }
        }

        $chartTrend = [
            'labels'   => $trendLabels,
            'income'   => $trendIncome,
            'expenses' => $trendExpenses,
            'hasData'  => (array_sum($trendIncome) > 0 || array_sum($trendExpenses) > 0),
        ];

        return view('guru.laporan.index', compact(
            'filterType',
            'date',
            'month',
            'startDate',
            'endDate',
            'periodLabel',
            'totalProductionQty',
            'totalDistributedQty',
            'totalSoldQty',
            'totalUnsoldQty',
            'totalIncome',
            'totalExpenses',
            'netProfitLoss',
            'totalExpectedSales',
            'dateSummary',
            'incomeByDestination',
            'stockByDestination',
            'expenseByCategory',
            'productPerformance',
            'incomeTransactions',
            'expenseTransactions',
            'chartComparison',
            'chartTrend'
        ));
    }

    /**
     * Export Laporan Keuangan ke format Excel (.xlsx) mengikuti filter tanggal aktif.
     */
    public function export(Request $request)
    {
        $this->authorizeTeacher();

        [
            'filterType'  => $filterType,
            'rangeStart'  => $rangeStart,
            'rangeEnd'    => $rangeEnd,
            'periodLabel' => $periodLabel,
        ] = $this->resolvePeriodFilter($request);

        $slugSuffix = match ($filterType) {
            'daily'   => 'harian-' . ($rangeStart ?? now()->format('Y-m-d')),
            'monthly' => 'bulanan-' . ($rangeStart ? Carbon::parse($rangeStart)->format('Y-m') : now()->format('Y-m')),
            'custom'  => 'rentang-' . ($rangeStart ?: 'awal') . '_sd_' . ($rangeEnd ?: 'sekarang'),
            default   => 'semua-periode',
        };

        $fileName = 'laporan-keuangan-chefonomics-' . $slugSuffix . '.xlsx';

        return Excel::download(
            new FinancialReportExport($rangeStart, $rangeEnd, $periodLabel),
            $fileName
        );
    }

    /**
     * Export Laporan Keuangan ke format PDF (.pdf) dengan layout A4 rapi & resmi.
     */
    public function exportPdf(Request $request)
    {
        $this->authorizeTeacher();

        [
            'filterType'  => $filterType,
            'rangeStart'  => $rangeStart,
            'rangeEnd'    => $rangeEnd,
            'periodLabel' => $periodLabel,
        ] = $this->resolvePeriodFilter($request);

        // Helper filter tanggal
        $applyDateFilter = function ($query, string $column) use ($rangeStart, $rangeEnd) {
            if ($rangeStart) {
                $query->whereDate($column, '>=', $rangeStart);
            }
            if ($rangeEnd) {
                $query->whereDate($column, '<=', $rangeEnd);
            }
            return $query;
        };

        // Ringkasan KPI riil database
        $totalProductionQty  = (int) $applyDateFilter(Production::query(), 'production_date')->sum('quantity');
        $totalDistributedQty = (int) $applyDateFilter(ProductionDistribution::query(), 'distributed_at')->sum('quantity');
        $totalSoldQty        = (int) $applyDateFilter(DistributionSale::query(), 'sale_date')->sum('quantity_sold');
        $totalUnsoldQty      = (int) $applyDateFilter(DistributionSale::query(), 'sale_date')->sum('quantity_unsold');

        $totalIncome   = (float) $applyDateFilter(ProductionIncome::query(), 'transaction_date')->sum('amount');
        $totalExpenses = (float) $applyDateFilter(ProductionExpense::query(), 'expense_date')->sum('amount');
        $netProfitLoss = $totalIncome - $totalExpenses;

        // Rincian transaksi pemasukan & pengeluaran
        $incomeTransactions = $applyDateFilter(
            ProductionIncome::with(['production.resep', 'distribution'])->orderBy('transaction_date', 'asc'),
            'transaction_date'
        )->get();

        $expenseTransactions = $applyDateFilter(
            ProductionExpense::with(['production.resep'])->orderBy('expense_date', 'asc'),
            'expense_date'
        )->get();

        $pdf = Pdf::loadView('guru.laporan.pdf', compact(
            'periodLabel',
            'rangeStart',
            'rangeEnd',
            'totalProductionQty',
            'totalDistributedQty',
            'totalSoldQty',
            'totalUnsoldQty',
            'totalIncome',
            'totalExpenses',
            'netProfitLoss',
            'incomeTransactions',
            'expenseTransactions'
        ))->setPaper('a4', 'portrait');

        $slugSuffix = match ($filterType) {
            'daily'   => 'harian-' . ($rangeStart ?? now()->format('Y-m-d')),
            'monthly' => 'bulanan-' . ($rangeStart ? Carbon::parse($rangeStart)->format('Y-m') : now()->format('Y-m')),
            'custom'  => 'rentang-' . ($rangeStart ?: 'awal') . '_sd_' . ($rangeEnd ?: 'sekarang'),
            default   => 'semua-periode',
        };

        $fileName = 'laporan-keuangan-chefonomics-' . $slugSuffix . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Resolusi parameter filter periode secara seragam untuk halaman laporan & export Excel.
     */
    private function resolvePeriodFilter(Request $request): array
    {
        $filterType  = $request->get('filter_type', 'all');
        $date        = $request->get('date', now()->toDateString());
        $month       = $request->get('month', now()->format('Y-m'));
        $startDate   = $request->get('start_date');
        $endDate     = $request->get('end_date');

        $rangeStart  = null;
        $rangeEnd    = null;
        $periodLabel = 'Semua Periode';

        if ($filterType === 'daily' && $date) {
            $rangeStart  = $date;
            $rangeEnd    = $date;
            $periodLabel = 'Harian (' . Carbon::parse($date)->translatedFormat('d F Y') . ')';
        } elseif ($filterType === 'monthly' && $month) {
            try {
                $parsedMonth = Carbon::createFromFormat('Y-m', $month);
                $rangeStart  = $parsedMonth->copy()->startOfMonth()->toDateString();
                $rangeEnd    = $parsedMonth->copy()->endOfMonth()->toDateString();
                $periodLabel = 'Bulanan (' . $parsedMonth->translatedFormat('F Y') . ')';
            } catch (\Throwable $e) {
                $rangeStart = null;
                $rangeEnd   = null;
            }
        } elseif ($filterType === 'custom') {
            $rangeStart  = $startDate ?: null;
            $rangeEnd    = $endDate ?: null;
            $periodLabel = 'Rentang Kustom (' . ($rangeStart ? Carbon::parse($rangeStart)->format('d/m/Y') : 'Awal') . ' - ' . ($rangeEnd ? Carbon::parse($rangeEnd)->format('d/m/Y') : 'Sekarang') . ')';
        }

        return compact(
            'filterType',
            'date',
            'month',
            'startDate',
            'endDate',
            'rangeStart',
            'rangeEnd',
            'periodLabel'
        );
    }

    private function authorizeTeacher(): void
    {
        $user = Auth::user();
        if (!$user || !$user->isGuruOrAdmin()) {
            abort(403, 'Akses ditolak! Halaman ini hanya dapat diakses oleh Guru atau Administrator.');
        }
    }
}
