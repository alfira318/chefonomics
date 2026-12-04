@extends('layout.app')

@section('title', 'Distribusi & Penjualan Produk | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMB & STATUS -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <a href="{{ route('guru.produksi.index') }}" class="hover:text-slate-900 transition">Produksi Siswa</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Distribusi Produk</span>
        </div>
        <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5 text-slate-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                Penyaluran & Pencatatan Penjualan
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
                <i class="fa-solid fa-truck-fast text-[10px]"></i> DISTRIBUSI & PENJUALAN • GURU
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Distribusi & Penjualan Produk
            </h1>
            <p class="text-xs md:text-sm text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                Salurkan hasil produksi siswa ke berbagai tujuan penjualan, pantau sisa stok tersedia, serta catat penjualan aktual maupun produk yang tidak terjual/retur.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 relative z-10">
            <button type="button" onclick="openDestinationsModal()" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-xs font-semibold rounded-xl transition flex items-center gap-2 shadow-xs cursor-pointer">
                <i class="fa-solid fa-sliders text-xs text-slate-500"></i>
                <span>Kelola Tujuan</span>
            </button>
            <button type="button" onclick="openDistributeModal()" class="px-4 py-2.5 bg-gradient-to-b from-[#234134] to-[#172C23] hover:from-[#1A3328] hover:to-[#11221B] text-white text-xs font-bold rounded-xl transition-all flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Distribusikan Produk</span>
            </button>
        </div>
    </div>

    <!-- VALIDATION ERRORS -->
    @if (isset($errors) && $errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs space-y-1 shadow-xs">
            <div class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Periksa kembali input Anda:</span>
            </div>
            <ul class="list-disc pl-5 space-y-0.5 text-[11px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 3. STATS CARDS (MODERN MULTI-DIMENSIONAL ELEVATION) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Penyaluran -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-[#1E372C] via-emerald-500 to-[#1E372C]"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    TOTAL PENYALURAN
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1E372C] to-[#2E5544] text-white flex items-center justify-center shadow-[0_4px_12px_rgba(30,55,44,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-truck-fast text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums">
                    {{ $totalDistributions }}
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-regular fa-circle-check text-emerald-600 text-[11px]"></i>
                    <span>Transaksi distribusi tercatat</span>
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
                    <i class="fa-solid fa-boxes-stacked text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums flex items-baseline gap-1.5">
                    {{ number_format($totalDistributedQty, 0, ',', '.') }}
                    <span class="text-xs font-semibold text-slate-400">unit</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-right-arrow-left text-sky-600 text-[10px]"></i>
                    <span>Total unit disalurkan ke mitra</span>
                </p>
            </div>
        </div>

        <!-- Card 3: Terjual vs Retur -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-teal-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    PENJUALAN & RETUR
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(5,150,105,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-bag-shopping text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-emerald-700 tracking-tight tabular-nums flex items-baseline gap-1.5">
                    {{ number_format($totalSoldQty, 0, ',', '.') }}
                    <span class="text-xs font-bold text-emerald-600">terjual</span>
                </div>
                <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200/80 text-[11px] font-bold">
                        <i class="fa-solid fa-check text-[9px] text-emerald-600"></i> Terjual: {{ number_format($totalSoldQty, 0, ',', '.') }}
                    </span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200 text-[11px] font-medium">
                        <i class="fa-solid fa-rotate-left text-[9px] text-slate-500"></i> Retur: {{ number_format($totalReturnedQty, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 4: Uang Penjualan -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    KAS PENJUALAN
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(245,158,11,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-coins text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight tabular-nums flex items-baseline gap-1">
                    <span class="text-sm font-bold text-amber-600">Rp</span>
                    <span>{{ number_format($totalSalesReceived, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-vault text-amber-600 text-[10px]"></i>
                    <span>Aktual kas masuk tervalidasi</span>
                </p>
            </div>
        </div>
    </div>

    <!-- 4. STOK PRODUKSI SISWA SIAP DISTRIBUSI (MODERN ELEVATED SURFACE) -->
    @if($availableProductionsPaginated->total() > 0)
        <div class="relative overflow-hidden bg-white/95 backdrop-blur-sm border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-[0_4px_24px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] space-y-5">
            <!-- Decorative background element -->
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-[#1E372C] via-emerald-500 to-[#1E372C]"></div>

            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100 relative z-10">
                <div class="flex items-start sm:items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#1E372C] to-[#2D5341] text-white flex items-center justify-center text-sm shadow-[0_2px_6px_rgba(30,55,44,0.3)] ring-1 ring-white/20 shrink-0">
                        <i class="fa-solid fa-boxes-packing"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">Stok Produksi Siswa Siap Disalurkan</h2>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Siap Jual
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Sisa stok hasil praktikum siswa yang dapat segera dialokasikan ke kantin, mitra, atau pesanan.
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 border border-slate-200/80 rounded-xl text-xs font-bold text-slate-700 shadow-2xs">
                        <i class="fa-solid fa-layer-group text-slate-400 text-[11px]"></i>
                        <span>{{ $availableProductionsPaginated->total() }} Produk Tersedia</span>
                    </span>
                </div>
            </div>

            <!-- Production Cards Grid (Maksimal 4 produk per halaman) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 relative z-10">
                @foreach($availableProductionsPaginated as $prod)
                    @php
                        $pctRemaining = $prod->quantity > 0 ? round(($prod->remaining_quantity / $prod->quantity) * 100) : 0;
                    @endphp
                    <div class="bg-gradient-to-b from-white to-slate-50/60 rounded-xl p-4 border border-slate-200/90 shadow-[0_1px_3px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_20px_-4px_rgba(0,0,0,0.08)] hover:border-emerald-300 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between gap-3.5 group">
                        <div>
                            <!-- Card Header: Icon, Title, and Stock Pill -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-100/70 text-[#1E372C] flex items-center justify-center font-bold text-xs ring-1 ring-emerald-200/70 shrink-0 group-hover:scale-105 transition-transform">
                                        <i class="fa-solid fa-utensils text-xs"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-extrabold text-slate-900 group-hover:text-emerald-800 transition-colors truncate">
                                            {{ $prod->resep?->judul_resep ?? 'Produk' }}
                                        </h3>
                                        <p class="text-[11px] text-slate-500 truncate mt-0.5 flex items-center gap-1">
                                            <i class="fa-regular fa-user text-[10px] text-slate-400"></i>
                                            <span>{{ $prod->user?->name ?? 'Siswa' }}</span>
                                            <span class="text-slate-300">•</span>
                                            <span>{{ $prod->production_date?->format('d/m/Y') }}</span>
                                        </p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold bg-emerald-500/10 text-emerald-800 border border-emerald-500/20 shrink-0 tabular-nums shadow-2xs">
                                    Sisa {{ $prod->remaining_quantity }}
                                </span>
                            </div>

                            <!-- Stock Progress Bar -->
                            <div class="mt-3.5 space-y-1.5">
                                <div class="flex items-center justify-between text-[10px] font-bold">
                                    <span class="text-slate-400">Ketersediaan Stok</span>
                                    <span class="text-emerald-700 tabular-nums">{{ $pctRemaining }}% Tersisa</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden p-0.5 ring-1 ring-inset ring-slate-200/50">
                                    <div class="h-full bg-gradient-to-r from-[#1E372C] via-emerald-600 to-teal-400 rounded-full transition-all duration-500" style="width: {{ $pctRemaining }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer: Total & CTA Button -->
                        <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
                            <span class="text-[11px] font-semibold text-slate-400 tabular-nums">
                                Total: <strong class="text-slate-600 font-bold">{{ $prod->quantity }}</strong> unit
                            </span>
                            <button type="button"
                                onclick="openDistributeModal({{ $prod->id }})"
                                class="px-3.5 py-1.5 bg-gradient-to-b from-[#234134] to-[#172C23] hover:from-[#1A3328] hover:to-[#11221B] text-white text-xs font-bold rounded-xl shadow-[0_2px_6px_rgba(30,55,44,0.25)] hover:shadow-[0_4px_12px_rgba(30,55,44,0.35)] flex items-center gap-1.5 transition-all cursor-pointer active:scale-95 shrink-0">
                                <span>Distribusikan</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($availableProductionsPaginated->hasPages())
                <div class="pt-4 border-t border-slate-100 relative z-10">
                    {{ $availableProductionsPaginated->links('vendor.pagination.chefonomics') }}
                </div>
            @endif
        </div>
    @endif

    <!-- 5. SEARCH & FILTER BAR -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('guru.distribusi.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-4 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk, siswa, tujuan, atau pelanggan..." class="w-full pl-9 pr-3 py-2.5 text-xs border border-gray-200 rounded-xl focus:ring-1 focus:ring-[#1E372C] focus:border-[#1E372C] outline-none">
            </div>
            <div class="lg:col-span-3">
                <select name="destination" class="w-full px-3 py-2.5 text-xs border border-gray-200 rounded-xl focus:ring-1 focus:ring-[#1E372C] outline-none bg-white">
                    <option value="">Semua Tujuan</option>
                    @foreach($allDestinations as $dest)
                        <option value="{{ $dest->name }}" {{ request('destination') === $dest->name ? 'selected' : '' }}>{{ $dest->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="status" class="w-full px-3 py-2.5 text-xs border border-gray-200 rounded-xl focus:ring-1 focus:ring-[#1E372C] outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="distributed" {{ request('status') === 'distributed' ? 'selected' : '' }}>Didistribusikan</option>
                    <option value="partially_sold" {{ request('status') === 'partially_sold' ? 'selected' : '' }}>Terjual Sebagian</option>
                    <option value="sold_out" {{ request('status') === 'sold_out' ? 'selected' : '' }}>Terjual Habis</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Retur / Tidak Terjual</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <input type="date" name="date" value="{{ request('date') }}" class="w-full px-3 py-2.5 text-xs border border-gray-200 rounded-xl focus:ring-1 focus:ring-[#1E372C] outline-none">
            </div>
            <div class="lg:col-span-1 flex gap-1.5">
                <button type="submit" class="flex-1 px-3 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition cursor-pointer" title="Terapkan Filter">
                    <i class="fa-solid fa-filter"></i>
                </button>
                @if(request()->anyFilled(['search', 'destination', 'status', 'date']))
                    <a href="{{ route('guru.distribusi.index') }}" class="px-3 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition flex items-center justify-center" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 6. TABEL DISTRIBUSI & PENJUALAN -->
    @if($distributions->count() > 0)
        <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-200">
                            <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">No</th>
                            <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Produk & Siswa</th>
                            <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Tujuan Distribusi</th>
                            <th class="text-left px-4 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Tanggal</th>
                            <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Rincian Stok</th>
                            <th class="text-right px-4 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Harga & Kas Masuk</th>
                            <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Status</th>
                            <th class="text-center px-4 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($distributions as $index => $dist)
                            @php
                                $badgeClass = match($dist->status) {
                                    'sold_out'       => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'partially_sold' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'returned'       => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default          => 'bg-blue-50 text-blue-700 border-blue-200',
                                };
                                $remainingUnsettled = $dist->remaining_to_settle;
                            @endphp
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-3.5 text-gray-500 font-medium">{{ $distributions->firstItem() + $index }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="font-bold text-slate-900 block">{{ $dist->production?->resep?->judul_resep ?? 'Produk' }}</span>
                                    <span class="text-[11px] text-gray-500 block">Siswa: {{ $dist->production?->user?->name ?? '-' }}</span>
                                    @if($dist->notes)
                                        <span class="text-[10px] text-gray-400 italic block mt-0.5">"{{ Str::limit($dist->notes, 35) }}"</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-semibold text-slate-800 block">{{ $dist->destination }}</span>
                                    @if($dist->customer_name)
                                        <span class="text-[11px] text-gray-500 block"><i class="fa-regular fa-building text-[10px] mr-1"></i>{{ $dist->customer_name }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-gray-600 whitespace-nowrap">
                                    {{ $dist->distributed_at ? $dist->distributed_at->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <div class="font-bold text-slate-900">{{ $dist->quantity }} unit</div>
                                    <div class="text-[10px] text-gray-500 mt-0.5 space-x-1">
                                        <span class="text-emerald-700 font-semibold">Terjual: {{ $dist->quantity_sold }}</span>
                                        <span>•</span>
                                        <span class="text-rose-600 font-semibold">Retur: {{ $dist->quantity_returned }}</span>
                                    </div>
                                    @if($remainingUnsettled > 0)
                                        <span class="inline-block mt-1 px-2 py-0.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-md text-[9px] font-bold">
                                            Sisa belum lapor: {{ $remainingUnsettled }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <span class="text-[11px] text-gray-500 block">Rencana: Rp {{ number_format($dist->unit_price, 0, ',', '.') }}/unit</span>
                                    <span class="font-bold text-[#1E372C] text-xs block mt-0.5">Kas: Rp {{ number_format($dist->total_received, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg border text-[10px] font-bold {{ $badgeClass }}">
                                        {{ $dist->status_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($remainingUnsettled > 0)
                                            <button type="button"
                                                onclick="openRecordSaleModal({{ json_encode([
                                                    'id' => $dist->id,
                                                    'recipe' => $dist->production?->resep?->judul_resep ?? 'Produk',
                                                    'student' => $dist->production?->user?->name ?? '-',
                                                    'destination' => $dist->destination . ($dist->customer_name ? ' (' . $dist->customer_name . ')' : ''),
                                                    'unit_price' => $dist->unit_price,
                                                    'quantity' => $dist->quantity,
                                                    'remaining' => $remainingUnsettled,
                                                ]) }})"
                                                class="px-2.5 py-1.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-[11px] font-bold rounded-lg transition cursor-pointer inline-flex items-center gap-1 shadow-2xs"
                                                title="Catat Penjualan / Retur">
                                                <i class="fa-solid fa-cash-register text-[10px]"></i>
                                                <span>Catat Penjualan</span>
                                            </button>
                                        @endif

                                        @if($dist->sales->count() > 0)
                                            <button type="button"
                                                onclick="openSaleHistoryModal({{ json_encode([
                                                    'recipe' => $dist->production?->resep?->judul_resep ?? 'Produk',
                                                    'destination' => $dist->destination . ($dist->customer_name ? ' (' . $dist->customer_name . ')' : ''),
                                                    'sales' => $dist->sales->map(fn($s) => [
                                                        'id' => $s->id,
                                                        'sale_date' => $s->sale_date?->translatedFormat('d M Y'),
                                                        'quantity_sold' => $s->quantity_sold,
                                                        'quantity_unsold' => $s->quantity_unsold,
                                                        'actual_unit_price' => $s->actual_unit_price,
                                                        'expected_amount' => $s->expected_amount,
                                                        'total_received' => $s->total_received,
                                                        'notes' => $s->notes,
                                                        'delete_url' => route('guru.distribusi.sale.destroy', $s->id),
                                                    ]),
                                                ]) }})"
                                                class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-[11px] font-semibold rounded-lg transition cursor-pointer inline-flex items-center gap-1"
                                                title="Lihat Riwayat Penjualan">
                                                <i class="fa-regular fa-receipt text-[10px]"></i>
                                                <span>Riwayat ({{ $dist->sales->count() }})</span>
                                            </button>
                                        @endif

                                        @if($dist->sales->count() === 0)
                                            <form action="{{ route('guru.distribusi.destroy', $dist->id) }}" method="POST" onsubmit="return confirm('Hapus distribusi ini dan kembalikan stoknya ke catatan produksi?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 border border-rose-200 hover:bg-rose-50 text-rose-600 rounded-lg transition cursor-pointer" title="Hapus Distribusi">
                                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($distributions->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $distributions->links('vendor.pagination.chefonomics') }}
                </div>
            @endif
        </div>
    @else
        <div class="p-12 bg-white border border-gray-200/90 rounded-2xl text-center space-y-3 shadow-xs">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-[#1E372C] flex items-center justify-center mx-auto text-2xl border border-emerald-100">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div class="space-y-1">
                <h3 class="text-base font-bold text-slate-900">Belum Ada Data Distribusi Produk</h3>
                <p class="text-xs text-gray-500 max-w-md mx-auto leading-relaxed">
                    Mulai salurkan produk hasil praktikum siswa ke kantin, mitra cafe/hotel, atau pelanggan dengan menekan tombol "Distribusikan Produk".
                </p>
            </div>
            <div class="pt-2">
                <button type="button" onclick="openDistributeModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer">
                    <i class="fa-solid fa-plus"></i>
                    <span>Distribusikan Produk Sekarang</span>
                </button>
            </div>
        </div>
    @endif

</div>

<!-- ========================================== -->
<!-- MODAL 1: DISTRIBUSI PRODUK BARU            -->
<!-- ========================================== -->
<div id="distributeModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-xl w-full overflow-hidden shadow-2xl border border-gray-200 max-h-[92vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-sm text-slate-900">Form Distribusi Produk Siswa</h3>
                <p class="text-[11px] text-gray-500">Satu catatan produksi dapat didistribusikan ke beberapa tujuan sekaligus.</p>
            </div>
            <button type="button" onclick="closeDistributeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 cursor-pointer"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>

        <form action="{{ route('guru.distribusi.store') }}" method="POST" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <input type="hidden" name="_form_type" value="distribute">
            @php $isDistOld = old('_form_type') === 'distribute'; @endphp

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Produksi / Produk Siswa <span class="text-red-500">*</span></label>
                <select name="production_id" id="dist_production_id" required onchange="onProductionSelectChange()" class="w-full px-3 py-2.5 text-xs rounded-xl border {{ $isDistOld && $errors->has('production_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    <option value="">-- Pilih Catatan Produksi dengan Stok Tersedia --</option>
                    @foreach($availableProductions as $prod)
                        <option value="{{ $prod->id }}"
                            data-student="{{ $prod->user?->name ?? 'Siswa' }}"
                            data-recipe="{{ $prod->resep?->judul_resep ?? 'Produk' }}"
                            data-remaining="{{ $prod->remaining_quantity }}"
                            data-total="{{ $prod->quantity }}"
                            data-price="{{ (int) ($prod->resep?->harga_jual ?? $prod->resep?->biaya_per_porsi ?? 0) }}"
                            {{ ($isDistOld ? old('production_id') : request('production_id')) == $prod->id ? 'selected' : '' }}>
                            {{ $prod->resep?->judul_resep ?? 'Produk' }} — {{ $prod->user?->name ?? 'Siswa' }} (Sisa: {{ $prod->remaining_quantity }} / {{ $prod->quantity }} unit • {{ $prod->production_date?->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
                @if($isDistOld) @error('production_id') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                @if($availableProductions->isEmpty())
                    <p class="text-[11px] text-amber-600 mt-1"><i class="fa-solid fa-circle-info mr-1"></i>Seluruh catatan produksi siswa sudah habis didistribusikan atau belum ada catatan produksi baru.</p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Siswa Pembuat</label>
                    <input type="text" id="dist_student_name" readonly value="-" class="w-full px-3 py-2 text-xs rounded-xl border border-gray-200 bg-gray-50 text-slate-700 font-semibold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Distribusi <span class="text-red-500">*</span></label>
                    <input type="date" name="distributed_at" required value="{{ $isDistOld ? old('distributed_at', now()->toDateString()) : now()->toDateString() }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDistOld && $errors->has('distributed_at') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isDistOld) @error('distributed_at') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tujuan Distribusi <span class="text-red-500">*</span></label>
                    <select name="destination_id" id="dist_destination_id" onchange="toggleCustomDestination()" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDistOld && $errors->has('destination_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                        @foreach($activeDestinations as $dest)
                            <option value="{{ $dest->id }}" {{ $isDistOld && old('destination_id') == $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                        @endforeach
                        <option value="" {{ $isDistOld && old('custom_destination') ? 'selected' : '' }}>+ Ketik Tujuan Lainnya Secara Manual...</option>
                    </select>
                    @if($isDistOld) @error('destination_id') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Tempat / Pelanggan</label>
                    <input type="text" name="customer_name" value="{{ $isDistOld ? old('customer_name') : '' }}" placeholder="Contoh: Kantin Lt.1 / Hotel Aston / Ibu Sari" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDistOld && $errors->has('customer_name') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isDistOld) @error('customer_name') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <div id="custom_destination_wrap" class="hidden">
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Tujuan Manual <span class="text-red-500">*</span></label>
                <input type="text" name="custom_destination" id="dist_custom_destination" value="{{ $isDistOld ? old('custom_destination') : '' }}" placeholder="Masukkan kategori tujuan khusus..." class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDistOld && $errors->has('custom_destination') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                @if($isDistOld) @error('custom_destination') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-slate-700">Jumlah Didistribusikan <span class="text-red-500">*</span></label>
                        <span class="text-[10px] font-bold text-emerald-700" id="dist_remaining_hint">Maks: -</span>
                    </div>
                    <input type="number" name="quantity" id="dist_quantity" required min="1" value="{{ $isDistOld ? old('quantity', 1) : 1 }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDistOld && $errors->has('quantity') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isDistOld) @error('quantity') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual per Unit (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="unit_price" id="dist_unit_price" required min="0" step="100" value="{{ $isDistOld ? old('unit_price', 0) : 0 }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDistOld && $errors->has('unit_price') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isDistOld) @error('unit_price') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                <textarea name="notes" rows="2" maxlength="1000" placeholder="Keterangan pengantaran, kondisi kemasan, dll..." class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDistOld && $errors->has('notes') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">{{ $isDistOld ? old('notes') : '' }}</textarea>
                @if($isDistOld) @error('notes') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeDistributeModal()" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-[#1E372C] hover:bg-[#15271F] rounded-xl shadow-xs cursor-pointer">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Simpan Distribusi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 2: CATAT PENJUALAN & RETUR           -->
<!-- ========================================== -->
<div id="recordSaleModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 max-h-[92vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-sm text-slate-900">Catat Penjualan & Retur Produk</h3>
                <p class="text-[11px] text-gray-500" id="sale_modal_subtitle">{{ old('_form_type') === 'record_sale' ? old('_sale_subtitle') : '-' }}</p>
            </div>
            <button type="button" onclick="closeRecordSaleModal()" class="text-gray-400 hover:text-gray-600 p-1.5 cursor-pointer"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>

        <form id="recordSaleForm" method="POST" action="{{ old('_form_type') === 'record_sale' ? old('_sale_action') : '' }}" class="p-6 space-y-4 overflow-y-auto">
            @csrf
            <input type="hidden" name="_form_type" value="record_sale">
            <input type="hidden" name="_sale_action" id="sale_action_input" value="{{ old('_sale_action') }}">
            <input type="hidden" name="_sale_subtitle" id="sale_subtitle_input" value="{{ old('_sale_subtitle') }}">
            <input type="hidden" name="_sale_remaining" id="sale_remaining_input" value="{{ old('_sale_remaining') }}">
            <input type="hidden" name="_sale_planned_price" id="sale_planned_price_input" value="{{ old('_sale_planned_price') }}">
            @php $isSaleOld = old('_form_type') === 'record_sale'; @endphp

            <div class="p-3 bg-emerald-50/60 border border-emerald-200/80 rounded-xl flex items-center justify-between text-xs">
                <div>
                    <span class="text-[10px] font-bold text-gray-500 uppercase block">SISA BELUM DILAPORKAN</span>
                    <span class="font-extrabold text-[#1E372C] text-sm" id="sale_remaining_badge">{{ $isSaleOld ? old('_sale_remaining', '0 unit') : '0 unit' }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-bold text-gray-500 uppercase block">HARGA RENCANA</span>
                    <span class="font-bold text-slate-700" id="sale_planned_price_badge">{{ $isSaleOld ? old('_sale_planned_price', 'Rp 0') : 'Rp 0' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Penjualan <span class="text-red-500">*</span></label>
                    <input type="date" name="sale_date" required value="{{ $isSaleOld ? old('sale_date', now()->toDateString()) : now()->toDateString() }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isSaleOld && $errors->has('sale_date') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isSaleOld) @error('sale_date') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual Aktual / Unit (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="actual_unit_price" id="sale_actual_price" required min="0" step="100" value="{{ $isSaleOld ? old('actual_unit_price') : '' }}" oninput="recalcExpectedSale()" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isSaleOld && $errors->has('actual_unit_price') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isSaleOld) @error('actual_unit_price') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Terjual <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity_sold" id="sale_qty_sold" required min="0" value="{{ $isSaleOld ? old('quantity_sold', 0) : 0 }}" oninput="recalcExpectedSale(true)" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isSaleOld && $errors->has('quantity_sold') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isSaleOld) @error('quantity_sold') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tidak Terjual / Retur <span class="text-red-500">*</span></label>
                    <input type="number" name="quantity_unsold" id="sale_qty_unsold" required min="0" value="{{ $isSaleOld ? old('quantity_unsold', 0) : 0 }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isSaleOld && $errors->has('quantity_unsold') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isSaleOld) @error('quantity_unsold') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                    <p class="text-[10px] text-gray-400 mt-0.5">Produk tidak terjual tidak dihitung sebagai pendapatan.</p>
                </div>
            </div>

            <div class="p-3 bg-gray-50 border border-gray-200 rounded-xl space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500 font-medium">Estimasi Pendapatan (Terjual × Harga Aktual):</span>
                    <strong class="text-slate-900" id="sale_expected_display">Rp 0</strong>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Total Uang Diterima Kas (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="total_received" id="sale_total_received" required min="0" step="100" value="{{ $isSaleOld ? old('total_received', 0) : 0 }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isSaleOld && $errors->has('total_received') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} font-bold text-[#1E372C] focus:ring-1 focus:ring-[#1E372C] outline-none">
                    @if($isSaleOld) @error('total_received') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Penjualan / Retur</label>
                <textarea name="notes" rows="2" maxlength="1000" placeholder="Keterangan setoran uang tunai/transfer atau alasan retur..." class="w-full px-3 py-2 text-xs rounded-xl border {{ $isSaleOld && $errors->has('notes') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:ring-1 focus:ring-[#1E372C] outline-none">{{ $isSaleOld ? old('notes') : '' }}</textarea>
                @if($isSaleOld) @error('notes') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeRecordSaleModal()" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-[#1E372C] hover:bg-[#15271F] rounded-xl shadow-xs cursor-pointer">
                    <i class="fa-solid fa-check mr-1"></i> Simpan Penjualan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 3: RIWAYAT PENJUALAN PER DISTRIBUSI  -->
<!-- ========================================== -->
<div id="saleHistoryModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border border-gray-200 max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-sm text-slate-900">Riwayat Pencatatan Penjualan</h3>
                <p class="text-[11px] text-gray-500" id="history_modal_subtitle">-</p>
            </div>
            <button type="button" onclick="closeSaleHistoryModal()" class="text-gray-400 hover:text-gray-600 p-1.5 cursor-pointer"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>

        <div class="p-6 overflow-y-auto space-y-3" id="sale_history_body">
        </div>

        <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
            <button type="button" onclick="closeSaleHistoryModal()" class="px-4 py-2 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl cursor-pointer">Tutup</button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 4: KELOLA TUJUAN DISTRIBUSI          -->
<!-- ========================================== -->
<div id="destinationsModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-sm text-slate-900">Kelola Master Tujuan Distribusi</h3>
                <p class="text-[11px] text-gray-500">Tambah atau nonaktifkan opsi tujuan tanpa mengubah kode sistem.</p>
            </div>
            <button type="button" onclick="closeDestinationsModal()" class="text-gray-400 hover:text-gray-600 p-1.5 cursor-pointer"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>

        <div class="p-6 overflow-y-auto space-y-5">
            <form action="{{ route('guru.distribusi.destination.store') }}" method="POST" class="p-4 bg-gray-50 border border-gray-200 rounded-xl space-y-3">
                @csrf
                <input type="hidden" name="_form_type" value="destination">
                @php $isDestFormOld = old('_form_type') === 'destination'; @endphp
                <span class="text-xs font-bold text-slate-800 block">Tambah Tujuan Baru</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <input type="text" name="name" required value="{{ $isDestFormOld ? old('name') : '' }}" placeholder="Nama Tujuan (mis. Bazar Sekolah)" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDestFormOld && $errors->has('name') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} outline-none">
                        @if($isDestFormOld) @error('name') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                    </div>
                    <div>
                        <input type="text" name="description" value="{{ $isDestFormOld ? old('description') : '' }}" placeholder="Keterangan singkat (opsional)" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isDestFormOld && $errors->has('description') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-white' }} outline-none">
                        @if($isDestFormOld) @error('description') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-3.5 py-2 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl cursor-pointer">
                        <i class="fa-solid fa-plus mr-1"></i> Tambah Tujuan
                    </button>
                </div>
            </form>

            <div class="space-y-2">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Daftar Tujuan Terdaftar</span>
                @foreach($allDestinations as $dest)
                    <div class="p-3 border border-gray-200 rounded-xl flex items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="font-bold text-slate-800 {{ !$dest->is_active ? 'line-through text-gray-400' : '' }}">{{ $dest->name }}</span>
                            @if($dest->description)
                                <span class="block text-[10px] text-gray-400">{{ $dest->description }}</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <form action="{{ route('guru.distribusi.destination.toggle', $dest->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-lg text-[10px] font-bold border cursor-pointer {{ $dest->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-100 text-gray-500 border-gray-200' }}">
                                    {{ $dest->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                            @if($dest->distributions_count === 0)
                                <form action="{{ route('guru.distribusi.destination.destroy', $dest->id) }}" method="POST" onsubmit="return confirm('Hapus tujuan distribusi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg cursor-pointer" title="Hapus">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    // Modal 1: Distribute
    function openDistributeModal(preselectProdId = null, preserveOld = false) {
        const modal = document.getElementById('distributeModal');
        const select = document.getElementById('dist_production_id');
        if (preselectProdId && select) {
            select.value = String(preselectProdId);
        }
        onProductionSelectChange(preserveOld);
        toggleCustomDestination();
        modal?.classList.remove('hidden');
    }

    function closeDistributeModal() {
        document.getElementById('distributeModal')?.classList.add('hidden');
    }

    function onProductionSelectChange(preserveOld = false) {
        const select = document.getElementById('dist_production_id');
        if (!select) return;
        const opt = select.options[select.selectedIndex];
        const studentInput = document.getElementById('dist_student_name');
        const remHint = document.getElementById('dist_remaining_hint');
        const qtyInput = document.getElementById('dist_quantity');
        const priceInput = document.getElementById('dist_unit_price');

        if (!opt || !opt.value) {
            if (studentInput) studentInput.value = '-';
            if (remHint) remHint.textContent = 'Maks: -';
            return;
        }

        const student = opt.getAttribute('data-student') || '-';
        const remaining = parseInt(opt.getAttribute('data-remaining') || '0', 10);
        const suggestedPrice = parseFloat(opt.getAttribute('data-price') || '0');

        if (studentInput) studentInput.value = student;
        if (remHint) remHint.textContent = 'Sisa stok: ' + remaining + ' unit';
        if (qtyInput && !preserveOld) {
            qtyInput.max = remaining;
            if (parseInt(qtyInput.value || '0', 10) > remaining || !qtyInput.value) {
                qtyInput.value = remaining;
            }
        }
        if (priceInput && !preserveOld && (priceInput.value === '0' || priceInput.value === '')) {
            priceInput.value = suggestedPrice;
        }
    }

    function toggleCustomDestination() {
        const select = document.getElementById('dist_destination_id');
        const wrap = document.getElementById('custom_destination_wrap');
        const input = document.getElementById('dist_custom_destination');
        if (!select || !wrap) return;

        if (select.value === '') {
            wrap.classList.remove('hidden');
            if (input) input.required = true;
        } else {
            wrap.classList.add('hidden');
            if (input) input.required = false;
        }
    }

    // Modal 2: Record Sale
    function openRecordSaleModal(data) {
        const modal = document.getElementById('recordSaleModal');
        const form = document.getElementById('recordSaleForm');
        const actionUrl = '{{ url("/guru/distribusi") }}/' + data.id + '/penjualan';
        const subtitle = data.recipe + ' — ' + data.destination + ' (Siswa: ' + data.student + ')';
        const remainingLabel = data.remaining + ' unit';
        const plannedLabel = formatRupiah(data.unit_price);

        form.action = actionUrl;
        document.getElementById('sale_action_input').value = actionUrl;
        document.getElementById('sale_subtitle_input').value = subtitle;
        document.getElementById('sale_remaining_input').value = remainingLabel;
        document.getElementById('sale_planned_price_input').value = plannedLabel;

        document.getElementById('sale_modal_subtitle').textContent = subtitle;
        document.getElementById('sale_remaining_badge').textContent = remainingLabel;
        document.getElementById('sale_planned_price_badge').textContent = plannedLabel;

        const actualPriceInput = document.getElementById('sale_actual_price');
        const soldInput = document.getElementById('sale_qty_sold');
        const unsoldInput = document.getElementById('sale_qty_unsold');

        actualPriceInput.value = data.unit_price;
        soldInput.value = data.remaining;
        soldInput.max = data.remaining;
        unsoldInput.value = 0;
        unsoldInput.max = data.remaining;

        recalcExpectedSale(true);
        modal?.classList.remove('hidden');
    }

    function closeRecordSaleModal() {
        document.getElementById('recordSaleModal')?.classList.add('hidden');
    }

    function recalcExpectedSale(syncReceived = false) {
        const sold = parseInt(document.getElementById('sale_qty_sold')?.value || '0', 10);
        const price = parseFloat(document.getElementById('sale_actual_price')?.value || '0');
        const expected = Math.max(0, sold) * Math.max(0, price);

        document.getElementById('sale_expected_display').textContent = formatRupiah(expected);
        const receivedInput = document.getElementById('sale_total_received');
        if (receivedInput && (syncReceived || sold === 0)) {
            receivedInput.value = expected;
        }
    }

    // Modal 3: Sale History
    function openSaleHistoryModal(data) {
        document.getElementById('history_modal_subtitle').textContent = data.recipe + ' — ' + data.destination;
        const body = document.getElementById('sale_history_body');
        body.innerHTML = '';

        data.sales.forEach((s) => {
            const card = document.createElement('div');
            card.className = 'p-3.5 border border-gray-200 rounded-xl bg-gray-50/50 space-y-2 text-xs';
            card.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-slate-900"><i class="fa-regular fa-calendar mr-1 text-gray-400"></i>${s.sale_date}</span>
                    <form method="POST" action="${s.delete_url}" onsubmit="return confirm('Batalkan catatan penjualan ini? Pemasukan terkait juga akan dihapus.')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-lg text-[10px] font-bold cursor-pointer">
                            Batalkan
                        </button>
                    </form>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px]">
                    <div><span class="text-gray-400 block">Terjual</span><strong class="text-emerald-700">${s.quantity_sold} unit</strong></div>
                    <div><span class="text-gray-400 block">Retur/Sisa</span><strong class="text-rose-600">${s.quantity_unsold} unit</strong></div>
                    <div><span class="text-gray-400 block">Diharapkan</span><strong class="text-slate-700">${formatRupiah(s.expected_amount)}</strong></div>
                    <div><span class="text-gray-400 block">Kas Diterima</span><strong class="text-[#1E372C]">${formatRupiah(s.total_received)}</strong></div>
                </div>
                ${s.notes ? `<p class="text-[11px] text-gray-500 italic bg-white p-2 rounded-lg border border-gray-100">"${s.notes}"</p>` : ''}
            `;
            body.appendChild(card);
        });

        document.getElementById('saleHistoryModal')?.classList.remove('hidden');
    }

    function closeSaleHistoryModal() {
        document.getElementById('saleHistoryModal')?.classList.add('hidden');
    }

    // Modal 4: Destinations
    function openDestinationsModal() {
        document.getElementById('destinationsModal')?.classList.remove('hidden');
    }
    function closeDestinationsModal() {
        document.getElementById('destinationsModal')?.classList.add('hidden');
    }

    // Auto-open distribute modal if ?production_id= was passed or reopen modal on validation/submit error
    @if(($errors->any() || session('error')) && old('_form_type'))
        document.addEventListener('DOMContentLoaded', () => {
            const formType = @json(old('_form_type'));
            if (formType === 'distribute') {
                openDistributeModal(null, true);
            } else if (formType === 'record_sale') {
                recalcExpectedSale(false);
                document.getElementById('recordSaleModal')?.classList.remove('hidden');
            } else if (formType === 'destination') {
                openDestinationsModal();
            }
        });
    @elseif(request('production_id'))
        document.addEventListener('DOMContentLoaded', () => openDistributeModal({{ (int) request('production_id') }}));
    @endif
</script>
@endpush
