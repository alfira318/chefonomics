@extends('layout.app')

@section('title', 'Resep Favorit Saya | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. HEADER ROW: Breadcrumb & Sinkronisasi Info -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Resep Favorit</span>
        </div>
        <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5 text-slate-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                Sinkronisasi Bahan Baku Lab Aktif
            </span>
            <span class="text-gray-400 border-l border-gray-200 pl-4">
                Mata Uang: <strong class="text-slate-700 font-semibold">IDR (Rp)</strong>
            </span>
        </div>
    </div>

    <!-- 2. HERO TITLE CARD -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wider uppercase bg-rose-50 text-rose-700 border border-rose-200 mb-2">
                <i class="fa-solid fa-heart text-[9px]"></i>
                <span>KOLEKSI PRIBADI • RESEP TERSIMPAN</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Resep Favorit Saya
            </h1>
            <p class="text-xs md:text-sm text-gray-500 mt-1 max-w-2xl leading-relaxed">
                Kumpulan resep masakan dan formula kalkulasi HPP yang telah Anda tandai sebagai favorit untuk kemudahan akses dan acuan praktikum.
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('dashboard') }}" class="px-4 py-2.5 bg-gray-50 hover:bg-gray-100 text-gray-700 text-xs font-semibold rounded-xl border border-gray-200 transition flex items-center gap-2 shadow-2xs">
                <i class="fa-solid fa-compass text-xs text-gray-500"></i>
                <span>Jelajahi Semua Resep</span>
            </a>
            <a href="{{ route('resep') }}" class="px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-semibold rounded-xl transition flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Buat Resep Baru</span>
            </a>
        </div>
    </div>

    <!-- 3. SEARCH & CATEGORY FILTER BAR -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-4 shadow-xs space-y-3">
        <!-- Form Pencarian -->
        <form action="{{ route('favorit.index') }}" method="GET" class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari dalam resep favorit..." 
                class="w-full pl-9 pr-20 py-2 bg-gray-50/60 hover:bg-white focus:bg-white text-xs text-slate-800 placeholder-gray-400 rounded-xl border border-gray-200 focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition"
            />
            @if(request('search'))
                <a href="{{ route('favorit.index', ['kategori' => request('kategori')]) }}" class="absolute inset-y-0 right-14 pr-2 flex items-center text-xs text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
            <button type="submit" class="absolute inset-y-1 right-1 px-3 bg-[#1E372C] text-white text-xs font-semibold rounded-lg hover:bg-[#15271F] transition">
                Cari
            </button>
        </form>

        <!-- Category Pills -->
        @if($kategoriList->count() > 0)
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs scrollbar-none">
                <a href="{{ route('favorit.index', ['search' => request('search')]) }}" 
                   class="px-3 py-1.5 font-semibold rounded-xl whitespace-nowrap transition border {{ !request('kategori') || request('kategori') == 'all' ? 'bg-[#1E372C] text-white border-[#1E372C] shadow-xs' : 'bg-gray-50 border-gray-200 text-gray-600 hover:bg-gray-100 hover:text-slate-900' }}">
                    Semua Favorit ({{ $totalFavorit }})
                </a>

                @foreach($kategoriList as $kat)
                    <a href="{{ route('favorit.index', ['kategori' => $kat->id, 'search' => request('search')]) }}" 
                       class="px-3 py-1.5 font-medium rounded-xl whitespace-nowrap transition border {{ request('kategori') == $kat->id ? 'bg-[#1E372C] text-white border-[#1E372C] font-semibold shadow-xs' : 'bg-gray-50 border-gray-200 text-gray-600 hover:bg-gray-100 hover:text-slate-900' }}">
                        {{ $kat->nama_kategori }} ({{ $kat->reseps_count }})
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 4. RECIPE GRID -->
    @if($reseps->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($reseps as $resep)
                <div class="bg-white border border-slate-200/85 rounded-2xl overflow-hidden shadow-xs hover:shadow-[0_12px_30px_-8px_rgba(15,23,42,0.09)] hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <!-- Foto Header Card -->
                        <div class="relative h-44 w-full bg-slate-100 overflow-hidden">
                            <img src="{{ $resep->foto_url }}" 
                                 alt="{{ $resep->judul_resep }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 via-transparent to-transparent"></div>
                            
                            @if($resep->kategori)
                                <span class="absolute top-3 left-3 px-2.5 py-1 bg-white/95 backdrop-blur-md text-slate-800 font-bold text-[10px] rounded-full shadow-xs border border-white/60">
                                    {{ $resep->kategori->nama_kategori }}
                                </span>
                            @endif

                            <!-- Quick Unfavorite Button -->
                            <form action="{{ route('favorit.toggle', $resep->id) }}" method="POST" class="absolute top-3 right-3 z-10">
                                @csrf
                                <button type="submit" class="w-8 h-8 rounded-full bg-white/95 backdrop-blur-md text-rose-500 hover:bg-rose-50 hover:scale-110 flex items-center justify-center shadow-xs transition cursor-pointer" title="Hapus dari Favorit">
                                    <i class="fa-solid fa-heart text-xs"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Info Resep -->
                        <div class="p-5 space-y-2.5">
                            <div class="flex items-center gap-3 text-[11px] text-slate-400 font-medium">
                                <span><i class="fa-solid fa-utensils mr-1"></i> {{ $resep->porsi }} Porsi</span>
                                <span>•</span>
                                <span><i class="fa-solid fa-boxes-packing mr-1"></i> {{ $resep->detailResep->count() }} Bahan</span>
                            </div>

                            <h3 class="text-[15px] font-extrabold text-slate-900 tracking-tight leading-snug">
                                <a href="{{ route('resep.show', $resep->id) }}" class="hover:text-[#1E372C] transition">
                                    {{ $resep->judul_resep }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $resep->deskripsi ?: 'Resep kalkulasi biaya bahan baku terstandar Chefonomics.' }}
                            </p>

                            <!-- Cost Highlight Box -->
                            <div class="mt-3 p-3.5 bg-slate-50/80 border border-slate-100 rounded-xl flex justify-between items-center">
                                <div>
                                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">TOTAL BIAYA</div>
                                    <div class="text-sm font-extrabold text-[#1E372C] mt-0.5 tabular-nums">
                                        Rp {{ number_format($resep->total_biaya, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">PER PORSI</div>
                                    <div class="text-sm font-bold text-slate-800 mt-0.5 tabular-nums">
                                        Rp {{ number_format($resep->biaya_per_porsi, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions -->
                    <div class="p-4 pt-0 flex gap-2">
                        <a href="{{ route('resep.show', $resep->id) }}" class="flex-1 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-1.5 shadow-xs">
                            <i class="fa-regular fa-eye text-[11px]"></i> Lihat Rincian Resep
                        </a>
                        <form action="{{ route('favorit.toggle', $resep->id) }}" method="POST" onsubmit="return confirm('Hapus resep ini dari daftar favorit Anda?')">
                            @csrf
                            <button type="submit" class="w-9 h-9 border border-rose-200/80 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl transition cursor-pointer flex items-center justify-center" title="Hapus dari Favorit">
                                <i class="fa-solid fa-heart-crack text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- PAGINATION -->
        <div class="pt-4">
            {{ $reseps->links('vendor.pagination.chefonomics') }}
        </div>
    @else
        <!-- EMPTY STATE -->
        <div class="p-12 bg-white border border-gray-200/90 rounded-2xl text-center space-y-3 shadow-xs">
            <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center mx-auto text-2xl border border-rose-100">
                <i class="fa-regular fa-heart"></i>
            </div>
            <div class="space-y-1">
                <h3 class="text-base font-bold text-slate-900">Belum Ada Resep Favorit</h3>
                <p class="text-xs text-gray-500 max-w-md mx-auto leading-relaxed">
                    Anda belum menyimpan resep apapun ke dalam daftar favorit. Buka katalog resep di dashboard atau halaman detail resep dan klik ikon hati untuk menyimpannya di sini.
                </p>
            </div>
            <div class="pt-3">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition shadow-xs">
                    <i class="fa-solid fa-compass"></i>
                    <span>Jelajahi Katalog Resep Sekarang</span>
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
