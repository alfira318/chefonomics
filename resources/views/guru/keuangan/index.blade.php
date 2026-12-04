@extends('layout.app')

@section('title', 'Pemasukan & Pengeluaran | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMB -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Pemasukan & Pengeluaran</span>
        </div>
        <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5 text-slate-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                Buku Kas Operasional Praktikum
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
                <i class="fa-solid fa-wallet text-[10px]"></i> MANAJEMEN KAS • GURU
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pemasukan & Pengeluaran
            </h1>
            <p class="text-xs md:text-sm text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                Catat pemasukan dari penjualan maupun pemasukan lain serta seluruh biaya pengeluaran bahan baku, kemasan, transportasi, dan operasional praktikum.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 relative z-10">
            <button type="button" onclick="openIncomeModal()" class="px-4 py-2.5 bg-gradient-to-b from-[#234134] to-[#172C23] hover:from-[#1A3328] hover:to-[#11221B] text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Catat Pemasukan</span>
            </button>
            <button type="button" onclick="openExpenseModal()" class="px-4 py-2.5 bg-gradient-to-b from-rose-500 to-rose-600 hover:from-rose-600 hover:to-rose-700 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-[0_2px_6px_rgba(225,29,72,0.28),inset_0_1px_0_rgba(255,255,255,0.2)] cursor-pointer">
                <i class="fa-solid fa-minus text-xs"></i>
                <span>Catat Pengeluaran</span>
            </button>
        </div>
    </div>

    @if (isset($errors) && $errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs space-y-1 shadow-xs">
            <div class="font-bold flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Periksa input Anda:</div>
            <ul class="list-disc pl-5 space-y-0.5 text-[11px]">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <!-- 3. STATS CARDS (MODERN MULTI-DIMENSIONAL ELEVATION) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Card 1: Total Pemasukan -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    TOTAL PEMASUKAN
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(5,150,105,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-arrow-trend-up text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-2xl sm:text-3xl font-black text-emerald-700 tracking-tight tabular-nums flex items-baseline gap-1">
                    <span class="text-sm font-bold text-emerald-600">Rp</span>
                    <span>{{ number_format($filteredTotalIncome, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-regular fa-circle-check text-emerald-600 text-[11px]"></i>
                    <span>Pemasukan sesuai filter aktif</span>
                </p>
            </div>
        </div>

        <!-- Card 2: Total Pengeluaran -->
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
                    <span>{{ number_format($filteredTotalExpense, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-receipt text-rose-500 text-[10px]"></i>
                    <span>Pengeluaran sesuai filter aktif</span>
                </p>
            </div>
        </div>

        <!-- Card 3: Keuntungan -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 {{ $filteredNetBalance >= 0 ? 'bg-emerald-500/10' : 'bg-rose-500/10' }} rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r {{ $filteredNetBalance >= 0 ? 'from-[#1E372C] via-emerald-500 to-[#1E372C]' : 'from-rose-600 via-rose-500 to-rose-700' }}"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full {{ $filteredNetBalance >= 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    KEUNTUNGAN
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $filteredNetBalance >= 0 ? 'from-[#1E372C] to-[#2E5544]' : 'from-rose-600 to-rose-700' }} text-white flex items-center justify-center shadow-[0_4px_12px_rgba(30,55,44,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-scale-balanced text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-2xl sm:text-3xl font-black {{ $filteredNetBalance >= 0 ? 'text-[#1E372C]' : 'text-rose-600' }} tracking-tight tabular-nums flex items-baseline gap-1">
                    <span class="text-sm font-bold {{ $filteredNetBalance >= 0 ? 'text-emerald-700' : 'text-rose-500' }}">Rp</span>
                    <span>{{ number_format($filteredNetBalance, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-calculator {{ $filteredNetBalance >= 0 ? 'text-emerald-600' : 'text-rose-500' }} text-[10px]"></i>
                    <span>Pemasukan - Pengeluaran</span>
                </p>
            </div>
        </div>
    </div>

    <!-- 4. FILTER & TAB SWITCHER -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-4 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center gap-2 border-b border-gray-100 pb-3">
            <a href="{{ route('guru.keuangan.index', array_merge(request()->except('tab'), ['tab' => 'all'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $tab === 'all' ? 'bg-[#1E372C] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Semua Transaksi
            </a>
            <a href="{{ route('guru.keuangan.index', array_merge(request()->except('tab'), ['tab' => 'income'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $tab === 'income' ? 'bg-emerald-700 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Riwayat Pemasukan ({{ $incomes->total() }})
            </a>
            <a href="{{ route('guru.keuangan.index', array_merge(request()->except('tab'), ['tab' => 'expense'])) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $tab === 'expense' ? 'bg-rose-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Riwayat Pengeluaran ({{ $expenses->total() }})
            </a>
        </div>

        <form method="GET" action="{{ route('guru.keuangan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="lg:col-span-5 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari deskripsi, kategori, resep, atau catatan..." class="w-full pl-9 pr-3 py-2.5 text-xs border border-gray-200 rounded-xl focus:ring-1 focus:ring-[#1E372C] outline-none">
            </div>
            <div class="lg:col-span-3">
                <input type="date" name="start_date" value="{{ request('start_date') }}" title="Tanggal Mulai" class="w-full px-3 py-2.5 text-xs border border-gray-200 rounded-xl outline-none">
            </div>
            <div class="lg:col-span-3">
                <input type="date" name="end_date" value="{{ request('end_date') }}" title="Tanggal Akhir" class="w-full px-3 py-2.5 text-xs border border-gray-200 rounded-xl outline-none">
            </div>
            <div class="lg:col-span-1 flex gap-1.5">
                <button type="submit" class="flex-1 px-3 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition cursor-pointer"><i class="fa-solid fa-filter"></i></button>
                @if(request()->anyFilled(['search', 'start_date', 'end_date']))
                    <a href="{{ route('guru.keuangan.index', ['tab' => $tab]) }}" class="px-3 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition flex items-center"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- 5. TABEL PEMASUKAN -->
    @if($tab === 'all' || $tab === 'income')
        <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 bg-emerald-50/40 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-circle-arrow-down text-emerald-600"></i>
                    <span>Daftar Pemasukan Kas</span>
                </h2>
                <span class="text-xs font-bold text-emerald-700">Rp {{ number_format($filteredTotalIncome, 0, ',', '.') }}</span>
            </div>

            @if($incomes->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-gray-50/70 border-b border-gray-200">
                                <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Tanggal</th>
                                <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Kategori</th>
                                <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Produk / Distribusi</th>
                                <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Deskripsi & Catatan</th>
                                <th class="text-right px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Nominal</th>
                                <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($incomes as $income)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-4 py-3.5 text-gray-600 whitespace-nowrap">{{ $income->transaction_date?->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                                            {{ $income->category }}
                                        </span>
                                        @if($income->distribution_sale_id)
                                            <span class="block text-[9px] text-gray-400 mt-0.5"><i class="fa-solid fa-link mr-0.5"></i>Sinkron Penjualan #{{ $income->distribution_sale_id }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if($income->production?->resep)
                                            <span class="font-semibold text-slate-800 block">{{ $income->production->resep->judul_resep }}</span>
                                            <span class="text-[10px] text-gray-400">{{ $income->distribution?->destination ?? 'Produksi Siswa' }}</span>
                                        @else
                                            <span class="text-gray-400 italic">Umum</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="font-medium text-slate-800 block">{{ $income->description }}</span>
                                        @if($income->notes)
                                            <span class="text-[10px] text-gray-400 block">{{ $income->notes }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-bold text-emerald-700 whitespace-nowrap">
                                        + Rp {{ number_format($income->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        @if($income->distribution_sale_id)
                                            <span class="text-[10px] text-gray-400" title="Kelola melalui halaman Distribusi Produk"><i class="fa-solid fa-lock"></i></span>
                                        @else
                                            <form action="{{ route('guru.keuangan.income.destroy', $income->id) }}" method="POST" onsubmit="return confirm('Hapus catatan pemasukan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($incomes->hasPages())
                    <div class="px-5 py-3 border-t border-gray-100">{{ $incomes->links('vendor.pagination.chefonomics') }}</div>
                @endif
            @else
                <div class="p-8 text-center text-xs text-gray-400">Belum ada data pemasukan sesuai filter.</div>
            @endif
        </div>
    @endif

    <!-- 6. TABEL PENGELUARAN -->
    @if($tab === 'all' || $tab === 'expense')
        <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 bg-rose-50/40 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-circle-arrow-up text-rose-600"></i>
                    <span>Daftar Pengeluaran & Biaya</span>
                </h2>
                <span class="text-xs font-bold text-rose-600">Rp {{ number_format($filteredTotalExpense, 0, ',', '.') }}</span>
            </div>

            @if($expenses->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-gray-50/70 border-b border-gray-200">
                                <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Tanggal</th>
                                <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Kategori Biaya</th>
                                <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Produksi Terkait</th>
                                <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Deskripsi & Catatan</th>
                                <th class="text-right px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Nominal</th>
                                <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase text-[10px]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($expenses as $expense)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-4 py-3.5 text-gray-600 whitespace-nowrap">{{ $expense->expense_date?->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-bold">
                                            {{ $expense->category }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if($expense->production?->resep)
                                            <span class="font-semibold text-slate-800 block">{{ $expense->production->resep->judul_resep }}</span>
                                            <span class="text-[10px] text-gray-400">{{ $expense->production->user?->name ?? '-' }}</span>
                                        @else
                                            <span class="text-gray-400 italic">Biaya Umum</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="font-medium text-slate-800 block">{{ $expense->expense_name }}</span>
                                        @if($expense->notes)
                                            <span class="text-[10px] text-gray-400 block">{{ $expense->notes }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-bold text-rose-600 whitespace-nowrap">
                                        - Rp {{ number_format($expense->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <form action="{{ route('guru.keuangan.expense.destroy', $expense->id) }}" method="POST" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($expenses->hasPages())
                    <div class="px-5 py-3 border-t border-gray-100">{{ $expenses->links('vendor.pagination.chefonomics') }}</div>
                @endif
            @else
                <div class="p-8 text-center text-xs text-gray-400">Belum ada data pengeluaran sesuai filter.</div>
            @endif
        </div>
    @endif

</div>

<!-- MODAL: CATAT PEMASUKAN -->
<div id="incomeModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 max-h-[92vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-sm text-slate-900">Catat Pemasukan Kas</h3>
                <p class="text-[11px] text-gray-500">Pemasukan penjualan produk otomatis tercatat saat Anda mencatat penjualan di halaman Distribusi.</p>
            </div>
            <button type="button" onclick="closeIncomeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 cursor-pointer"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>
        <form action="{{ route('guru.keuangan.income.store') }}" method="POST" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <input type="hidden" name="_form_type" value="income">
            @php $isIncomeOld = old('_form_type') === 'income'; @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi <span class="text-red-500">*</span></label>
                    <input type="date" name="transaction_date" required value="{{ $isIncomeOld ? old('transaction_date', now()->toDateString()) : now()->toDateString() }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isIncomeOld && $errors->has('transaction_date') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} outline-none">
                    @if($isIncomeOld) @error('transaction_date') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Pemasukan <span class="text-red-500">*</span></label>
                    <select name="category" required class="w-full px-3 py-2 text-xs rounded-xl border {{ $isIncomeOld && $errors->has('category') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} outline-none">
                        @foreach($incomeCategories as $cat)
                            <option value="{{ $cat }}" {{ $isIncomeOld && old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @if($isIncomeOld) @error('category') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Terkait Produksi (Opsional)</label>
                    <select name="production_id" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isIncomeOld && $errors->has('production_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} outline-none">
                        <option value="">-- Tidak Terkait Produksi Spesifik --</option>
                        @foreach($productions as $prod)
                            <option value="{{ $prod->id }}" {{ $isIncomeOld && old('production_id') == $prod->id ? 'selected' : '' }}>{{ $prod->resep?->judul_resep ?? 'Produk' }} ({{ $prod->user?->name }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Terkait Distribusi (Opsional)</label>
                    <select name="distribution_id" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isIncomeOld && $errors->has('distribution_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} outline-none">
                        <option value="">-- Tidak Terkait Distribusi --</option>
                        @foreach($distributions as $dist)
                            <option value="{{ $dist->id }}" {{ $isIncomeOld && old('distribution_id') == $dist->id ? 'selected' : '' }}>{{ $dist->production?->resep?->judul_resep }} → {{ $dist->destination }} ({{ $dist->quantity }} unit)</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Pemasukan <span class="text-red-500">*</span></label>
                <input type="text" name="description" required maxlength="255" value="{{ $isIncomeOld ? old('description') : '' }}" placeholder="Contoh: Dana kas bazar kuliner / hasil titip jual tambahan" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isIncomeOld && $errors->has('description') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} outline-none">
                @if($isIncomeOld) @error('description') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Pemasukan (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="amount" required min="1" step="100" value="{{ $isIncomeOld ? old('amount') : '' }}" placeholder="0" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isIncomeOld && $errors->has('amount') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} font-bold text-emerald-700 outline-none">
                @if($isIncomeOld) @error('amount') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                <textarea name="notes" rows="2" maxlength="1000" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isIncomeOld && $errors->has('notes') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} outline-none">{{ $isIncomeOld ? old('notes') : '' }}</textarea>
                @if($isIncomeOld) @error('notes') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeIncomeModal()" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-[#1E372C] hover:bg-[#15271F] rounded-xl cursor-pointer">Simpan Pemasukan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: CATAT PENGELUARAN -->
<div id="expenseModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 max-h-[92vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-sm text-slate-900">Catat Pengeluaran & Biaya</h3>
                <p class="text-[11px] text-gray-500">Catat biaya bahan, kemasan, transportasi, dan operasional lainnya.</p>
            </div>
            <button type="button" onclick="closeExpenseModal()" class="text-gray-400 hover:text-gray-600 p-1.5 cursor-pointer"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>
        <form action="{{ route('guru.keuangan.expense.store') }}" method="POST" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <input type="hidden" name="_form_type" value="expense">
            @php $isExpenseOld = old('_form_type') === 'expense'; @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pengeluaran <span class="text-red-500">*</span></label>
                    <input type="date" name="expense_date" required value="{{ $isExpenseOld ? old('expense_date', now()->toDateString()) : now()->toDateString() }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isExpenseOld && $errors->has('expense_date') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} outline-none">
                    @if($isExpenseOld) @error('expense_date') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Pengeluaran <span class="text-red-500">*</span></label>
                    <select name="category" required class="w-full px-3 py-2 text-xs rounded-xl border {{ $isExpenseOld && $errors->has('category') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} outline-none">
                        @foreach($expenseCategories as $cat)
                            <option value="{{ $cat }}" {{ $isExpenseOld && old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @if($isExpenseOld) @error('category') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Terkait Produksi Siswa (Opsional)</label>
                <select name="production_id" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isExpenseOld && $errors->has('production_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} outline-none">
                    <option value="">-- Biaya Operasional Umum --</option>
                    @foreach($productions as $prod)
                        <option value="{{ $prod->id }}" {{ $isExpenseOld && old('production_id') == $prod->id ? 'selected' : '' }}>{{ $prod->resep?->judul_resep ?? 'Produk' }} — {{ $prod->user?->name }} ({{ $prod->production_date?->format('d/m/Y') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Pengeluaran <span class="text-red-500">*</span></label>
                <input type="text" name="expense_name" required maxlength="100" value="{{ $isExpenseOld ? old('expense_name') : '' }}" placeholder="Contoh: Pembelian kotak kemasan mika / Ongkos kirim" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isExpenseOld && $errors->has('expense_name') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} outline-none">
                @if($isExpenseOld) @error('expense_name') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Pengeluaran (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="amount" required min="1" step="100" value="{{ $isExpenseOld ? old('amount') : '' }}" placeholder="0" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isExpenseOld && $errors->has('amount') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} font-bold text-rose-600 outline-none">
                @if($isExpenseOld) @error('amount') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                <textarea name="notes" rows="2" maxlength="1000" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isExpenseOld && $errors->has('notes') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} outline-none">{{ $isExpenseOld ? old('notes') : '' }}</textarea>
                @if($isExpenseOld) @error('notes') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeExpenseModal()" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl cursor-pointer">Simpan Pengeluaran</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openIncomeModal() { document.getElementById('incomeModal')?.classList.remove('hidden'); }
    function closeIncomeModal() { document.getElementById('incomeModal')?.classList.add('hidden'); }
    function openExpenseModal() { document.getElementById('expenseModal')?.classList.remove('hidden'); }
    function closeExpenseModal() { document.getElementById('expenseModal')?.classList.add('hidden'); }

    @if(($errors->any() || session('error')) && old('_form_type'))
        document.addEventListener('DOMContentLoaded', function() {
            const formType = @json(old('_form_type'));
            if (formType === 'income') {
                openIncomeModal();
            } else if (formType === 'expense') {
                openExpenseModal();
            }
        });
    @endif
</script>
@endpush
