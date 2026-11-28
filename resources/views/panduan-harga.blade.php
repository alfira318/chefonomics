@extends('layout.app')

@section('title', 'Panduan Standar Biaya | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. HEADER ROW: Breadcrumb & Sinkronisasi Info -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Panduan Standar Biaya</span>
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
    <div class="bg-white border border-gray-200/90 rounded-2xl p-6 shadow-xs">
        <div class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wider uppercase bg-[#E8F5E9] text-[#1E372C] border border-[#C8E6C9] mb-2">
            REFERENSI BAKU • AKSES SISWA & GURU
        </div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
            Panduan Standar Biaya
        </h1>
        <p class="text-xs md:text-sm text-gray-500 mt-1 max-w-3xl leading-relaxed">
            Gunakan acuan biaya yang konsisten untuk menyusun HPP resep, praktikum, dan evaluasi produksi.
        </p>
    </div>

    <!-- 3. KATEGORI STANDAR BIAYA (Bahan Baku & Overhead Saja) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Card 1: Bahan Baku -->
        <div class="bg-white border border-gray-200/90 rounded-2xl p-5 shadow-xs flex flex-col justify-between hover:border-emerald-300 transition">
            <div>
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-800 text-sm">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-medium bg-gray-100 text-gray-600">
                        per kg / liter
                    </span>
                </div>
                <div class="flex items-center justify-between mt-3.5">
                    <h3 class="font-bold text-sm text-slate-900">Bahan Baku</h3>
                    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">{{ $totalBahanBaku }} item</span>
                </div>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Bahan utama dan pelengkap yang habis dalam proses produksi kuliner.
                </p>
            </div>
        </div>

        <!-- Card 2: Overhead -->
        <div class="bg-white border border-gray-200/90 rounded-2xl p-5 shadow-xs flex flex-col justify-between hover:border-emerald-300 transition">
            <div>
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-800 text-sm">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-medium bg-gray-100 text-gray-600">
                        alokasi % / batch
                    </span>
                </div>
                <div class="flex items-center justify-between mt-3.5">
                    <h3 class="font-bold text-sm text-slate-900">Overhead</h3>
                    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">{{ $totalOverhead }} item</span>
                </div>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Utilitas, penyusutan peralatan dapur, dan biaya operasional penunjang praktikum.
                </p>
            </div>
        </div>

    </div>

    <!-- 4. TABEL DAFTAR STANDAR BIAYA (Real Data from Database) -->
    <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
        
        <!-- Table Header Info Bar -->
        <div class="px-6 py-4 border-b border-gray-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-base text-slate-900">Daftar Standar Biaya</h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Berlaku untuk semester ganjil 2026/2027 • Data tersinkronisasi langsung dari database
                </p>
            </div>
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    {{ $totalAktif }} komponen aktif
                </span>
            </div>
        </div>

        <!-- Table Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-200 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-6">KOMPONEN</th>
                        <th class="py-3.5 px-4">KATEGORI</th>
                        <th class="py-3.5 px-4">SATUAN</th>
                        <th class="py-3.5 px-4">STANDAR BIAYA</th>
                        <th class="py-3.5 px-6">KETERANGAN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($standarBiayaList as $item)
                        @php
                            $formattedHarga = 'Rp ' . number_format($item->standar_biaya, 0, ',', '.');
                            $badgeColor = $item->kategori === 'Bahan Baku' 
                                ? 'bg-emerald-50 text-emerald-800 border-emerald-200/60' 
                                : 'bg-blue-50 text-blue-800 border-blue-200/60';
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition group">
                            
                            <!-- 1. KOMPONEN -->
                            <td class="py-3.5 px-6">
                                <span class="font-bold text-slate-900 text-xs group-hover:text-[#1E372C] transition">
                                    {{ $item->komponen }}
                                </span>
                            </td>

                            <!-- 2. KATEGORI -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badgeColor }}">
                                    {{ $item->kategori }}
                                </span>
                            </td>

                            <!-- 3. SATUAN -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-gray-600 text-xs">
                                {{ $item->satuan }}
                            </td>

                            <!-- 4. STANDAR BIAYA -->
                            <td class="py-3.5 px-4 whitespace-nowrap font-bold text-slate-900 text-xs">
                                {{ $formattedHarga }}
                            </td>

                            <!-- 5. KETERANGAN -->
                            <td class="py-3.5 px-6 text-gray-500 text-xs">
                                {{ $item->keterangan ?? '-' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-gray-400 text-xs">
                                <i class="fa-regular fa-folder-open text-2xl text-gray-300 block mb-2"></i>
                                Belum ada data standar biaya di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <!-- 5. INFO BANNER: CARA MENGGUNAKAN STANDAR BIAYA -->
    <div class="bg-[#EAF7EE] border border-[#C8E8D2] rounded-2xl p-5 flex items-start gap-3.5 shadow-xs">
        <div class="w-9 h-9 rounded-xl bg-white border border-[#B5E7C1] flex items-center justify-center text-[#1E372C] text-sm shrink-0 shadow-2xs">
            <i class="fa-regular fa-lightbulb"></i>
        </div>
        <div class="text-xs">
            <h4 class="font-bold text-slate-900 mb-0.5">Cara menggunakan standar biaya</h4>
            <p class="text-gray-600 leading-relaxed">
                Pilih standar sesuai kategori dan satuan, kalikan dengan kuantitas resep, lalu tinjau selisih terhadap harga aktual. Gunakan harga aktual bila sudah diverifikasi; standar ini berfungsi sebagai acuan saat data harga belum tersedia.
            </p>
        </div>
    </div>

</div>
@endsection
