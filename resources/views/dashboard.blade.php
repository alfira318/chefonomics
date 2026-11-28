@extends('layout.app')

@php
    $user = auth()->user();
    $role = strtolower($user?->role ?? 'siswa');
    $pageTitle = match($role) {
        'admin' => 'Dashboard Administrasi Sistem | Chefonomics',
        'guru'  => 'Dashboard Pengajaran & Praktikum | Chefonomics',
        default => 'Dashboard & Resep Saya | Chefonomics',
    };
@endphp

@section('title', $pageTitle)

@section('content')

    <!-- ================= 1. BANNER WELCOME ROLE-AWARE ================= -->
    <div class="relative overflow-hidden bg-gradient-to-br from-white via-white to-[#EEF6F1] border border-slate-200/90 rounded-2xl p-6 md:p-7 shadow-card flex flex-col md:flex-row justify-between items-start md:items-center gap-5">
        <div class="absolute -right-12 -top-12 w-48 h-48 bg-emerald-500/5 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10">
            <div class="flex flex-wrap items-center gap-2 mb-2.5">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold px-3 py-1 bg-emerald-50/90 text-[#1E372C] border border-emerald-200/80 rounded-full shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Semester Ganjil 2024/2025
                </span>
                @if($role === 'admin')
                    <span class="text-[10px] font-bold px-3 py-1 bg-purple-50 text-purple-700 border border-purple-200/80 rounded-full uppercase tracking-wider shadow-2xs">
                        Peran: Administrator
                    </span>
                @elseif($role === 'guru')
                    <span class="text-[10px] font-bold px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full uppercase tracking-wider shadow-2xs">
                        Peran: Guru Pengajar
                    </span>
                @else
                    <span class="text-[10px] font-bold px-3 py-1 bg-sky-50 text-sky-700 border border-sky-200/80 rounded-full uppercase tracking-wider shadow-2xs">
                        Peran: Siswa Kuliner
                    </span>
                @endif
            </div>

            @if($role === 'admin')
                <h2 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Halo, {{ $user?->name ?? 'Admin' }}! Panel Administrasi Chefonomics.
                </h2>
                <p class="text-xs text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                    Kelola akun pengguna, pantau pergerakan harga bahan baku global, dan awasi aktivitas pembuatan resep praktikum di seluruh akademi.
                </p>
            @elseif($role === 'guru')
                <h2 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Halo, {{ $user?->name ?? 'Guru' }}! Dashboard Pengajaran & Praktikum.
                </h2>
                <p class="text-xs text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                    Tinjau resep masakan siswa, moderasi pengajuan perubahan harga bahan baku, dan pastikan kalkulasi HPP sesuai standar industri.
                </p>
            @else
                <h2 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Halo, {{ $user?->name ?? 'Chef' }}! Siap menghitung total biaya resep hari ini?
                </h2>
                <p class="text-xs text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                    Pantau total pengeluaran belanja bahan, kelola resep aktif, dan hitung estimasi total biaya pembuatan hidangan secara praktis.
                </p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto relative z-10">
            @if($role === 'admin')
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 bg-gradient-to-b from-[#234134] to-[#172C23] hover:from-[#1A3328] hover:to-[#11221B] text-white text-xs font-bold rounded-xl transition-all flex items-center gap-2 whitespace-nowrap">
                    <i class="fa-solid fa-users-gear text-[11px]"></i>
                    Manajemen Pengguna
                </a>
                <a href="{{ route('admin.moderasi') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                    <i class="fa-solid fa-shield-halved text-[11px]"></i>
                    Moderasi
                </a>
            @elseif($role === 'guru')
                <a href="{{ route('admin.moderasi') }}" class="px-4 py-2.5 bg-gradient-to-b from-[#234134] to-[#172C23] hover:from-[#1A3328] hover:to-[#11221B] text-white text-xs font-bold rounded-xl transition-all flex items-center gap-2 whitespace-nowrap">
                    <i class="fa-solid fa-shield-halved text-[11px]"></i>
                    Moderasi Bahan
                    @if($pendingModerasi > 0)
                        <span class="ml-0.5 px-2 py-0.5 bg-amber-400 text-slate-950 rounded-full text-[10px] font-bold">
                            {{ $pendingModerasi }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('resep') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    Buat Resep
                </a>
            @else
                <a href="{{ route('resep') }}" class="px-4 py-2.5 bg-gradient-to-b from-[#234134] to-[#172C23] hover:from-[#1A3328] hover:to-[#11221B] text-white text-xs font-bold rounded-xl transition-all flex items-center gap-2 whitespace-nowrap">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    Buat Resep Baru
                </a>
            @endif
        </div>
    </div>

    <!-- ================= 2. STATS CARDS ROLE-AWARE ================= -->
    @if($role === 'admin')
        <!-- Admin Stats: 4 Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-purple-500 p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">TOTAL PENGGUNA</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $totalUsers }}</span>
                            <span class="text-xs text-slate-500 font-medium">Akun</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1.5 block">
                            {{ $totalGuru }} Guru • {{ $totalSiswa }} Siswa • {{ $totalAdmin }} Admin
                        </span>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-purple-50 to-purple-100/80 ring-1 ring-inset ring-purple-200/70 text-purple-600 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-solid fa-users text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-slate-600 p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">TOTAL RESEP RESMI</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $totalResep }}</span>
                            <span class="text-xs text-slate-500 font-medium">Resep</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1.5 block tabular-nums">Rata-rata: Rp {{ number_format($avgBiaya, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 ring-1 ring-inset ring-slate-200/80 text-slate-600 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-solid fa-book-bookmark text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-amber-500 p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">MODERASI BAHAN</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-2xl font-extrabold text-amber-600 tabular-nums">{{ $pendingModerasi }}</span>
                            <span class="text-xs text-slate-500 font-medium">Menunggu</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1.5 block">Pengajuan bahan dari siswa</span>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100/80 ring-1 ring-inset ring-amber-200/70 text-amber-600 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-solid fa-shield-halved text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-emerald-500 p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">MASTER BAHAN GLOBAL</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-2xl font-extrabold text-[#1E372C] tabular-nums">{{ $totalBahan }}</span>
                            <span class="text-xs text-slate-500 font-medium">Komponen</span>
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1.5 block">Tersinkronisasi ke HPP resep</span>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/80 ring-1 ring-inset ring-emerald-200/70 text-emerald-600 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-solid fa-cubes-stacked text-sm"></i>
                    </div>
                </div>
            </div>
        </div>

    @elseif($role === 'guru')
        <!-- Guru Stats: 3 Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-[#1E372C] p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-center gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">TOTAL RESEP PRAKTIKUM</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $totalResep }}</span>
                            <span class="text-xs text-slate-500 font-medium">Resep</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/80 ring-1 ring-inset ring-emerald-200/70 text-[#1E372C] flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-regular fa-folder-open text-base"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-amber-500 p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-center gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">PENGAJUAN PERLU MODERASI</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-2xl sm:text-3xl font-extrabold text-amber-600 tabular-nums">{{ $pendingModerasi }}</span>
                            <span class="text-xs text-slate-500 font-medium">Menunggu Verifikasi</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100/80 ring-1 ring-inset ring-amber-200/70 text-amber-600 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-solid fa-shield-halved text-base"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-sky-500 p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-center gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">RATA-RATA BIAYA RESEP</span>
                        <div class="mt-1.5">
                            <span class="text-2xl font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($avgBiaya, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-50 to-sky-100/80 ring-1 ring-inset ring-sky-200/70 text-sky-600 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-solid fa-receipt text-base"></i>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Siswa Stats: 3 Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-[#1E372C] p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-center gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">TOTAL RESEP AKTIF</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $totalResep }}</span>
                            <span class="text-xs text-slate-500 font-medium">Resep</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/80 ring-1 ring-inset ring-emerald-200/70 text-[#1E372C] flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-regular fa-folder-open text-base"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-sky-500 p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-center gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">RATA-RATA BIAYA PER RESEP</span>
                        <div class="mt-1.5">
                            <span class="text-2xl font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($avgBiaya, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-50 to-sky-100/80 ring-1 ring-inset ring-sky-200/70 text-sky-600 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-solid fa-receipt text-base"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200/85 border-t-[3px] border-t-amber-500 p-5 rounded-2xl shadow-card hover:-translate-y-0.5 hover:shadow-card-hover transition-all">
                <div class="flex justify-between items-center gap-3">
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase">BAHAN PALING SERING DIPAKAI</span>
                        <div class="mt-1.5">
                            <span class="text-base font-extrabold text-slate-900 line-clamp-1">{{ $bahanPopuler }}</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100/80 ring-1 ring-inset ring-amber-200/70 text-amber-600 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="fa-solid fa-box-open text-base"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ================= 3. SEARCH & CATEGORY FILTERS ================= -->
    <div class="space-y-3">
        @php
            $currentDashboardRoute = match($role) {
                'admin' => route('admin.dashboard'),
                'guru'  => route('guru.dashboard'),
                default => route('dashboard'),
            };
        @endphp
        <form method="GET" action="{{ $currentDashboardRoute }}" class="relative w-full">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs"></i>
            <input type="text" 
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari berdasarkan judul atau bahan hidangan..." 
                class="w-full pl-9 pr-20 py-2 bg-white border border-gray-200 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:border-[#1E372C] shadow-xs">
            @if(request('search'))
                <a href="{{ $currentDashboardRoute . (request('kategori') ? '?kategori=' . request('kategori') : '') }}" class="absolute right-3 top-2.5 text-xs text-gray-400 hover:text-gray-700">
                    <i class="fa-solid fa-xmark"></i> Bersihkan
                </a>
            @endif
        </form>

        <!-- Category Pills -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
            <a href="{{ $currentDashboardRoute . (request('search') ? '?search=' . request('search') : '') }}" 
               class="px-3 py-1.5 font-semibold rounded-xl whitespace-nowrap transition shadow-xs {{ !request('kategori') || request('kategori') == 'all' ? 'bg-[#1E372C] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Semua Kategori ({{ $totalResep }})
            </a>

            @php
                $myFavCount = auth()->check() ? auth()->user()->favoritResep()->count() : 0;
            @endphp
            <a href="{{ route('favorit.index') }}" 
               class="px-3 py-1.5 font-semibold rounded-xl whitespace-nowrap transition shadow-xs bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 flex items-center gap-1.5">
                <i class="fa-solid fa-heart text-[10px]"></i>
                <span>Resep Favorit ({{ $myFavCount }})</span>
            </a>

            @foreach($kategoriList as $kat)
                <a href="{{ $currentDashboardRoute . '?kategori=' . $kat->id . (request('search') ? '&search=' . request('search') : '') }}" 
                   class="px-3 py-1.5 font-medium rounded-xl whitespace-nowrap transition shadow-xs {{ request('kategori') == $kat->id ? 'bg-[#1E372C] text-white font-semibold' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                    {{ $kat->nama_kategori }} ({{ $kat->reseps_count }})
                </a>
            @endforeach
        </div>
    </div>

    <!-- ================= 4. RECIPE CATALOG GRID ================= -->
    @if($reseps->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($reseps as $resep)
                <div class="bg-white border border-slate-200/85 rounded-2xl overflow-hidden shadow-xs hover:shadow-[0_12px_30px_-8px_rgba(15,23,42,0.09)] hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <!-- Foto Header Card -->
                        <div class="relative h-44 w-full bg-slate-100 overflow-hidden">
                            <img src="{{ $resep->foto_url }}" 
                                 alt="{{ $resep->judul_resep }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/25 via-transparent to-transparent"></div>
                            
                            @if($resep->kategori)
                                <span class="absolute top-3 left-3 px-2.5 py-1 bg-white/95 backdrop-blur-md text-slate-800 font-bold text-[10px] rounded-full shadow-xs border border-white/60">
                                    {{ $resep->kategori->nama_kategori }}
                                </span>
                            @endif

                            <span class="absolute top-3 right-3 px-2.5 py-1 bg-slate-900/75 backdrop-blur-md text-white font-semibold text-[10px] rounded-full shadow-xs flex items-center gap-1">
                                <i class="fa-solid fa-boxes-packing text-[9px]"></i> {{ $resep->detailResep->count() }} Bahan
                            </span>
                        </div>

                        <!-- Info Resep -->
                        <div class="p-5 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-[11px] text-slate-400 font-medium">
                                <span class="inline-flex items-center gap-1"><i class="fa-solid fa-utensils text-[10px]"></i> {{ $resep->porsi }} Porsi</span>
                                <span>•</span>
                                <span class="inline-flex items-center gap-1 tabular-nums"><i class="fa-solid fa-calculator text-[10px]"></i> Rp {{ number_format($resep->biaya_per_porsi, 0, ',', '.') }}/porsi</span>
                            </div>

                            <h3 class="text-[15px] font-extrabold text-slate-900 tracking-tight leading-snug">
                                <a href="{{ route('resep.show', $resep->id) }}" class="hover:text-[#1E372C] transition-colors">
                                    {{ $resep->judul_resep }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $resep->deskripsi ?: 'Resep kalkulasi biaya bahan baku terstandar Chefonomics.' }}
                            </p>

                            <!-- Pembuat Resep & Cost Highlight Box -->
                            <div class="mt-3 p-3.5 bg-slate-50/80 border border-slate-100 rounded-xl flex justify-between items-center">
                                <div>
                                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">TOTAL BIAYA RESEP</div>
                                    <div class="text-base font-extrabold text-[#1E372C] mt-0.5 tabular-nums">
                                        Rp {{ number_format($resep->total_biaya, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">Oleh: {{ $resep->user?->name ?? 'Siswa Chefonomics' }}</div>
                                </div>
                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[10px] font-bold rounded-lg">
                                    Formula Baku
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions -->
                    <div class="p-4 pt-0 flex gap-2">
                        <a href="{{ route('resep.show', $resep->id) }}" class="flex-1 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1.5 shadow-xs">
                            <i class="fa-regular fa-eye text-[11px]"></i> Lihat Resep & Rincian
                        </a>
                        <form action="{{ route('favorit.toggle', $resep->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-9 h-9 border rounded-xl transition-all cursor-pointer flex items-center justify-center {{ $resep->isFavoritedBy(auth()->id()) ? 'border-rose-200 bg-rose-50 text-rose-500 hover:bg-rose-100' : 'border-slate-200 hover:bg-slate-50 text-slate-400 hover:text-rose-500' }}" title="{{ $resep->isFavoritedBy(auth()->id()) ? 'Hapus dari Favorit' : 'Simpan ke Favorit' }}">
                                <i class="fa-solid fa-heart text-xs"></i>
                            </button>
                        </form>
                        @if($resep->user_id === auth()->id() || (auth()->check() && auth()->user()->isAdmin()))
                            <a href="{{ route('resep.edit', $resep->id) }}" class="w-9 h-9 border border-slate-200 hover:bg-slate-50 text-slate-600 rounded-xl transition-all flex items-center justify-center" title="Edit Resep">
                                <i class="fa-regular fa-pen-to-square text-xs"></i>
                            </a>
                            <button type="button" 
                                onclick="openDeleteRecipeModal({{ $resep->id }}, '{{ addslashes($resep->judul_resep) }}')" 
                                class="w-9 h-9 border border-rose-200/80 hover:bg-rose-50 text-rose-600 rounded-xl transition-all flex items-center justify-center cursor-pointer" 
                                title="Hapus Resep">
                                <i class="fa-regular fa-trash-can text-xs"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- PAGINATION -->
        <div class="pt-4">
            {{ $reseps->links() }}
        </div>
    @else
        <!-- EMPTY STATE -->
        <div class="p-10 bg-white border border-gray-200 rounded-2xl text-center space-y-3 shadow-xs">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-[#1E372C] flex items-center justify-center mx-auto text-xl border border-emerald-100">
                <i class="fa-solid fa-kitchen-set"></i>
            </div>
            <div class="space-y-1">
                <h3 class="text-base font-bold text-slate-900">Belum Ada Resep Masakan</h3>
                <p class="text-xs text-gray-500 max-w-md mx-auto leading-relaxed">
                    Mulai hitung HPP dan estimasi harga hidangan kuliner Anda dengan membuat resep masakan pertama Anda.
                </p>
            </div>
            <div class="pt-2">
                <a href="{{ route('resep') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition shadow-xs">
                    <i class="fa-solid fa-plus"></i>
                    <span>Buat Resep Pertama Sekarang</span>
                </a>
            </div>
        </div>
    @endif

    <!-- ========================================== -->
    <!-- MODAL: KONFIRMASI HAPUS RESEP             -->
    <!-- ========================================== -->
    <div id="deleteRecipeModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity" role="dialog" aria-modal="true" aria-labelledby="deleteRecipeModalTitle">
        <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
            
            <div class="p-6 text-center space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto text-xl border border-rose-100">
                    <i class="fa-regular fa-trash-can"></i>
                </div>

                <div>
                    <h3 id="deleteRecipeModalTitle" class="text-base font-bold text-slate-900">Konfirmasi Hapus Resep</h3>
                    <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                        Apakah Anda yakin ingin menghapus resep masakan <strong id="delete_recipe_name" class="text-slate-900 font-semibold"></strong>?
                    </p>
                    <p class="text-[11px] text-rose-600 font-medium mt-1">
                        Resep yang sudah dihapus tidak dapat dipulihkan kembali dan seluruh data bahan serta instruksi akan ikut terhapus.
                    </p>
                </div>

                <form id="deleteRecipeForm" method="POST" action="" class="pt-2 flex items-center justify-center gap-2.5">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="closeDeleteRecipeModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-xs transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                        <span>Hapus Resep</span>
                    </button>
                </form>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
<script>
    function openDeleteRecipeModal(recipeId, recipeTitle) {
        const modal = document.getElementById('deleteRecipeModal');
        const form = document.getElementById('deleteRecipeForm');
        const nameSpan = document.getElementById('delete_recipe_name');

        if (form && nameSpan && modal) {
            form.action = '{{ url("/resep") }}/' + recipeId;
            nameSpan.textContent = '"' + recipeTitle + '"';
            modal.classList.remove('hidden');
        }
    }

    function closeDeleteRecipeModal() {
        const modal = document.getElementById('deleteRecipeModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    // Tutup modal jika tombol Escape ditekan
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteRecipeModal();
        }
    });

    // Tutup modal jika klik di area luar box modal
    document.getElementById('deleteRecipeModal')?.addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteRecipeModal();
        }
    });
</script>
@endpush
