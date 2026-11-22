@extends('layout.app')

@section('title', 'Dashboard & Resep Saya | Chefonomics')

@section('content')

    <!-- BANNER WELCOME -->
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-[10px] font-semibold px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-md">
                    ● Semester Ganjil 2024/2025
                </span>
                <span class="text-[10px] font-semibold px-2 py-0.5 bg-gray-100 text-gray-600 rounded-md capitalize">
                    Peran: {{ auth()->user()->role ?? 'Siswa' }}
                </span>
            </div>
            <h2 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">
                Halo, {{ auth()->user()->name ?? 'Chef' }}! Siap menghitung total biaya resep hari ini?
            </h2>
            <p class="text-xs text-gray-500 mt-1 max-w-2xl leading-relaxed">
                Pantau total pengeluaran belanja bahan, kelola resep aktif, dan hitung estimasi total biaya pembuatan hidangan secara praktis.
            </p>
        </div>

        <div class="flex items-center gap-2.5 w-full md:w-auto">
            <a href="{{ route('resep') }}" class="px-4 py-2 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                <i class="fa-solid fa-plus"></i>
                Buat Resep Baru
            </a>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <!-- Card 1 -->
        <div class="bg-white border border-gray-200 p-4 rounded-2xl shadow-xs relative overflow-hidden">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase">TOTAL RESEP AKTIF</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <span class="text-2xl font-bold text-slate-900">{{ $totalResep }}</span>
                        <span class="text-xs text-gray-500 font-medium">Resep</span>
                    </div>
                </div>
                <div class="p-2 bg-gray-50 rounded-xl border border-gray-100 text-gray-500">
                    <i class="fa-regular fa-folder-open text-xs"></i>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-gray-200 p-4 rounded-2xl shadow-xs relative overflow-hidden">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase">RATA-RATA BIAYA PER RESEP</span>
                    <div class="mt-1">
                        <span class="text-2xl font-bold text-slate-900">Rp {{ number_format($avgBiaya, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="p-2 bg-gray-50 rounded-xl border border-gray-100 text-gray-500">
                    <i class="fa-solid fa-receipt text-xs"></i>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-gray-200 p-4 rounded-2xl shadow-xs relative overflow-hidden">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase">BAHAN PALING SERING DIPAKAI</span>
                    <div class="mt-1">
                        <span class="text-base font-bold text-slate-900 line-clamp-1">{{ $bahanPopuler }}</span>
                    </div>
                </div>
                <div class="p-2 bg-gray-50 rounded-xl border border-gray-100 text-gray-500">
                    <i class="fa-solid fa-box-open text-xs"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- SEARCH & CATEGORY FILTERS -->
    <div class="space-y-3">
        <form method="GET" action="{{ route('dashboard') }}" class="relative w-full">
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
                <a href="{{ route('dashboard', ['kategori' => request('kategori')]) }}" class="absolute right-3 top-2.5 text-xs text-gray-400 hover:text-gray-700">
                    <i class="fa-solid fa-xmark"></i> Bersihkan
                </a>
            @endif
        </form>

        <!-- Category Pills -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
            <a href="{{ route('dashboard', ['search' => request('search')]) }}" 
               class="px-3 py-1.5 font-semibold rounded-xl whitespace-nowrap transition shadow-xs {{ !request('kategori') || request('kategori') == 'all' ? 'bg-[#1E372C] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Semua Kategori ({{ $totalResep }})
            </a>

            @foreach($kategoriList as $kat)
                <a href="{{ route('dashboard', ['kategori' => $kat->id, 'search' => request('search')]) }}" 
                   class="px-3 py-1.5 font-medium rounded-xl whitespace-nowrap transition shadow-xs {{ request('kategori') == $kat->id ? 'bg-[#1E372C] text-white font-semibold' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                    {{ $kat->nama_kategori }} ({{ $kat->reseps_count }})
                </a>
            @endforeach
        </div>
    </div>

    <!-- RECIPE CATALOG GRID -->
    @if($reseps->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($reseps as $resep)
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between group">
                    <div>
                        <!-- Foto Header Card -->
                        <div class="relative h-44 w-full bg-gray-100 overflow-hidden">
                            <img src="{{ $resep->foto_url }}" 
                                 alt="{{ $resep->judul_resep }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            
                            @if($resep->kategori)
                                <span class="absolute top-3 left-3 px-2.5 py-1 bg-white/95 backdrop-blur-sm text-slate-800 font-bold text-[10px] rounded-lg shadow-xs">
                                    {{ $resep->kategori->nama_kategori }}
                                </span>
                            @endif

                            <span class="absolute top-3 right-3 px-2.5 py-1 bg-slate-900/80 backdrop-blur-sm text-white font-semibold text-[10px] rounded-lg shadow-xs flex items-center gap-1">
                                <i class="fa-solid fa-boxes-packing text-[9px]"></i> {{ $resep->detailResep->count() }} Bahan
                            </span>
                        </div>

                        <!-- Info Resep -->
                        <div class="p-4 space-y-2">
                            <div class="flex items-center gap-3 text-[11px] text-gray-400 font-medium">
                                <span><i class="fa-solid fa-utensils text-gray-400 mr-1"></i> Hasil: {{ $resep->porsi }} Porsi</span>
                                <span>•</span>
                                <span><i class="fa-solid fa-calculator text-gray-400 mr-1"></i> Rp {{ number_format($resep->biaya_per_porsi, 0, ',', '.') }}/porsi</span>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 tracking-tight leading-snug">
                                <a href="{{ route('resep.show', $resep->id) }}" class="hover:text-[#1E372C] transition">
                                    {{ $resep->judul_resep }}
                                </a>
                            </h3>

                            <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                {{ $resep->deskripsi ?: 'Resep kalkulasi biaya bahan baku terstandar Chefonomics.' }}
                            </p>

                            <!-- Cost Highlight Box -->
                            <div class="mt-3 p-3 bg-gray-50 border border-gray-100 rounded-xl flex justify-between items-center">
                                <div>
                                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">TOTAL BIAYA RESEP</div>
                                    <div class="text-base font-extrabold text-[#1E372C] mt-0.5">
                                        Rp {{ number_format($resep->total_biaya, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[9px] text-gray-400">Estimasi biaya 1 resep</div>
                                </div>
                                <span class="px-2 py-1 bg-emerald-100/70 text-emerald-800 text-[10px] font-bold rounded-md">
                                    Formula Baku
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions -->
                    <div class="p-4 pt-0 flex gap-2">
                        <a href="{{ route('resep.show', $resep->id) }}" class="flex-1 py-2 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-semibold rounded-xl transition flex items-center justify-center gap-1.5 shadow-xs">
                            <i class="fa-regular fa-eye"></i> Lihat Resep & Rincian
                        </a>
                        <a href="{{ route('resep.edit', $resep->id) }}" class="p-2 border border-gray-200 hover:bg-gray-50 text-gray-600 rounded-xl transition" title="Edit Resep">
                            <i class="fa-regular fa-pen-to-square text-xs"></i>
                        </a>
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

@endsection
