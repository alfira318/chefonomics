@extends('layout.app')

@section('title', 'Riwayat Produksi Siswa | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMB & SINKRONISASI -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Riwayat Produksi Siswa</span>
        </div>
        <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5 text-slate-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                Monitoring Produksi Praktikum
            </span>
            <span class="text-gray-400 border-l border-gray-200 pl-4">
                Peran: <strong class="text-emerald-700 font-semibold">Guru Pengajar</strong>
            </span>
        </div>
    </div>

    <!-- 2. HEADER TITLE -->
    <div class="relative overflow-hidden bg-gradient-to-br from-white via-white to-[#EEF6F1] border border-slate-200/90 rounded-2xl p-6 shadow-card flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="absolute -right-12 -top-12 w-44 h-44 bg-emerald-500/5 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase bg-emerald-50 text-[#1E372C] border border-emerald-200/80 mb-2.5 shadow-2xs">
                <i class="fa-solid fa-clipboard-list text-[10px]"></i> MONITORING PRODUKSI • GURU
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Riwayat Produksi Siswa
            </h1>
            <p class="text-xs md:text-sm text-slate-500 mt-1.5 max-w-2xl leading-relaxed">
                Lihat seluruh catatan kegiatan produksi olahan kuliner yang dicatat oleh siswa berdasarkan formula resep mereka.
            </p>
        </div>
    </div>

    <!-- 3. STATS CARDS (MODERN MULTI-DIMENSIONAL ELEVATION) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <!-- Total Kegiatan Produksi -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-[#1E372C] via-emerald-500 to-[#1E372C]"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    TOTAL KEGIATAN
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1E372C] to-[#2E5544] text-white flex items-center justify-center shadow-[0_4px_12px_rgba(30,55,44,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-clipboard-list text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums">
                    {{ $totalActivities }}
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-regular fa-circle-check text-emerald-600 text-[11px]"></i>
                    <span>Aktivitas produksi siswa tercatat</span>
                </p>
            </div>
        </div>

        <!-- Total Porsi/Unit Diproduksi -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-sky-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-sky-500 via-blue-500 to-sky-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                    TOTAL PRODUKSI
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(14,165,233,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-boxes-stacked text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-emerald-700 tracking-tight tabular-nums flex items-baseline gap-1.5">
                    {{ number_format($totalQuantity, 0, ',', '.') }}
                    <span class="text-xs font-semibold text-slate-400">porsi / unit</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-utensils text-sky-600 text-[10px]"></i>
                    <span>Total seluruh porsi diproduksi</span>
                </p>
            </div>
        </div>

        <!-- Jumlah Siswa -->
        <div class="relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/90 shadow-[0_4px_20px_-4px_rgba(15,23,42,0.06),0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_12px_28px_-6px_rgba(15,23,42,0.1),0_4px_12px_rgba(15,23,42,0.05)] hover:-translate-y-1 transition-all duration-300 group flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-500/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500 pointer-events-none"></div>
            <div class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-purple-500 via-indigo-500 to-purple-600"></div>

            <div class="relative z-10 flex items-start justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-slate-50 text-slate-700 border border-slate-200/80 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                    SISWA AKTIF
                </span>
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 text-white flex items-center justify-center shadow-[0_4px_12px_rgba(168,85,247,0.25)] ring-2 ring-white shrink-0 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-users text-sm"></i>
                </div>
            </div>

            <div class="relative z-10 mt-3">
                <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums flex items-baseline gap-1.5">
                    {{ $distinctStudents }}
                    <span class="text-xs font-semibold text-slate-400">siswa</span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-graduation-cap text-purple-600 text-[10px]"></i>
                    <span>Telah mencatat riwayat produksi</span>
                </p>
            </div>
        </div>

    </div>

    <!-- 4. SEARCH & FILTER BAR -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('guru.produksi.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa atau nama resep..." class="w-full pl-9 pr-3 py-2.5 text-xs border border-gray-200 rounded-xl focus:ring-1 focus:ring-[#1E372C] focus:border-[#1E372C] outline-none transition">
            </div>
            <div class="relative">
                <i class="fa-regular fa-calendar absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="date" name="date" value="{{ request('date') }}" class="pl-9 pr-3 py-2.5 text-xs border border-gray-200 rounded-xl focus:ring-1 focus:ring-[#1E372C] focus:border-[#1E372C] outline-none transition w-full sm:w-auto">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-xs cursor-pointer whitespace-nowrap">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>Filter</span>
                </button>
                @if(request('search') || request('date'))
                    <a href="{{ route('guru.produksi.index') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition flex items-center gap-1.5 cursor-pointer whitespace-nowrap">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 5. TABEL DATA PRODUKSI -->
    @if($productions->count() > 0)
        <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-200">
                            <th class="text-left px-5 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">No</th>
                            <th class="text-left px-5 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Nama Siswa</th>
                            <th class="text-left px-5 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Resep / Produk</th>
                            <th class="text-left px-5 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Tanggal</th>
                            <th class="text-center px-5 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Jumlah</th>
                            <th class="text-left px-5 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Catatan</th>
                            <th class="text-center px-5 py-3 font-bold text-gray-500 uppercase tracking-wider text-[10px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($productions as $index => $production)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-5 py-3.5 text-gray-500 font-medium">
                                    {{ $productions->firstItem() + $index }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-lg bg-emerald-50 text-[#1E372C] flex items-center justify-center text-xs font-bold border border-emerald-100 shrink-0">
                                            {{ strtoupper(substr($production->user?->name ?? 'S', 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-semibold text-slate-800 block">{{ $production->user?->name ?? 'Siswa' }}</span>
                                            <span class="text-[10px] text-gray-400">{{ $production->user?->email ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-semibold text-slate-800">{{ $production->resep?->judul_resep ?? '-' }}</span>
                                    @if($production->resep?->kategori)
                                        <span class="block text-[10px] text-gray-400">{{ $production->resep->kategori->nama_kategori }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-gray-600">
                                    {{ $production->production_date ? $production->production_date->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 bg-emerald-50 text-[#1E372C] text-xs font-bold rounded-lg border border-emerald-100">
                                        {{ $production->quantity }}
                                    </span>
                                    <span class="block text-[10px] text-gray-400 mt-1">
                                        Terdistribusi: {{ $production->distributed_quantity }} • Sisa: <strong class="{{ $production->remaining_quantity > 0 ? 'text-emerald-700' : 'text-gray-500' }}">{{ $production->remaining_quantity }}</strong>
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-gray-500 max-w-[180px]">
                                    @if($production->notes)
                                        <span class="truncate block" title="{{ $production->notes }}">{{ Str::limit($production->notes, 40) }}</span>
                                    @else
                                        <span class="text-gray-300 italic">Tidak ada catatan</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($production->remaining_quantity > 0)
                                            <a href="{{ route('guru.distribusi.index', ['production_id' => $production->id]) }}"
                                                class="px-2.5 py-1.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-[11px] font-semibold rounded-lg transition inline-flex items-center gap-1 shadow-xs"
                                                title="Distribusikan produk ini">
                                                <i class="fa-solid fa-truck-fast text-[10px]"></i>
                                                <span>Distribusikan</span>
                                            </a>
                                        @endif
                                        <button type="button"
                                            onclick="openDetailModal({{ json_encode([
                                                'id' => $production->id,
                                                'student_name' => $production->user?->name ?? 'Siswa',
                                                'student_email' => $production->user?->email ?? '-',
                                                'recipe_name' => $production->resep?->judul_resep ?? '-',
                                                'recipe_category' => $production->resep?->kategori?->nama_kategori ?? '-',
                                                'production_date' => $production->production_date ? $production->production_date->translatedFormat('d F Y') : '-',
                                                'quantity' => $production->quantity,
                                                'notes' => $production->notes ?? '-',
                                                'created_at' => $production->created_at ? $production->created_at->translatedFormat('d M Y, H:i') : '-',
                                            ]) }})"
                                            class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-[11px] font-semibold rounded-lg transition cursor-pointer inline-flex items-center gap-1">
                                            <i class="fa-regular fa-eye text-[10px]"></i>
                                            <span>Detail</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($productions->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $productions->links('vendor.pagination.chefonomics') }}
                </div>
            @endif
        </div>
    @else
        <!-- EMPTY STATE -->
        <div class="p-12 bg-white border border-gray-200/90 rounded-2xl text-center space-y-3 shadow-xs">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-[#1E372C] flex items-center justify-center mx-auto text-2xl border border-emerald-100">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
            <div class="space-y-1">
                <h3 class="text-base font-bold text-slate-900">Belum Ada Data Produksi</h3>
                <p class="text-xs text-gray-500 max-w-md mx-auto leading-relaxed">
                    @if(request('search') || request('date'))
                        Tidak ditemukan data produksi yang cocok dengan filter pencarian Anda. Coba ubah kata kunci atau hapus filter tanggal.
                    @else
                        Belum ada siswa yang mencatat kegiatan produksi. Data akan muncul secara otomatis setelah siswa menambahkan catatan produksi dari halaman mereka.
                    @endif
                </p>
            </div>
            @if(request('search') || request('date'))
                <div class="pt-2">
                    <a href="{{ route('guru.produksi.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition shadow-xs">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Reset Filter</span>
                    </a>
                </div>
            @endif
        </div>
    @endif

</div>

<!-- ========================================== -->
<!-- MODAL: DETAIL PRODUKSI                    -->
<!-- ========================================== -->
<div id="detailProductionModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200">

        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 id="detailModalTitle" class="font-bold text-sm text-slate-900">Detail Catatan Produksi</h3>
                <p class="text-[11px] text-gray-500">Informasi lengkap kegiatan produksi siswa</p>
            </div>
            <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 p-1.5 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-4">

            <!-- Siswa -->
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#1E372C] flex items-center justify-center text-sm font-bold border border-emerald-100 shrink-0" id="detail_student_avatar">S</div>
                <div>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">SISWA</span>
                    <span class="font-semibold text-slate-800 text-sm block" id="detail_student_name">-</span>
                    <span class="text-[11px] text-gray-400" id="detail_student_email">-</span>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Grid Info -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">RESEP / PRODUK</span>
                    <span class="font-semibold text-slate-800 text-xs block" id="detail_recipe_name">-</span>
                    <span class="text-[10px] text-gray-400" id="detail_recipe_category">-</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">TANGGAL PRODUKSI</span>
                    <span class="font-semibold text-slate-800 text-xs block" id="detail_production_date">-</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">JUMLAH PRODUKSI</span>
                    <span class="inline-flex items-center px-2.5 py-1 bg-emerald-50 text-[#1E372C] text-xs font-bold rounded-lg border border-emerald-100" id="detail_quantity">0</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">DICATAT PADA</span>
                    <span class="font-semibold text-slate-800 text-xs block" id="detail_created_at">-</span>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Catatan -->
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block mb-1">CATATAN PRODUKSI</span>
                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 text-xs text-slate-700 leading-relaxed" id="detail_notes">
                    Tidak ada catatan
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
            <button type="button" onclick="closeDetailModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-xs transition cursor-pointer">
                Tutup
            </button>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    function openDetailModal(data) {
        const modal = document.getElementById('detailProductionModal');
        if (!modal) return;

        document.getElementById('detail_student_avatar').textContent = (data.student_name || 'S').charAt(0).toUpperCase();
        document.getElementById('detail_student_name').textContent = data.student_name || '-';
        document.getElementById('detail_student_email').textContent = data.student_email || '-';
        document.getElementById('detail_recipe_name').textContent = data.recipe_name || '-';
        document.getElementById('detail_recipe_category').textContent = data.recipe_category || '-';
        document.getElementById('detail_production_date').textContent = data.production_date || '-';
        document.getElementById('detail_quantity').textContent = data.quantity || '0';
        document.getElementById('detail_created_at').textContent = data.created_at || '-';
        document.getElementById('detail_notes').textContent = data.notes && data.notes !== '-' ? data.notes : 'Tidak ada catatan';

        modal.classList.remove('hidden');
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailProductionModal');
        if (modal) modal.classList.add('hidden');
    }

    // Close on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDetailModal();
    });

    // Close on outside click
    document.getElementById('detailProductionModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeDetailModal();
    });
</script>
@endpush
