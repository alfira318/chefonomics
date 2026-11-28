<?php

namespace App\Exports;

use App\Models\ProductionExpense;
use App\Models\ProductionIncome;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FinancialReportExport implements FromCollection, WithMapping, WithHeadings, ShouldAutoSize, WithStyles
{
    protected ?string $rangeStart;
    protected ?string $rangeEnd;
    protected string $periodLabel;

    protected int $rowNumber = 0;
    protected float $totalIncome = 0.0;
    protected float $totalExpenses = 0.0;
    protected float $netProfitLoss = 0.0;
    protected int $totalRowsCount = 0;

    public function __construct(?string $rangeStart = null, ?string $rangeEnd = null, string $periodLabel = 'Semua Periode')
    {
        $this->rangeStart  = $rangeStart;
        $this->rangeEnd    = $rangeEnd;
        $this->periodLabel = $periodLabel;
    }

    /**
     * Ambil transaksi pemasukan dan pengeluaran aktual dari database sesuai filter tanggal.
     */
    public function collection(): Enumerable
    {
        $incomeQuery = ProductionIncome::with(['production.resep', 'distribution']);
        if ($this->rangeStart) {
            $incomeQuery->whereDate('transaction_date', '>=', $this->rangeStart);
        }
        if ($this->rangeEnd) {
            $incomeQuery->whereDate('transaction_date', '<=', $this->rangeEnd);
        }
        $incomes = $incomeQuery->orderBy('transaction_date')->orderBy('id')->get();

        $expenseQuery = ProductionExpense::with(['production.resep']);
        if ($this->rangeStart) {
            $expenseQuery->whereDate('expense_date', '>=', $this->rangeStart);
        }
        if ($this->rangeEnd) {
            $expenseQuery->whereDate('expense_date', '<=', $this->rangeEnd);
        }
        $expenses = $expenseQuery->orderBy('expense_date')->orderBy('id')->get();

        $this->totalIncome   = (float) $incomes->sum('amount');
        $this->totalExpenses = (float) $expenses->sum('amount');
        $this->netProfitLoss = $this->totalIncome - $this->totalExpenses;

        // Gabungkan transaksi pemasukan dan pengeluaran secara kronologis
        $transactions = new Collection();

        foreach ($incomes as $income) {
            $transactions->push((object) [
                'is_summary'   => false,
                'sort_date'    => $income->transaction_date ? $income->transaction_date->format('Y-m-d') : '',
                'sort_order'   => 1,
                'sort_id'      => $income->id,
                'date'         => $income->transaction_date,
                'type'         => 'Pemasukan',
                'kind'         => 'income',
                'category'     => $income->category,
                'description'  => $income->description . ($income->notes ? ' (' . $income->notes . ')' : ''),
                'product'      => $income->production?->resep?->judul_resep ?? '-',
                'destination'  => $income->distribution
                    ? ($income->distribution->destination . ($income->distribution->customer_name ? ' - ' . $income->distribution->customer_name : ''))
                    : '-',
                'amount'       => (float) $income->amount,
            ]);
        }

        foreach ($expenses as $expense) {
            $transactions->push((object) [
                'is_summary'   => false,
                'sort_date'    => $expense->expense_date ? $expense->expense_date->format('Y-m-d') : '',
                'sort_order'   => 2,
                'sort_id'      => $expense->id,
                'date'         => $expense->expense_date,
                'type'         => 'Pengeluaran',
                'kind'         => 'expense',
                'category'     => $expense->category ?? 'Biaya Produksi',
                'description'  => $expense->expense_name . ($expense->notes ? ' (' . $expense->notes . ')' : ''),
                'product'      => $expense->production?->resep?->judul_resep ?? '-',
                'destination'  => '-',
                'amount'       => (float) $expense->amount,
            ]);
        }

        $sorted = $transactions->sortBy([
            ['sort_date', 'asc'],
            ['sort_order', 'asc'],
            ['sort_id', 'asc'],
        ])->values();

        // Tambahkan baris pemisah dan ringkasan keuangan aktual di bagian bawah file Excel
        $sorted->push((object) ['is_summary' => true, 'summary_type' => 'spacer']);
        $sorted->push((object) ['is_summary' => true, 'summary_type' => 'total_income']);
        $sorted->push((object) ['is_summary' => true, 'summary_type' => 'total_expense']);
        $sorted->push((object) ['is_summary' => true, 'summary_type' => 'net_profit_loss']);

        $this->totalRowsCount = $sorted->count() + 1; // +1 untuk heading row

        return $sorted;
    }

    /**
     * Format setiap baris transaksi dan ringkasan ke dalam 9 kolom Excel.
     */
    public function map(mixed $row): array
    {
        if (!empty($row->is_summary)) {
            return match ($row->summary_type ?? '') {
                'total_income' => [
                    '',
                    '',
                    'RINGKASAN',
                    'Total Pemasukan Aktual',
                    'Periode: ' . $this->periodLabel,
                    '',
                    '',
                    $this->formatRupiah($this->totalIncome),
                    '',
                ],
                'total_expense' => [
                    '',
                    '',
                    'RINGKASAN',
                    'Total Pengeluaran',
                    'Periode: ' . $this->periodLabel,
                    '',
                    '',
                    '',
                    $this->formatRupiah($this->totalExpenses),
                ],
                'net_profit_loss' => [
                    '',
                    '',
                    'RINGKASAN',
                    $this->netProfitLoss >= 0 ? 'Laba Bersih (Net Profit)' : 'Rugi Bersih (Net Loss)',
                    'Total Pemasukan Aktual - Total Pengeluaran',
                    '',
                    '',
                    $this->formatRupiah($this->netProfitLoss),
                    '',
                ],
                default => ['', '', '', '', '', '', '', '', ''],
            };
        }

        $this->rowNumber++;
        $formattedDate = $row->date
            ? Carbon::parse($row->date)->translatedFormat('d M Y')
            : '-';

        return [
            $this->rowNumber,
            $formattedDate,
            $row->type,
            $row->category,
            $row->description,
            $row->product,
            $row->destination,
            $row->kind === 'income' ? $this->formatRupiah($row->amount) : '-',
            $row->kind === 'expense' ? $this->formatRupiah($row->amount) : '-',
        ];
    }

    /**
     * Header kolom file Excel sesuai standar laporan keuangan.
     */
    public function headings(): array
    {
        return [
            'No.',
            'Transaction Date',
            'Transaction Type',
            'Category',
            'Description',
            'Related Product',
            'Distribution Destination',
            'Income Amount',
            'Expense Amount',
        ];
    }

    /**
     * Styling sederhana untuk baris header dan baris ringkasan bawah.
     */
    public function styles(Worksheet $sheet): ?array
    {
        $styles = [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E372C'],
                ],
            ],
        ];

        if ($this->totalRowsCount >= 4) {
            for ($r = $this->totalRowsCount - 2; $r <= $this->totalRowsCount; $r++) {
                $styles[$r] = ['font' => ['bold' => true]];
            }
        }

        return $styles;
    }

    private function formatRupiah(float $amount): string
    {
        $prefix = $amount < 0 ? '-Rp ' : 'Rp ';
        return $prefix . number_format(abs($amount), 0, ',', '.');
    }
}
