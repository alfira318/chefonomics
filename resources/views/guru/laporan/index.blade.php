@extends('layout.app')

@section('title', 'Laporan Keuangan | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMB -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Laporan Keuangan</span>
        </div>
        <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5 text-slate-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                Periode: {{ $periodLabel }}
            </span>
            <span class="text-gray-400 border-l border-gray-200 pl-4">
                Peran: <strong class="text-emerald-700 font-semibold">{{ auth()->user()?->isAdmin() ? 'Administrator' : 'Guru Pengajar' }}</strong>
            </span>
        </div>
    </div>

    <!-- 2. HEADER -->
    <div class="relative overflow-hidden bg-gradient-to-br from-white via-white to-[#EEF6F1] border border-slate-200/90 rounded-2xl p-6 shadow-card flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="absolute -right-12 -top-12 w-44 h-44 bg-emerald-500/5 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase bg-emerald-50 text-[#1E372C] border border-emerald-200/80 mb-2.5 shadow-2xs">
                <i class="fa-solid fa-file-invoice-dollar text-[10px]"></i> LAPORAN KEUANGAN OTOMATIS • GURU
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Laporan Keuangan Praktikum
            </h1>
            <p class="text-xs md:text-sm text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                Rekapitulasi otomatis produksi, distribusi, penjualan aktual, pemasukan, pengeluaran, serta laba atau rugi bersih berdasarkan transaksi database riil.
            </p>
        </div>

        <button type="button" onclick="window.print()" class="relative z-10 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-xs font-semibold rounded-xl transition flex items-center gap-2 shadow-xs cursor-pointer print:hidden">
            <i class="fa-solid fa-print text-xs text-slate-500"></i>
            <span>Cetak Laporan</span>
        </button>
    </div>

    <!-- 3. DATE RANGE FILTER PANEL -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-4 shadow-xs print:hidden">
        <form method="GET" action="{{ route('guru.laporan.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Mode Periode</label>
                <select name="filter_type" id="filter_type_select" onchange="toggleReportFilterInputs()" class="px-3 py-2 text-xs rounded-xl border border-gray-200 bg-white outline-none">
                    <option value="all" {{ $filterType === 'all' ? 'selected' : '' }}>Semua Periode</option>
                    <option value="daily" {{ $filterType === 'daily' ? 'selected' : '' }}>Harian</option>
                    <option value="monthly" {{ $filterType === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    <option value="custom" {{ $filterType === 'custom' ? 'selected' : '' }}>Rentang Kustom</option>
                </select>
            </div>

            <div id="input_daily_wrap" class="{{ $filterType === 'daily' ? '' : 'hidden' }}">
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Pilih Tanggal</label>
                <input type="date" name="date" value="{{ $date }}" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none">
            </div>

            <div id="input_monthly_wrap" class="{{ $filterType === 'monthly' ? '' : 'hidden' }}">
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Pilih Bulan</label>
                <input type="month" name="month" value="{{ $month }}" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none">
            </div>

            <div id="input_custom_wrap" class="flex items-end gap-2 {{ $filterType === 'custom' ? '' : 'hidden' }}">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="px-3 py-2 text-xs rounded-xl border border-gray-200 outline-none">
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="submit" class="px-4 py-2 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition cursor-pointer shadow-xs">
                    <i class="fa-solid fa-filter mr-1"></i> Tampilkan
                </button>
                <button type="submit" formaction="{{ route('guru.laporan.export') }}" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                    <i class="fa-solid fa-file-excel text-xs"></i>
                    <span>Export Excel</span>
                </button>
                <button type="submit" formaction="{{ route('guru.laporan.export.pdf') }}" class="px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                    <i class="fa-solid fa-file-pdf text-xs"></i>
                    <span>Export PDF</span>
                </button>
                @if($filterType !== 'all')
                    <a href="{{ route('guru.laporan.index') }}" class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- 4. RINGKASAN STOK PRODUKSI & PENYALURAN (4 CARDS - MODERN MULTI-DIMENSIONAL ELEVATION) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Produksi -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-slate-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-slate-600 to-slate-800"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                    TOTAL PRODUKSI
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-slate-700 to-slate-900 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(51,65,85,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-kitchen-set text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums flex items-baseline gap-1.5">
                    {{ number_format($totalProductionQty, 0, ',', '.') }}
                    <span class="text-xs font-semibold text-slate-400">unit</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-boxes-stacked text-slate-500 text-[10px]"></i>
                    <span>Hasil praktikum siswa</span>
                </p>
            </div>
        </div>

        <!-- Card 2: Didistribusikan -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-sky-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-sky-500 via-blue-500 to-sky-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                    DIDISTRIBUSIKAN
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(14,165,233,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-truck-fast text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-sky-700 tracking-tight tabular-nums flex items-baseline gap-1.5">
                    {{ number_format($totalDistributedQty, 0, ',', '.') }}
                    <span class="text-xs font-semibold text-slate-400">unit</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-right-arrow-left text-sky-600 text-[10px]"></i>
                    <span>Telah disalurkan ke mitra</span>
                </p>
            </div>
        </div>

        <!-- Card 3: Total Terjual -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    TOTAL TERJUAL
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(5,150,105,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-bag-shopping text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-emerald-700 tracking-tight tabular-nums flex items-baseline gap-1.5">
                    {{ number_format($totalSoldQty, 0, ',', '.') }}
                    <span class="text-xs font-semibold text-slate-400">unit</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-regular fa-circle-check text-emerald-600 text-[11px]"></i>
                    <span>Telah dibeli konsumen</span>
                </p>
            </div>
        </div>

        <!-- Card 4: Retur / Sisa -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-rose-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-rose-500 via-pink-500 to-rose-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    RETUR / SISA
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-500 to-pink-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(225,29,72,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-rotate-left text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-rose-600 tracking-tight tabular-nums flex items-baseline gap-1.5">
                    {{ number_format($totalUnsoldQty, 0, ',', '.') }}
                    <span class="text-xs font-semibold text-slate-400">unit</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-box-open text-rose-500 text-[10px]"></i>
                    <span>Produk ditarik / tidak laku</span>
                </p>
            </div>
        </div>
    </div>

    <!-- 5. RINGKASAN KEUANGAN UTAMA (3 CARDS - MODERN MULTI-DIMENSIONAL ELEVATION) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Pemasukan Aktual -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    TOTAL PEMASUKAN AKTUAL
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(5,150,105,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-arrow-trend-up text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-2xl sm:text-3xl font-black text-emerald-700 tracking-tight tabular-nums flex items-baseline gap-1">
                    <span class="text-sm font-bold text-emerald-600">Rp</span>
                    <span>{{ number_format($totalIncome, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 leading-relaxed">
                    Hanya menghitung kas nyata tercatat.
                    @if($totalExpectedSales > 0)
                        <span class="block text-[11px] text-slate-400 mt-0.5">(Target penjualan: Rp {{ number_format($totalExpectedSales, 0, ',', '.') }})</span>
                    @endif
                </p>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-rose-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-rose-500 via-pink-500 to-rose-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    TOTAL PENGELUARAN
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-500 to-pink-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(225,29,72,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-arrow-trend-down text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-2xl sm:text-3xl font-black text-rose-600 tracking-tight tabular-nums flex items-baseline gap-1">
                    <span class="text-sm font-bold text-rose-500">Rp</span>
                    <span>{{ number_format($totalExpenses, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 leading-relaxed">
                    Akumulasi biaya bahan, kemasan & operasional.
                </p>
            </div>
        </div>

        <!-- Laba/Rugi Bersih -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 {{ $netProfitLoss >= 0 ? 'bg-emerald-500/10' : 'bg-rose-500/10' }} rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r {{ $netProfitLoss >= 0 ? 'from-[#1E372C] via-emerald-500 to-[#1E372C]' : 'from-rose-600 via-rose-500 to-rose-700' }}"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full {{ $netProfitLoss >= 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ $netProfitLoss >= 0 ? 'LABA BERSIH (PROFIT)' : 'RUGI BERSIH (LOSS)' }}
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $netProfitLoss >= 0 ? 'from-[#1E372C] to-[#2E5544]' : 'from-rose-600 to-rose-700' }} text-white flex items-center justify-center shadow-[0_4px_12px_rgba(30,55,44,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-scale-balanced text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-2xl sm:text-3xl font-black {{ $netProfitLoss >= 0 ? 'text-[#1E372C]' : 'text-rose-600' }} tracking-tight tabular-nums flex items-baseline gap-1">
                    <span class="text-sm font-bold {{ $netProfitLoss >= 0 ? 'text-emerald-700' : 'text-rose-500' }}">Rp</span>
                    <span>{{ number_format($netProfitLoss, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 leading-relaxed">
                    Total Pemasukan Aktual - Total Pengeluaran
                </p>
            </div>
        </div>
    </div>

    <!-- 6. VISUALISASI GRAFIK KEUANGAN (CHART.JS INTERACTIVE) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Chart A: Perbandingan Pemasukan vs Pengeluaran (Bar Chart + Net Profit Summary) -->
        <div class="lg:col-span-5 relative overflow-hidden bg-white/95 backdrop-blur-sm border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-[0_4px_24px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] flex flex-col justify-between space-y-4">
            <div class="absolute -right-16 -top-16 w-36 h-36 bg-emerald-500/5 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-emerald-500 via-[#1E372C] to-emerald-500"></div>

            <!-- Header -->
            <div class="flex items-start justify-between gap-3 relative z-10">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        KOMPARASI ARUS KAS
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">Pemasukan vs Pengeluaran</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan total kas masuk dan kas keluar pada periode aktif.</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-100/70 text-[#1E372C] flex items-center justify-center font-bold text-xs ring-1 ring-emerald-200/70 shrink-0">
                    <i class="fa-solid fa-chart-column text-xs"></i>
                </div>
            </div>

            <!-- Canvas Container -->
            <div class="relative z-10 h-56 sm:h-64 flex items-center justify-center">
                <canvas id="incomeExpenseBarChart"></canvas>
            </div>

            <!-- Net Profit Summary Box -->
            <div class="relative z-10 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                <div class="p-3 bg-slate-50/80 border border-slate-200/70 rounded-xl">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Status Margin</span>
                    <div class="text-xs font-extrabold {{ $netProfitLoss >= 0 ? 'text-emerald-700' : 'text-rose-600' }} mt-0.5 flex items-center gap-1">
                        <i class="fa-solid {{ $netProfitLoss >= 0 ? 'fa-arrow-trend-up text-emerald-600' : 'fa-arrow-trend-down text-rose-500' }}"></i>
                        <span>{{ $netProfitLoss >= 0 ? 'Surplus (Laba)' : 'Defisit (Rugi)' }}</span>
                    </div>
                </div>
                <div class="p-3 bg-slate-50/80 border border-slate-200/70 rounded-xl text-right">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Laba / Rugi Bersih</span>
                    <div class="text-xs sm:text-sm font-black {{ $netProfitLoss >= 0 ? 'text-emerald-700' : 'text-rose-600' }} mt-0.5 tabular-nums">
                        Rp {{ number_format($netProfitLoss, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart B: Tren Arus Kas Berkala (Line Chart over time) -->
        <div class="lg:col-span-7 relative overflow-hidden bg-white/95 backdrop-blur-sm border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-[0_4px_24px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] flex flex-col justify-between space-y-4">
            <div class="absolute -right-16 -top-16 w-36 h-36 bg-sky-500/5 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sky-500 via-[#1E372C] to-emerald-500"></div>

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 relative z-10">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                        TREN ARUS KAS
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">Tren Pemasukan & Pengeluaran Berkala</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        @if($filterType === 'daily')
                            Dinamika arus kas 7 hari terakhir hingga {{ Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}.
                        @elseif($filterType === 'monthly')
                            Perkembangan arus kas harian selama bulan {{ Carbon\Carbon::parse($month . '-01')->translatedFormat('F Y') }}.
                        @elseif($filterType === 'custom')
                            Dinamika arus kas dari {{ Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ Carbon\Carbon::parse($endDate)->format('d/m/Y') }}.
                        @else
                            Pergerakan transaksi keuangan pada seluruh riwayat kegiatan praktikum.
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/70">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span> Pemasukan
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200/70">
                        <span class="w-2 h-2 rounded-full bg-rose-500 inline-block"></span> Pengeluaran
                    </span>
                </div>
            </div>

            <!-- Canvas Container -->
            <div class="relative z-10 h-56 sm:h-64 flex items-center justify-center">
                <canvas id="financialTrendLineChart"></canvas>
            </div>

            <!-- Footer Meta Info -->
            <div class="relative z-10 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <span class="flex items-center gap-1.5">
                    <i class="fa-regular fa-clock text-slate-400"></i>
                    <span>Diperbarui otomatis dari database</span>
                </span>
                <span class="font-medium text-slate-500">
                    Periode: {{ $periodLabel }}
                </span>
            </div>
        </div>

    </div>

    <!-- 7. BREAKDOWN ANALYTICS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Rincian Pemasukan per Tujuan Distribusi -->
        <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50/60">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Pemasukan per Tujuan Distribusi</h2>
            </div>
            <div class="p-4">
                @if($incomeByDestination->count() > 0)
                    <div class="space-y-3">
                        @foreach($incomeByDestination as $item)
                            @php
                                $pct = $totalIncome > 0 ? round(($item->total_amount / $totalIncome) * 100, 1) : 0;
                                $stockInfo = $stockByDestination->get($item->destination_label);
                            @endphp
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-xs">
                                    <div>
                                        <span class="font-bold text-slate-800">{{ $item->destination_label }}</span>
                                        <span class="text-[10px] text-gray-400 ml-1">({{ $item->tx_count }} transaksi)</span>
                                        @if($stockInfo)
                                            <span class="block text-[10px] text-gray-400">Distribusi: {{ $stockInfo->distributed_qty }} • Terjual: {{ $stockInfo->sold_qty }} • Retur: {{ $stockInfo->returned_qty }}</span>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <span class="font-bold text-[#1E372C] block">Rp {{ number_format($item->total_amount, 0, ',', '.') }}</span>
                                        <span class="text-[10px] text-gray-400">{{ $pct }}%</span>
                                    </div>
                                </div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-[#1E372C] rounded-full" style="width: {{ min(100, $pct) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-400 text-center py-6">Belum ada pemasukan tercatat pada periode ini.</p>
                @endif
            </div>
        </div>

        <!-- Rincian Pengeluaran per Kategori -->
        <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50/60">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Pengeluaran per Kategori</h2>
            </div>
            <div class="p-4">
                @if($expenseByCategory->count() > 0)
                    <div class="space-y-3">
                        @foreach($expenseByCategory as $cat)
                            @php
                                $pct = $totalExpenses > 0 ? round(($cat->total_amount / $totalExpenses) * 100, 1) : 0;
                            @endphp
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-xs">
                                    <div>
                                        <span class="font-bold text-slate-800">{{ $cat->category }}</span>
                                        <span class="text-[10px] text-gray-400 ml-1">({{ $cat->tx_count }} transaksi)</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="font-bold text-rose-600 block">Rp {{ number_format($cat->total_amount, 0, ',', '.') }}</span>
                                        <span class="text-[10px] text-gray-400">{{ $pct }}%</span>
                                    </div>
                                </div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-rose-500 rounded-full" style="width: {{ min(100, $pct) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-400 text-center py-6">Belum ada pengeluaran tercatat pada periode ini.</p>
                @endif
            </div>
        </div>

    </div>

    <!-- 7. PERFORMA PENJUALAN PER PRODUK -->
    <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50/60">
            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Performa Penjualan per Produk</h2>
        </div>
        @if($productPerformance->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Nama Produk / Resep</th>
                            <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Diproduksi</th>
                            <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Didistribusikan</th>
                            <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Terjual</th>
                            <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Retur / Sisa</th>
                            <th class="text-right px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Pendapatan Aktual</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($productPerformance as $row)
                            <tr class="hover:bg-gray-50/40">
                                <td class="px-4 py-3">
                                    <span class="font-bold text-slate-900 block">{{ $row['judul_resep'] }}</span>
                                    <span class="text-[10px] text-gray-400">{{ $row['kategori'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-center font-semibold text-slate-700">{{ $row['produced_qty'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-blue-700">{{ $row['distributed_qty'] }}</td>
                                <td class="px-4 py-3 text-center font-bold text-emerald-700">{{ $row['sold_qty'] }}</td>
                                <td class="px-4 py-3 text-center font-semibold text-rose-600">{{ $row['unsold_qty'] }}</td>
                                <td class="px-4 py-3 text-right font-extrabold text-[#1E372C]">Rp {{ number_format($row['actual_income'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-xs text-gray-400">Belum ada data produk untuk periode ini.</div>
        @endif
    </div>

    <!-- 8. RINGKASAN HARIAN ARUS KAS -->
    <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50/60">
            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Ringkasan Arus Kas per Tanggal</h2>
        </div>
        @if($dateSummary->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Tanggal</th>
                            <th class="text-right px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Pemasukan</th>
                            <th class="text-right px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Pengeluaran</th>
                            <th class="text-right px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Arus Kas Bersih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($dateSummary as $day)
                            <tr class="hover:bg-gray-50/40">
                                <td class="px-4 py-3 font-medium text-slate-800">{{ \Carbon\Carbon::parse($day['date'])->translatedFormat('l, d M Y') }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-emerald-700">+ Rp {{ number_format($day['income'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-rose-600">- Rp {{ number_format($day['expense'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-bold {{ $day['net'] >= 0 ? 'text-[#1E372C]' : 'text-rose-600' }}">Rp {{ number_format($day['net'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-xs text-gray-400">Belum ada transaksi keuangan tercatat pada periode ini.</div>
        @endif
    </div>

    <!-- 9. RIWAYAT TRANSAKSI PEMASUKAN & PENGELUARAN -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Riwayat Pemasukan -->
        <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 bg-emerald-50/40 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-circle-arrow-down text-emerald-600"></i>
                    <span>Riwayat Transaksi Pemasukan</span>
                </h2>
                <span class="text-xs font-bold text-emerald-700">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
            </div>
            @if($incomeTransactions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-gray-50/60 border-b border-gray-200">
                                <th class="text-left px-4 py-2.5 font-bold text-gray-500 uppercase text-[10px]">Tanggal</th>
                                <th class="text-left px-4 py-2.5 font-bold text-gray-500 uppercase text-[10px]">Kategori & Deskripsi</th>
                                <th class="text-right px-4 py-2.5 font-bold text-gray-500 uppercase text-[10px]">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($incomeTransactions as $inc)
                                <tr class="hover:bg-gray-50/40">
                                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $inc->transaction_date?->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="font-bold text-slate-800 block">{{ $inc->category }}</span>
                                        <span class="text-[11px] text-gray-500 block">{{ $inc->description }}</span>
                                        @if($inc->production?->resep || $inc->distribution)
                                            <span class="text-[10px] text-gray-400 block mt-0.5">
                                                {{ $inc->production?->resep?->judul_resep ?? '' }}
                                                @if($inc->distribution) • {{ $inc->distribution->destination }} @endif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold text-emerald-700 whitespace-nowrap">
                                        + Rp {{ number_format($inc->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($incomeTransactions->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100">{{ $incomeTransactions->links('vendor.pagination.chefonomics') }}</div>
                @endif
            @else
                <div class="p-8 text-center text-xs text-gray-400">Belum ada riwayat transaksi pemasukan pada periode ini.</div>
            @endif
        </div>

        <!-- Riwayat Pengeluaran -->
        <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 bg-rose-50/40 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-circle-arrow-up text-rose-600"></i>
                    <span>Riwayat Transaksi Pengeluaran</span>
                </h2>
                <span class="text-xs font-bold text-rose-600">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</span>
            </div>
            @if($expenseTransactions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-gray-50/60 border-b border-gray-200">
                                <th class="text-left px-4 py-2.5 font-bold text-gray-500 uppercase text-[10px]">Tanggal</th>
                                <th class="text-left px-4 py-2.5 font-bold text-gray-500 uppercase text-[10px]">Kategori & Deskripsi</th>
                                <th class="text-right px-4 py-2.5 font-bold text-gray-500 uppercase text-[10px]">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($expenseTransactions as $exp)
                                <tr class="hover:bg-gray-50/40">
                                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $exp->expense_date?->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="font-bold text-slate-800 block">{{ $exp->category }}</span>
                                        <span class="text-[11px] text-gray-500 block">{{ $exp->expense_name }}</span>
                                        @if($exp->production?->resep)
                                            <span class="text-[10px] text-gray-400 block mt-0.5">{{ $exp->production->resep->judul_resep }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold text-rose-600 whitespace-nowrap">
                                        - Rp {{ number_format($exp->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($expenseTransactions->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100">{{ $expenseTransactions->links('vendor.pagination.chefonomics') }}</div>
                @endif
            @else
                <div class="p-8 text-center text-xs text-gray-400">Belum ada riwayat transaksi pengeluaran pada periode ini.</div>
            @endif
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function toggleReportFilterInputs() {
        const type = document.getElementById('filter_type_select')?.value || 'all';
        document.getElementById('input_daily_wrap')?.classList.toggle('hidden', type !== 'daily');
        document.getElementById('input_monthly_wrap')?.classList.toggle('hidden', type !== 'monthly');
        document.getElementById('input_custom_wrap')?.classList.toggle('hidden', type !== 'custom');
    }

    // ==========================================
    // CHART.JS FINANCIAL REPORTS VISUALIZATION
    // ==========================================
    (function () {
        const chartComparisonData = @json($chartComparison);
        const chartTrendData = @json($chartTrend);

        let barChartInstance = null;
        let lineChartInstance = null;

        function formatRupiah(value) {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        }

        function renderFinancialCharts() {
            if (typeof window.Chart === 'undefined') {
                return;
            }

            // Global Chart.js styling
            Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, -apple-system, sans-serif';
            Chart.defaults.color = '#64748b';

            // 1. BAR CHART: Pemasukan vs Pengeluaran
            const barCtx = document.getElementById('incomeExpenseBarChart');
            if (barCtx) {
                if (barChartInstance) {
                    barChartInstance.destroy();
                }

                const incomeVal = Number(chartComparisonData.income || 0);
                const expenseVal = Number(chartComparisonData.expenses || 0);

                barChartInstance = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Pemasukan Kas', 'Pengeluaran'],
                        datasets: [{
                            label: 'Nominal Transaksi (Rp)',
                            data: [incomeVal, expenseVal],
                            backgroundColor: [
                                'rgba(16, 185, 129, 0.85)', // Emerald
                                'rgba(244, 63, 94, 0.85)'   // Rose
                            ],
                            borderColor: [
                                '#059669',
                                '#e11d48'
                            ],
                            borderWidth: 1.5,
                            borderRadius: 10,
                            borderSkipped: false,
                            maxBarThickness: 52,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 750,
                            easing: 'easeOutQuart'
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(15, 23, 42, 0.92)',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyFont: { size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                                displayColors: false,
                                callbacks: {
                                    label: function (ctx) {
                                        return ctx.label + ': ' + formatRupiah(ctx.parsed.y);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: { weight: '600', size: 11 },
                                    color: '#334155'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(226, 232, 240, 0.7)',
                                    drawBorder: false
                                },
                                ticks: {
                                    font: { size: 10 },
                                    callback: function (val) {
                                        if (val >= 1000000) {
                                            return 'Rp ' + (val / 1000000).toLocaleString('id-ID') + ' jt';
                                        } else if (val >= 1000) {
                                            return 'Rp ' + (val / 1000).toLocaleString('id-ID') + ' rb';
                                        }
                                        return 'Rp ' + val;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 2. LINE CHART: Tren Arus Kas Berkala
            const lineCtx = document.getElementById('financialTrendLineChart');
            if (lineCtx) {
                if (lineChartInstance) {
                    lineChartInstance.destroy();
                }

                const labels = chartTrendData.labels && chartTrendData.labels.length > 0
                    ? chartTrendData.labels
                    : ['Tidak Ada Periode'];
                const incomeSeries = chartTrendData.income || [0];
                const expenseSeries = chartTrendData.expenses || [0];

                lineChartInstance = new Chart(lineCtx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Pemasukan',
                                data: incomeSeries,
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.12)',
                                borderWidth: 2.5,
                                pointBackgroundColor: '#10b981',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 3.5,
                                pointHoverRadius: 6,
                                fill: true,
                                tension: 0.35,
                            },
                            {
                                label: 'Pengeluaran',
                                data: expenseSeries,
                                borderColor: '#f43f5e',
                                backgroundColor: 'rgba(244, 63, 94, 0.08)',
                                borderWidth: 2.5,
                                pointBackgroundColor: '#f43f5e',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 3.5,
                                pointHoverRadius: 6,
                                fill: true,
                                tension: 0.35,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        animation: {
                            duration: 750,
                            easing: 'easeOutQuart'
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(15, 23, 42, 0.92)',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyFont: { size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: function (ctx) {
                                        return ctx.dataset.label + ': ' + formatRupiah(ctx.parsed.y);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: { size: 10 },
                                    maxRotation: 45,
                                    minRotation: 0,
                                    autoSkip: true,
                                    maxTicksLimit: 12
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(226, 232, 240, 0.7)',
                                    drawBorder: false
                                },
                                ticks: {
                                    font: { size: 10 },
                                    callback: function (val) {
                                        if (val >= 1000000) {
                                            return 'Rp ' + (val / 1000000).toLocaleString('id-ID') + ' jt';
                                        } else if (val >= 1000) {
                                            return 'Rp ' + (val / 1000).toLocaleString('id-ID') + ' rb';
                                        }
                                        return 'Rp ' + val;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }

        function bootCharts() {
            if (typeof window.Chart !== 'undefined') {
                renderFinancialCharts();
            } else {
                let attempts = 0;
                const checker = setInterval(function () {
                    attempts++;
                    if (typeof window.Chart !== 'undefined') {
                        clearInterval(checker);
                        renderFinancialCharts();
                    } else if (attempts > 30) {
                        clearInterval(checker);
                        const fallbackScript = document.createElement('script');
                        fallbackScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                        fallbackScript.onload = renderFinancialCharts;
                        document.head.appendChild(fallbackScript);
                    }
                }, 50);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bootCharts);
        } else {
            bootCharts();
        }
    })();
</script>
@endpush
