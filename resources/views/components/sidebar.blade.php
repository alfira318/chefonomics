@php
    $user = auth()->user();
    $role = strtolower($user?->role ?? 'siswa');
    $isAdmin = $role === 'admin';
    $isGuru = $role === 'guru';
    $isSiswa = $role === 'siswa';

    $pendingModerasi = \App\Models\PengajuanBahan::where('status', 'menunggu')->count();
    $userFavCount = auth()->check() ? auth()->user()->favoritResep()->count() : 0;
    $totalUsersCount = \App\Models\User::whereIn('role', ['admin', 'guru'])->count();
@endphp

<aside class="lg:col-span-2 lg:sticky lg:top-[76px] lg:self-start space-y-4">

    @if($isAdmin)
        <!-- ================= NAVIGASI ADMIN ================= -->
        <div class="bg-white/95 border border-slate-200/80 rounded-2xl p-3.5 shadow-card space-y-4">
            <div>
                <div class="flex items-center justify-between px-1.5 mb-2.5">
                    <span class="text-[10px] font-bold text-slate-400 tracking-[0.08em] uppercase">NAVIGASI ADMIN</span>
                    <span class="text-[9px] font-bold px-1.5 py-0.5 bg-purple-100/80 text-purple-700 rounded-md">Admin v2.4</span>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-gauge-high text-xs w-4 text-center opacity-85"></i>
                        <span>Dashboard Admin</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('admin.users*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-users-gear text-xs w-4 text-center opacity-85"></i>
                            <span>Manajemen Pengguna</span>
                        </div>
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('admin.users*') ? 'bg-white/20 text-white' : 'bg-slate-200/70 text-slate-700' }}">
                            {{ $totalUsersCount }}
                        </span>
                    </a>
                    <a href="{{ route('resep') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('resep*') && !request()->routeIs('favorit*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-chalkboard-user text-xs w-4 text-center opacity-85"></i>
                        <span>Master Resep & Praktikum</span>
                    </a>
                    <a href="{{ route('favorit.index') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('favorit*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-heart text-xs w-4 text-center {{ request()->routeIs('favorit*') ? 'text-rose-300' : 'text-rose-500' }}"></i>
                            <span>Resep Favorit</span>
                        </div>
                        @if($userFavCount > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('favorit*') ? 'bg-rose-400 text-slate-950' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $userFavCount }}
                            </span>
                        @endif
                    </a>
                </nav>
            </div>

            <!-- RUANG KENDALI SISTEM -->
            <div class="pt-3 border-t border-slate-100">
                <div class="text-[10px] font-bold text-slate-400 tracking-[0.08em] uppercase px-1.5 mb-2">
                    RUANG KENDALI SISTEM
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('admin.moderasi') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('admin.moderasi*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-shield-halved text-xs w-4 text-center opacity-85"></i>
                            <span>Moderasi Bahan Baku</span>
                        </div>
                        @if($pendingModerasi > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('admin.moderasi*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-800' }}">
                                {{ $pendingModerasi }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('master-harga') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('master-harga*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-database text-xs w-4 text-center opacity-85"></i>
                        <span>Master Harga Global</span>
                    </a>
                    <a href="{{ route('guru.distribusi.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('guru.distribusi*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-truck-fast text-xs w-4 text-center opacity-85"></i>
                        <span>Distribusi & Penjualan</span>
                    </a>
                </nav>
            </div>
        </div>

    @elseif($isGuru)
        <!-- ================= NAVIGASI GURU ================= -->
        <div class="bg-white/95 border border-slate-200/80 rounded-2xl p-3.5 shadow-card space-y-4">
            <div>
                <div class="flex items-center justify-between px-1.5 mb-2.5">
                    <span class="text-[10px] font-bold text-slate-400 tracking-[0.08em] uppercase">NAVIGASI GURU</span>
                    <span class="text-[9px] font-bold px-1.5 py-0.5 bg-emerald-100/80 text-[#1E372C] rounded-md">Guru v2.4</span>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('guru.dashboard') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-chart-pie text-xs w-4 text-center opacity-85"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('guru.produksi.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('guru.produksi*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-clipboard-list text-xs w-4 text-center opacity-85"></i>
                        <span>Riwayat Produksi Siswa</span>
                    </a>
                    <a href="{{ route('guru.distribusi.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('guru.distribusi*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-truck-fast text-xs w-4 text-center opacity-85"></i>
                        <span>Distribusi Produk</span>
                    </a>
                    <a href="{{ route('guru.keuangan.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('guru.keuangan*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-wallet text-xs w-4 text-center opacity-85"></i>
                        <span>Pemasukan & Pengeluaran</span>
                    </a>
                    <a href="{{ route('guru.laporan.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('guru.laporan*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-file-invoice-dollar text-xs w-4 text-center opacity-85"></i>
                        <span>Laporan Keuangan</span>
                    </a>
                </nav>
            </div>

            <!-- RUANG KERJA GURU -->
            <div class="pt-3 border-t border-slate-100">
                <div class="text-[10px] font-bold text-slate-400 tracking-[0.08em] uppercase px-1.5 mb-2">
                    RUANG KERJA GURU
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('admin.moderasi') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('admin.moderasi*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-shield-halved text-xs w-4 text-center opacity-85"></i>
                            <span>Moderasi Bahan Baku</span>
                        </div>
                        @if($pendingModerasi > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('admin.moderasi*') ? 'bg-amber-400 text-slate-950' : 'bg-amber-100 text-amber-800' }}">
                                {{ $pendingModerasi }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('master-harga') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('master-harga*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-database text-xs w-4 text-center opacity-85"></i>
                        <span>Master Harga Global</span>
                    </a>
                    <a href="{{ route('resep') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('resep*') && !request()->routeIs('favorit*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-chalkboard-user text-xs w-4 text-center opacity-85"></i>
                        <span>Kelas & Praktikum</span>
                    </a>
                    <a href="{{ route('favorit.index') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('favorit*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-heart text-xs w-4 text-center {{ request()->routeIs('favorit*') ? 'text-rose-300' : 'text-rose-500' }}"></i>
                            <span>Resep Favorit</span>
                        </div>
                        @if($userFavCount > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('favorit*') ? 'bg-rose-400 text-slate-950' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $userFavCount }}
                            </span>
                        @endif
                    </a>
                </nav>
            </div>
        </div>

    @else
        <!-- ================= NAVIGASI SISWA ================= -->
        <div class="bg-white/95 border border-slate-200/80 rounded-2xl p-3.5 shadow-card space-y-4">
            <div>
                <div class="flex items-center justify-between px-1.5 mb-2.5">
                    <span class="text-[10px] font-bold text-slate-400 tracking-[0.08em] uppercase">NAVIGASI SISWA</span>
                    <span class="text-[9px] font-bold px-1.5 py-0.5 bg-sky-100/80 text-sky-700 rounded-md">Siswa v2.4</span>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-chart-pie text-xs w-4 text-center opacity-85"></i>
                        <span>Dashboard & Resep Saya</span>
                    </a>
                    <a href="{{ route('resep') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('resep*') && !request()->routeIs('favorit*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-calculator text-xs w-4 text-center opacity-85"></i>
                        <span>Buat Resep & Kalkulator HPP</span>
                    </a>
                    <a href="{{ route('produksi.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('produksi*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-clipboard-list text-xs w-4 text-center opacity-85"></i>
                        <span>Riwayat Produksi</span>
                    </a>
                    <a href="{{ route('favorit.index') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('favorit*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-heart text-xs w-4 text-center {{ request()->routeIs('favorit*') ? 'text-rose-300' : 'text-rose-500' }}"></i>
                            <span>Resep Favorit</span>
                        </div>
                        @if($userFavCount > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('favorit*') ? 'bg-rose-400 text-slate-950' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $userFavCount }}
                            </span>
                        @endif
                    </a>
                </nav>
            </div>

            <!-- RUANG KERJA SISWA -->
            <div class="pt-3 border-t border-slate-100">
                <div class="text-[10px] font-bold text-slate-400 tracking-[0.08em] uppercase px-1.5 mb-2">
                    RUANG KERJA SISWA
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('master-harga') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('master-harga*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                        <i class="fa-solid fa-database text-xs w-4 text-center opacity-85"></i>
                        <span>Master Harga Global</span>
                    </a>
                </nav>
            </div>
        </div>
    @endif

    <!-- ================= REFERENSI BAKU (BERSAMA) ================= -->
    <div class="bg-white/95 border border-slate-200/80 rounded-2xl p-3.5 shadow-card space-y-3">
        <div>
            <div class="text-[10px] font-bold text-slate-400 tracking-[0.08em] uppercase px-1.5 mb-2">
                REFERENSI BAKU
            </div>
            <nav class="space-y-1">
                <a href="{{ route('panduan-harga') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold rounded-xl transition-all duration-150 {{ request()->routeIs('panduan-harga*') ? 'bg-gradient-to-b from-[#234134] to-[#193026] text-white shadow-[0_3px_10px_rgba(30,55,44,0.24),inset_0_1px_0_rgba(255,255,255,0.16)]' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <i class="fa-solid fa-book-open text-xs w-4 text-center opacity-85"></i>
                    <span>Panduan Standar Biaya</span>
                </a>
            </nav>
        </div>

        <!-- SINKRONISASI LAB CARD -->
        <div class="p-3 bg-gradient-to-br from-slate-50 to-emerald-50/50 border border-emerald-200/60 rounded-xl space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-800">Sinkronisasi Lab</span>
                <span class="inline-flex items-center gap-1 text-[9px] font-bold px-2 py-0.5 bg-white text-emerald-700 border border-emerald-200 rounded-full shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                </span>
            </div>
            <p class="text-[10px] text-slate-500 leading-relaxed">
                Data standar biaya dan harga bahan terhubung otomatis.
            </p>
        </div>
    </div>

</aside>
