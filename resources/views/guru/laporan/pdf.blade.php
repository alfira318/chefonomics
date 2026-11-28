<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Chefonomics</title>
    <style>
        @page {
            margin: 28px 32px 35px 32px;
        }

        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 9pt;
            color: #1e293b;
            line-height: 1.4;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* Utility */
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-muted { color: #64748b; }
        .text-dark { color: #0f172a; }
        .text-brand { color: #1E372C; }
        .text-success { color: #047857; }
        .text-danger { color: #be123c; }

        /* Header */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1E372C;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }
        .brand-title {
            font-size: 16pt;
            font-weight: bold;
            color: #1E372C;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .brand-subtitle {
            font-size: 8pt;
            color: #475569;
            margin-top: 2px;
        }
        .doc-badge {
            background-color: #1E372C;
            color: #ffffff;
            font-size: 8pt;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .meta-text {
            font-size: 7.5pt;
            color: #475569;
            margin-top: 4px;
        }

        /* Section Headings */
        .section-title {
            font-size: 9.5pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 14px 0 6px 0;
            padding-bottom: 3px;
            border-bottom: 1px solid #cbd5e1;
        }

        /* Summary Cards Table */
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
            margin-bottom: 12px;
        }
        .summary-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 10px;
            vertical-align: top;
        }
        .summary-card-success {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
        }
        .summary-card-danger {
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
        }
        .card-label {
            font-size: 7pt;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .card-value {
            font-size: 13pt;
            font-weight: bold;
            color: #0f172a;
        }
        .card-subtext {
            font-size: 7pt;
            color: #64748b;
            margin-top: 2px;
        }

        /* Physical Stock Table */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .kpi-table td {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            text-align: center;
            width: 25%;
        }
        .kpi-title {
            font-size: 7pt;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
        }
        .kpi-val {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }

        /* Data Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 7.5pt;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 6.8pt;
            padding: 6px 5px;
            border: 1px solid #cbd5e1;
            letter-spacing: 0.3px;
        }
        .data-table td {
            padding: 5px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .data-table tr.total-row td {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 8pt;
            border-top: 1.5px solid #94a3b8;
        }

        /* Signatures */
        .signature-table {
            width: 100%;
            margin-top: 20px;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 45%;
            text-align: center;
            vertical-align: top;
            font-size: 8pt;
        }
        .signature-line {
            margin-top: 45px;
            border-bottom: 1px solid #0f172a;
            width: 70%;
            display: inline-block;
        }

        /* Footer page numbers */
        .footer-note {
            font-size: 6.8pt;
            color: #94a3b8;
            margin-top: 10px;
            text-align: center;
            border-top: 1px dashed #cbd5e1;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <!-- HEADER RESMI -->
    <table class="header-table">
        <tr>
            <td class="text-left" style="vertical-align: middle; width: 60%;">
                <h1 class="brand-title">CHEFONOMICS</h1>
                <div class="brand-subtitle">Sistem Manajemen Praktikum, Tata Kelola Keuangan & Distribusi Kuliner</div>
                <div class="meta-text">
                    Laporan Resmi Guru Pengajar • Dicetak: <strong>{{ now()->translatedFormat('d F Y, H:i') }} WIB</strong>
                </div>
            </td>
            <td class="text-right" style="vertical-align: middle; width: 40%;">
                <div class="doc-badge">FINANCIAL REPORT</div>
                <div class="meta-text" style="margin-top: 5px;">
                    Periode: <strong class="text-dark">{{ $periodLabel }}</strong><br>
                    Guru Penanggung Jawab: <strong class="text-dark">{{ auth()->user()?->name ?? 'Guru Pengajar' }}</strong>
                </div>
            </td>
        </tr>
    </table>

    <!-- RINGKASAN KEUANGAN UTAMA -->
    <div class="section-title">1. Ringkasan Keuangan Utama (Arus Kas Nyata)</div>
    <table class="summary-table">
        <tr>
            <td class="summary-card" style="width: 33.3%;">
                <div class="card-label">Total Pemasukan Aktual</div>
                <div class="card-value text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                <div class="card-subtext">Kas riil dari penjualan & penerimaan lain</div>
            </td>
            <td class="summary-card" style="width: 33.3%;">
                <div class="card-label">Total Pengeluaran</div>
                <div class="card-value text-danger">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
                <div class="card-subtext">Belanja bahan baku, kemasan & operasional</div>
            </td>
            <td class="summary-card {{ $netProfitLoss >= 0 ? 'summary-card-success' : 'summary-card-danger' }}" style="width: 33.3%;">
                <div class="card-label">{{ $netProfitLoss >= 0 ? 'Laba Bersih (Net Profit)' : 'Rugi Bersih (Net Loss)' }}</div>
                <div class="card-value {{ $netProfitLoss >= 0 ? 'text-brand' : 'text-danger' }}">
                    Rp {{ number_format($netProfitLoss, 0, ',', '.') }}
                </div>
                <div class="card-subtext">Selisih Kas Masuk - Kas Keluar</div>
            </td>
        </tr>
    </table>

    <!-- RINGKASAN PRODUKSI & PENYALURAN -->
    <div class="section-title">2. Ringkasan Produksi & Distribusi Produk</div>
    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-title">Total Produksi</div>
                <div class="kpi-val">{{ number_format($totalProductionQty, 0, ',', '.') }} <span style="font-size: 7pt; font-weight: normal; color: #64748b;">unit</span></div>
            </td>
            <td>
                <div class="kpi-title">Didistribusikan</div>
                <div class="kpi-val" style="color: #0284c7;">{{ number_format($totalDistributedQty, 0, ',', '.') }} <span style="font-size: 7pt; font-weight: normal; color: #64748b;">unit</span></div>
            </td>
            <td>
                <div class="kpi-title">Total Terjual</div>
                <div class="kpi-val text-success">{{ number_format($totalSoldQty, 0, ',', '.') }} <span style="font-size: 7pt; font-weight: normal; color: #64748b;">unit</span></div>
            </td>
            <td>
                <div class="kpi-title">Retur / Sisa</div>
                <div class="kpi-val text-danger">{{ number_format($totalUnsoldQty, 0, ',', '.') }} <span style="font-size: 7pt; font-weight: normal; color: #64748b;">unit</span></div>
            </td>
        </tr>
    </table>

    <!-- TABEL 1: RINCIAN PEMASUKAN KAS -->
    <div class="section-title">3. Rincian Transaksi Pemasukan Kas ({{ $incomeTransactions->count() }} Data)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 12%;" class="text-left">Tanggal</th>
                <th style="width: 14%;" class="text-left">Kategori</th>
                <th style="width: 25%;" class="text-left">Deskripsi / Keterangan</th>
                <th style="width: 22%;" class="text-left">Produk Terkait</th>
                <th style="width: 23%;" class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incomeTransactions as $idx => $inc)
                <tr>
                    <td class="text-center text-muted">{{ $idx + 1 }}</td>
                    <td>{{ $inc->transaction_date ? $inc->transaction_date->format('d/m/Y') : '-' }}</td>
                    <td><strong class="text-dark">{{ $inc->category }}</strong></td>
                    <td>
                        {{ $inc->description }}
                        @if($inc->distribution)
                            <div class="text-muted" style="font-size: 6.8pt;">Tujuan: {{ $inc->distribution->destination }}{{ $inc->distribution->customer_name ? ' (' . $inc->distribution->customer_name . ')' : '' }}</div>
                        @endif
                    </td>
                    <td>{{ $inc->production?->resep?->judul_resep ?? '-' }}</td>
                    <td class="text-right font-bold text-success">
                        Rp {{ number_format($inc->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted" style="padding: 12px;">
                        Tidak ada transaksi pemasukan pada periode ini.
                    </td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PEMASUKAN AKTUAL:</td>
                <td class="text-right text-success">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- TABEL 2: RINCIAN PENGELUARAN KAS -->
    <div class="section-title">4. Rincian Transaksi Pengeluaran Kas ({{ $expenseTransactions->count() }} Data)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 12%;" class="text-left">Tanggal</th>
                <th style="width: 16%;" class="text-left">Kategori</th>
                <th style="width: 32%;" class="text-left">Nama Pengeluaran / Deskripsi</th>
                <th style="width: 20%;" class="text-left">Produk Terkait</th>
                <th style="width: 16%;" class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenseTransactions as $idx => $exp)
                <tr>
                    <td class="text-center text-muted">{{ $idx + 1 }}</td>
                    <td>{{ $exp->expense_date ? $exp->expense_date->format('d/m/Y') : '-' }}</td>
                    <td><strong class="text-dark">{{ $exp->category }}</strong></td>
                    <td>
                        {{ $exp->expense_name }}
                        @if($exp->notes)
                            <div class="text-muted" style="font-size: 6.8pt; font-style: italic;">"{{ $exp->notes }}"</div>
                        @endif
                    </td>
                    <td>{{ $exp->production?->resep?->judul_resep ?? '-' }}</td>
                    <td class="text-right font-bold text-danger">
                        Rp {{ number_format($exp->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted" style="padding: 12px;">
                        Tidak ada transaksi pengeluaran pada periode ini.
                    </td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PENGELUARAN:</td>
                <td class="text-right text-danger">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- TANDA TANGAN / PENGESAHAN -->
    <table class="signature-table">
        <tr>
            <td class="signature-box">
                Mengetahui,<br>
                Kepala Program Keahlian Kuliner
                <div class="signature-line"></div>
                <div class="font-bold" style="margin-top: 3px;">( ............................................................ )</div>
                <div class="text-muted" style="font-size: 7pt;">NIP: ....................................................</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signature-box">
                Bogor, {{ now()->translatedFormat('d F Y') }}<br>
                Guru Pembimbing / Pengampu
                <div class="signature-line"></div>
                <div class="font-bold" style="margin-top: 3px;">{{ auth()->user()?->name ?? '( ............................................................ )' }}</div>
                <div class="text-muted" style="font-size: 7pt;">Penanggung Jawab Keuangan & Produksi</div>
            </td>
        </tr>
    </table>

    <!-- FOOTER NOTE -->
    <div class="footer-note">
        Dokumen ini dihasilkan secara otomatis oleh <strong>Chefonomics Culinary Management System</strong> pada {{ now()->translatedFormat('d F Y H:i:s') }} WIB.
        Data transaksi bersumber langsung dari database riil kegiatan praktikum siswa dan distribusi produk.
    </div>

    <!-- DomPDF Script for Page Numbering -->
    <script type="text/php">
        if (isset($pdf)) {
            $text = "Halaman {PAGE_NUM} dari {PAGE_COUNT} • Chefonomics Financial Report";
            $size = 7;
            $font = $fontMetrics->getFont("DejaVu Sans", "normal");
            $width = $fontMetrics->getTextWidth($text, $font, $size);
            $x = ($pdf->get_width() - $width) / 2;
            $y = $pdf->get_height() - 22;
            $pdf->page_text($x, $y, $text, $font, $size, array(100/255, 116/255, 139/255));
        }
    </script>
</body>
</html>
