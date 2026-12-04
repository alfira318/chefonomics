@extends('layout.app')

@section('title', 'Master Harga Global | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. HEADER ROW: Breadcrumb & Sinkronisasi Info -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Master Harga Global</span>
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

    <!-- 2. TITLE & ACTION ROW -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wider uppercase bg-[#E8F5E9] text-[#1E372C] border border-[#C8E6C9] mb-1.5">
                DAFTAR HARGA RESMI • KHUSUS SISWA
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Master Harga Global
            </h1>
            <p class="text-xs md:text-sm text-gray-500 mt-1 max-w-2xl leading-relaxed">
                Kelola referensi harga bahan untuk perhitungan resep dan praktikum memasak Siswa.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <?php $canManageHarga = auth()->check() && in_array(strtolower(auth()->user()->role ?? ''), ['admin', 'guru']); ?>
            @if($canManageHarga)
                <button type="button" onclick="openTambahModal()" class="px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-semibold rounded-xl transition flex items-center gap-2 shadow-xs cursor-pointer">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Tambah Harga</span>
                </button>
            @else
                <button type="button" onclick="openAjukanBaruModal()" class="px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-semibold rounded-xl transition flex items-center gap-2 shadow-xs cursor-pointer">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Ajukan Bahan Baru</span>
                </button>
            @endif
        </div>
    </div>

    <!-- VALIDATION ERRORS ALERT -->
    @if (isset($errors) && $errors->any())
        <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs space-y-1 shadow-xs">
            <div class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Periksa kembali input formulir Anda:</span>
            </div>
            <ul class="list-disc pl-5 space-y-0.5 text-[11px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 3. RINGKASAN STATISTIK (3 Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <!-- Card 1: TOTAL BAHAN -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-800 text-lg shrink-0">
                <i class="fa-solid fa-database"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">TOTAL BAHAN</span>
                <div class="flex items-baseline gap-1.5 mt-0.5">
                    <span class="text-2xl font-extrabold text-slate-900">{{ number_format($totalBahan, 0, ',', '.') }}</span>
                    <span class="text-xs text-gray-500 font-medium">referensi</span>
                </div>
            </div>
        </div>

        <!-- Card 2: HARGA AKTIF -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-800 text-lg shrink-0">
                <i class="fa-regular fa-circle-check"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">HARGA AKTIF</span>
                <div class="flex items-baseline gap-1.5 mt-0.5">
                    <span class="text-2xl font-extrabold text-slate-900">{{ number_format($totalAktif, 0, ',', '.') }}</span>
                    <span class="text-xs text-emerald-700 font-semibold">{{ $persenAktif }}%</span>
                </div>
            </div>
        </div>

        <!-- Card 3: PERLU DITINJAU -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-800 text-lg shrink-0">
                <i class="fa-regular fa-clock"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">PERLU DITINJAU</span>
                <div class="flex items-baseline gap-1.5 mt-0.5">
                    <span class="text-2xl font-extrabold text-slate-900">{{ number_format($perluDitinjau, 0, ',', '.') }}</span>
                    <span class="text-xs text-gray-500 font-medium">bulan ini</span>
                </div>
            </div>
        </div>

        @if(!$canManageHarga)
        <div class="bg-white border border-gray-200/90 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Status Pengajuan Saya</h2>
                    <p class="text-[11px] text-gray-500 mt-0.5">Riwayat permintaan perubahan dan bahan baru.</p>
                </div>
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-600">{{ $pengajuanSaya->count() }} pengajuan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] uppercase tracking-wider text-gray-400 border-b border-gray-100">
                            <th class="py-2.5 pr-4">Bahan</th>
                            <th class="py-2.5 px-4">Jenis</th>
                            <th class="py-2.5 px-4">Harga Diajukan</th>
                            <th class="py-2.5 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengajuanSaya as $pengajuan)
                            @php
                                $statusClass = match($pengajuan->status) {
                                    'disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'ditolak' => 'bg-red-50 text-red-700 border-red-200',
                                    'perlu_klarifikasi' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-sky-50 text-sky-700 border-sky-200',
                                };
                            @endphp
                            <tr class="border-b border-gray-100 last:border-0 text-xs">
                                <td class="py-3 pr-4">
                                    <div class="font-bold text-slate-800">{{ $pengajuan->nama_bahan }}</div>
                                    @if($pengajuan->catatan_guru)
                                        <div class="text-[10px] text-gray-500 mt-1">{{ $pengajuan->catatan_guru }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-gray-600">{{ $pengajuan->jenis_label }}</td>
                                <td class="py-3 px-4 font-semibold text-slate-800">Rp {{ number_format($pengajuan->harga_diajukan, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full border text-[11px] font-semibold {{ $statusClass }}">{{ $pengajuan->status_label }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-xs text-gray-400">Belum ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>

    <!-- 4. SEARCH & FILTER CARD -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-4 shadow-xs space-y-3.5">
        
        <!-- Filter Form -->
        <form id="filterForm" action="{{ route('master-harga') }}" method="GET" class="space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                
                <!-- Search Input (Nama atau SKU) -->
                <div class="md:col-span-6 relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        id="searchInput"
                        value="{{ $selectedSearch }}" 
                        placeholder="Cari nama bahan atau kode SKU..." 
                        class="w-full pl-9 pr-8 py-2 text-xs text-slate-800 placeholder-gray-400 rounded-xl border border-gray-200 focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-gray-50/50 hover:bg-white focus:bg-white"
                    />
                    @if($selectedSearch)
                        <button type="button" onclick="clearSearch()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    @endif
                </div>

                <!-- Dropdown Kategori -->
                <div class="md:col-span-3">
                    <select 
                        name="kategori" 
                        id="kategoriSelect"
                        onchange="document.getElementById('filterForm').submit()" 
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border border-gray-200 focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-gray-50/50 hover:bg-white focus:bg-white cursor-pointer"
                    >
                        <option value="semua">Semua Kategori</option>
                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori->nama_kategori }}" {{ $selectedKategori == $kategori->nama_kategori || $selectedKategori == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }} ({{ $kategori->bahan_baku_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Status -->
                <div class="md:col-span-3">
                    <select 
                        name="status" 
                        id="statusSelect"
                        onchange="document.getElementById('filterForm').submit()" 
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border border-gray-200 focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-gray-50/50 hover:bg-white focus:bg-white cursor-pointer"
                    >
                        <option value="semua">Semua Status</option>
                        <option value="aktif" {{ strtolower($selectedStatus) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="perlu_ditinjau" {{ in_array(strtolower($selectedStatus), ['perlu_ditinjau', 'pending', 'review']) ? 'selected' : '' }}>Perlu Ditinjau</option>
                    </select>
                </div>

            </div>

            <!-- Category Chips Bar (Sesuai Figma) -->
            <div class="flex items-center gap-2 overflow-x-auto pt-1 pb-1 scrollbar-none text-xs">
                <!-- Chip Semua -->
                <button 
                    type="button" 
                    onclick="selectCategoryChip('semua')" 
                    class="px-3 py-1.5 rounded-full font-medium whitespace-nowrap transition cursor-pointer border {{ (empty($selectedKategori) || $selectedKategori == 'semua') ? 'bg-[#D1F2D9] text-[#1E372C] border-[#B5E7C1] font-bold' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100 hover:text-slate-900' }}"
                >
                    Semua ({{ number_format($totalBahan, 0, ',', '.') }})
                </button>

                <!-- Chips per Kategori -->
                @foreach($kategoriList as $kat)
                    @php
                        $isSelected = ($selectedKategori == $kat->nama_kategori || $selectedKategori == $kat->id);
                    @endphp
                    <button 
                        type="button" 
                        onclick="selectCategoryChip('{{ $kat->nama_kategori }}')" 
                        class="px-3 py-1.5 rounded-full font-medium whitespace-nowrap transition cursor-pointer border {{ $isSelected ? 'bg-[#D1F2D9] text-[#1E372C] border-[#B5E7C1] font-bold' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100 hover:text-slate-900' }}"
                    >
                        {{ $kat->nama_kategori }} ({{ $kat->bahan_baku_count }})
                    </button>
                @endforeach
            </div>
        </form>

    </div>

    <!-- 5. TABEL MASTER HARGA -->
    <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
        
        <!-- Table Header Info -->
        <div class="px-5 py-4 border-b border-gray-200/80 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-table-list text-gray-500 text-sm"></i>
                <h3 class="font-bold text-sm md:text-base text-slate-900">Tabel Harga Bahan</h3>
            </div>
            <div class="text-xs text-gray-400 font-medium">
                Terakhir sinkron: hari ini, {{ now()->format('H.i') }} WIB
            </div>
        </div>

        <!-- Table Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-200 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3 px-5">BAHAN</th>
                        <th class="py-3 px-4">KATEGORI</th>
                        <th class="py-3 px-4">SATUAN</th>
                        <th class="py-3 px-4">HARGA ACUAN</th>
                        <th class="py-3 px-4">DIPERBARUI</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($bahanList as $item)
                        @php
                            $isAktif = in_array(strtolower($item->status), ['aktif', 'approved']);
                            $simbolSatuan = $item->satuan->simbol ?? 'unit';
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition group">
                            
                            <!-- 1. BAHAN (Nama & SKU) -->
                            <td class="py-3.5 px-5">
                                <div class="font-bold text-slate-900 text-xs leading-snug group-hover:text-[#1E372C] transition">
                                    {{ $item->nama_bahan }}
                                </div>
                                <div class="text-[11px] text-gray-400 font-mono tracking-tight mt-0.5">
                                    {{ $item->kode_sku ?: 'ING-GEN-' . str_pad($item->id, 3, '0', STR_PAD_LEFT) }}
                                </div>
                            </td>

                            <!-- 2. KATEGORI -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                                    {{ $item->kategori->nama_kategori ?? 'Lain-lain' }}
                                </span>
                            </td>

                            <!-- 3. SATUAN -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-gray-100 text-gray-600">
                                    {{ $simbolSatuan }}
                                </span>
                            </td>

                            <!-- 4. HARGA ACUAN -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900 text-xs">
                                    Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                                </div>
                                <div class="text-[10px] text-gray-400 mt-0.5">
                                    per {{ $simbolSatuan }}
                                </div>
                            </td>

                            <!-- 5. DIPERBARUI -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-gray-600 text-xs">
                                {{ $item->tanggal_diperbarui_formatted }}
                            </td>

                            <!-- 6. STATUS -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($isAktif)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Perlu Tinjau
                                    </span>
                                @endif
                            </td>

                            <!-- 7. AKSI (Edit) -->
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                @if($canManageHarga)
                                    <button
                                        type="button"
                                        onclick="openEditModal({{ json_encode([
                                            'id' => $item->id,
                                            'nama_bahan' => $item->nama_bahan,
                                            'kode_sku' => $item->kode_sku,
                                            'kategori_bahan_id' => $item->kategori_bahan_id,
                                            'satuan_id' => $item->satuan_id,
                                            'harga_beli' => $item->harga_beli,
                                            'status' => $item->status,
                                        ]) }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-100 hover:border-gray-300 transition shadow-2xs cursor-pointer"
                                    >
                                        <i class="fa-solid fa-pen text-[10px]"></i>
                                        <span>Edit</span>
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        onclick="openPengajuanHargaModal({{ json_encode([
                                            'id' => $item->id,
                                            'nama_bahan' => $item->nama_bahan,
                                            'harga_beli' => $item->harga_beli,
                                        ]) }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-lg border border-emerald-200 text-emerald-800 bg-emerald-50 hover:bg-emerald-100 transition shadow-2xs cursor-pointer"
                                    >
                                        <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                        <span>Ajukan Harga</span>
                                    </button>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500">
                                <div class="w-12 h-12 rounded-full bg-gray-100 mx-auto flex items-center justify-center text-gray-400 mb-3">
                                    <i class="fa-solid fa-box-open text-lg"></i>
                                </div>
                                <p class="text-sm font-semibold text-slate-800">Tidak ada data bahan yang sesuai filter</p>
                                <p class="text-xs text-gray-400 mt-1">Coba gunakan kata kunci lain atau reset filter kategori/status.</p>
                                <a href="{{ route('master-harga') }}" class="inline-block mt-3 px-3 py-1.5 text-xs font-semibold text-[#1E372C] bg-emerald-50 rounded-lg hover:bg-emerald-100 transition">
                                    Reset Filter
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer / Pagination -->
        <div class="px-5 py-4 border-t border-gray-200/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="text-gray-500 font-medium">
                @if($bahanList->total() > 0)
                    Menampilkan {{ $bahanList->firstItem() }}-{{ $bahanList->lastItem() }} dari {{ number_format($bahanList->total(), 0, ',', '.') }} harga bahan
                @else
                    Menampilkan 0 harga bahan
                @endif
            </div>

            <!-- Custom Pagination -->
            <div>
                {{ $bahanList->links('vendor.pagination.chefonomics') }}
            </div>
        </div>

    </div>

</div>

@if(!$canManageHarga)
<div id="modalAjukanBaru" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="font-bold text-sm text-slate-900">Ajukan Bahan Baku Baru</h3>
                <p class="text-[11px] text-gray-500">Pengajuan akan diperiksa oleh Guru/Admin.</p>
            </div>
            <button type="button" onclick="closeAjukanBaruModal()" class="text-gray-400 hover:text-gray-600 p-1.5"><i class="fa-solid fa-xmark text-sm"></i></button>
        </div>
        <form action="{{ route('master-harga.ajukan-baru') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_form_type" value="ajukan_baru">
            @php $isAjukanBaruOld = old('_form_type') === 'ajukan_baru'; @endphp
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Bahan <span class="text-red-500">*</span></label>
                <input type="text" name="nama_bahan" required value="{{ $isAjukanBaruOld ? old('nama_bahan') : '' }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isAjukanBaruOld && $errors->has('nama_bahan') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }}">
                @if($isAjukanBaruOld) @error('nama_bahan') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori_bahan_id" required class="w-full px-3 py-2 text-xs rounded-xl border {{ $isAjukanBaruOld && $errors->has('kategori_bahan_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }}">
                        <option value="">-- Pilih --</option>
                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori->id }}" {{ $isAjukanBaruOld && old('kategori_bahan_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @if($isAjukanBaruOld) @error('kategori_bahan_id') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Satuan <span class="text-red-500">*</span></label>
                    <select name="satuan_id" required class="w-full px-3 py-2 text-xs rounded-xl border {{ $isAjukanBaruOld && $errors->has('satuan_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }}">
                        <option value="">-- Pilih --</option>
                        @foreach($satuanList as $satuan)
                            <option value="{{ $satuan->id }}" {{ $isAjukanBaruOld && old('satuan_id') == $satuan->id ? 'selected' : '' }}>{{ $satuan->nama_satuan }} ({{ $satuan->simbol }})</option>
                        @endforeach
                    </select>
                    @if($isAjukanBaruOld) @error('satuan_id') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kuantitas</label>
                    <input type="number" name="kuantitas" value="{{ $isAjukanBaruOld ? old('kuantitas', 1) : 1 }}" min="0.01" step="0.01" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isAjukanBaruOld && $errors->has('kuantitas') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }}">
                    @if($isAjukanBaruOld) @error('kuantitas') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Harga Diajukan (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="harga_diajukan" required value="{{ $isAjukanBaruOld ? old('harga_diajukan') : '' }}" min="0" step="100" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isAjukanBaruOld && $errors->has('harga_diajukan') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }}">
                    @if($isAjukanBaruOld) @error('harga_diajukan') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan</label>
                <textarea name="catatan_siswa" maxlength="500" rows="3" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isAjukanBaruOld && $errors->has('catatan_siswa') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }}">{{ $isAjukanBaruOld ? old('catatan_siswa') : '' }}</textarea>
                @if($isAjukanBaruOld) @error('catatan_siswa') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2.5">
                <button type="button" onclick="closeAjukanBaruModal()" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#1E372C] rounded-xl"><i class="fa-solid fa-paper-plane mr-1"></i>Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

<div id="modalPengajuanHarga" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="font-bold text-sm text-slate-900">Ajukan Perubahan Harga</h3>
            <p id="pengajuanHargaNama" class="text-[11px] text-gray-500 mt-1">{{ old('_form_type') === 'pengajuan_harga' ? old('_pengajuan_nama') : '' }}</p>
        </div>
        <form id="pengajuanHargaForm" action="{{ old('_form_type') === 'pengajuan_harga' ? old('_pengajuan_action') : '' }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_form_type" value="pengajuan_harga">
            <input type="hidden" name="_pengajuan_action" id="pengajuan_action_input" value="{{ old('_pengajuan_action') }}">
            <input type="hidden" name="_pengajuan_nama" id="pengajuan_nama_input" value="{{ old('_pengajuan_nama') }}">
            <input type="hidden" name="_pengajuan_harga_lama" id="pengajuan_harga_lama_input" value="{{ old('_pengajuan_harga_lama') }}">
            @php $isPengajuanOld = old('_form_type') === 'pengajuan_harga'; @endphp
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Lama</label>
                <div id="pengajuanHargaLama" class="px-3 py-2 text-xs rounded-xl border border-gray-100 bg-gray-50 text-gray-500">{{ $isPengajuanOld ? old('_pengajuan_harga_lama') : '' }}</div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Diajukan (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="harga_diajukan" id="pengajuanHargaBaru" required min="0" step="100" value="{{ $isPengajuanOld ? old('harga_diajukan') : '' }}" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isPengajuanOld && $errors->has('harga_diajukan') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }}">
                @if($isPengajuanOld) @error('harga_diajukan') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan</label>
                <textarea name="catatan_siswa" maxlength="500" rows="3" class="w-full px-3 py-2 text-xs rounded-xl border {{ $isPengajuanOld && $errors->has('catatan_siswa') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }}">{{ $isPengajuanOld ? old('catatan_siswa') : '' }}</textarea>
                @if($isPengajuanOld) @error('catatan_siswa') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>
            <div class="pt-3 border-t border-gray-100 flex justify-end gap-2.5">
                <button type="button" onclick="closePengajuanHargaModal()" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#1E372C] rounded-xl"><i class="fa-solid fa-paper-plane mr-1"></i>Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- ========================================== -->
<!-- MODAL 1: TAMBAH HARGA                      -->
<!-- ========================================== -->
<div id="modalTambah" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Tambah Harga Bahan Baru</h3>
                    <p class="text-[11px] text-gray-500">Masukkan referensi harga acuan standar laboratorium.</p>
                </div>
            </div>
            <button type="button" onclick="closeTambahModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Modal Body Form -->
        <form action="{{ route('master-harga.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_form_type" value="tambah_harga">
            @php $isTambahOld = old('_form_type') === 'tambah_harga'; @endphp
            
            <!-- Nama Bahan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Bahan Baku <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="nama_bahan" 
                    value="{{ $isTambahOld ? old('nama_bahan') : '' }}"
                    required 
                    placeholder="Contoh: Tepung Terigu Protein Sedang"
                    class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isTambahOld && $errors->has('nama_bahan') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition"
                />
                @if($isTambahOld) @error('nama_bahan') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Kode SKU -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Kode SKU Standar <span class="text-gray-400 font-normal">(opsional, dibuat otomatis jika kosong)</span>
                </label>
                <input 
                    type="text" 
                    name="kode_sku" 
                    value="{{ $isTambahOld ? old('kode_sku') : '' }}"
                    placeholder="Contoh: ING-FLO-100"
                    class="w-full px-3 py-2 text-xs text-slate-800 font-mono rounded-xl border {{ $isTambahOld && $errors->has('kode_sku') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition uppercase"
                />
                @if($isTambahOld) @error('kode_sku') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Grid: Kategori & Satuan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Kategori Bahan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="kategori_bahan_id" 
                        required
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isTambahOld && $errors->has('kategori_bahan_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-white"
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori->id }}" {{ $isTambahOld && old('kategori_bahan_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @if($isTambahOld) @error('kategori_bahan_id') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>

                <!-- Satuan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Satuan Acuan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="satuan_id" 
                        required
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isTambahOld && $errors->has('satuan_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-white"
                    >
                        <option value="">-- Pilih Satuan --</option>
                        @foreach($satuanList as $satuan)
                            <option value="{{ $satuan->id }}" {{ $isTambahOld && old('satuan_id') == $satuan->id ? 'selected' : '' }}>{{ $satuan->nama_satuan }} ({{ $satuan->simbol }})</option>
                        @endforeach
                    </select>
                    @if($isTambahOld) @error('satuan_id') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <!-- Grid: Harga Acuan & Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Harga Acuan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Harga Acuan (Rp) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-gray-400">
                            Rp
                        </span>
                        <input 
                            type="number" 
                            name="harga_beli" 
                            value="{{ $isTambahOld ? old('harga_beli') : '' }}"
                            min="0" 
                            step="100" 
                            required 
                            placeholder="220000"
                            class="w-full pl-9 pr-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isTambahOld && $errors->has('harga_beli') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition"
                        />
                    </div>
                    @if($isTambahOld) @error('harga_beli') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Status Acuan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="status" 
                        required
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isTambahOld && $errors->has('status') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-white"
                    >
                        <option value="aktif" {{ (!$isTambahOld || old('status') === 'aktif') ? 'selected' : '' }}>Aktif</option>
                        <option value="perlu_ditinjau" {{ $isTambahOld && old('status') === 'perlu_ditinjau' ? 'selected' : '' }}>Perlu Ditinjau</option>
                    </select>
                </div>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2.5">
                <button 
                    type="button" 
                    onclick="closeTambahModal()" 
                    class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer"
                >
                    Batal
                </button>
                <button 
                    type="submit" 
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#1E372C] hover:bg-[#15271F] rounded-xl transition shadow-xs cursor-pointer flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Simpan Referensi</span>
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 2: EDIT HARGA                        -->
<!-- ========================================== -->
<div id="modalEdit" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-pen"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Edit Referensi Harga Bahan</h3>
                    <p class="text-[11px] text-gray-500">Perubahan harga akan otomatis dicatat dalam riwayat harga bahan.</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Modal Body Form -->
        <form id="editForm" action="{{ old('_form_type') === 'edit_harga' ? old('_edit_action') : '' }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_type" value="edit_harga">
            <input type="hidden" name="_edit_action" id="edit_action_input" value="{{ old('_edit_action') }}">
            @php $isEditHargaOld = old('_form_type') === 'edit_harga'; @endphp
            
            <!-- Nama Bahan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Bahan Baku <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="nama_bahan" 
                    id="edit_nama_bahan"
                    value="{{ $isEditHargaOld ? old('nama_bahan') : '' }}"
                    required 
                    class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isEditHargaOld && $errors->has('nama_bahan') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition"
                />
                @if($isEditHargaOld) @error('nama_bahan') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Kode SKU -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Kode SKU Standar
                </label>
                <input 
                    type="text" 
                    name="kode_sku" 
                    id="edit_kode_sku"
                    value="{{ $isEditHargaOld ? old('kode_sku') : '' }}"
                    class="w-full px-3 py-2 text-xs text-slate-800 font-mono rounded-xl border {{ $isEditHargaOld && $errors->has('kode_sku') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition uppercase"
                />
                @if($isEditHargaOld) @error('kode_sku') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Grid: Kategori & Satuan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Kategori Bahan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="kategori_bahan_id" 
                        id="edit_kategori_bahan_id"
                        required
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isEditHargaOld && $errors->has('kategori_bahan_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-white"
                    >
                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori->id }}" {{ $isEditHargaOld && old('kategori_bahan_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Satuan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Satuan Acuan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="satuan_id" 
                        id="edit_satuan_id"
                        required
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isEditHargaOld && $errors->has('satuan_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-white"
                    >
                        @foreach($satuanList as $satuan)
                            <option value="{{ $satuan->id }}" {{ $isEditHargaOld && old('satuan_id') == $satuan->id ? 'selected' : '' }}>{{ $satuan->nama_satuan }} ({{ $satuan->simbol }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Grid: Harga Acuan & Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <!-- Harga Acuan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Harga Acuan (Rp) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-gray-400">
                            Rp
                        </span>
                        <input 
                            type="number" 
                            name="harga_beli" 
                            id="edit_harga_beli"
                            value="{{ $isEditHargaOld ? old('harga_beli') : '' }}"
                            min="0" 
                            step="100" 
                            required 
                            class="w-full pl-9 pr-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isEditHargaOld && $errors->has('harga_beli') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition"
                        />
                    </div>
                    @if($isEditHargaOld) @error('harga_beli') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Status Acuan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="status" 
                        id="edit_status"
                        required
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border border-gray-200 focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-white"
                    >
                        <option value="aktif" {{ (!$isEditHargaOld || old('status') === 'aktif') ? 'selected' : '' }}>Aktif</option>
                        <option value="perlu_ditinjau" {{ $isEditHargaOld && old('status') === 'perlu_ditinjau' ? 'selected' : '' }}>Perlu Ditinjau</option>
                    </select>
                </div>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2.5">
                <button 
                    type="button" 
                    onclick="closeEditModal()" 
                    class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer"
                >
                    Batal
                </button>
                <button 
                    type="submit" 
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#1E372C] hover:bg-[#15271F] rounded-xl transition shadow-xs cursor-pointer flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAjukanBaruModal() {
        document.getElementById('modalAjukanBaru')?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    function closeAjukanBaruModal() {
        document.getElementById('modalAjukanBaru')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
    function openPengajuanHargaModal(data) {
        const actionUrl = "{{ url('/master-harga/pengajuan/perubahan-harga') }}/" + data.id;
        const oldHargaLama = 'Rp ' + Number(data.harga_beli).toLocaleString('id-ID');
        document.getElementById('pengajuanHargaForm').action = actionUrl;
        document.getElementById('pengajuan_action_input').value = actionUrl;
        document.getElementById('pengajuan_nama_input').value = data.nama_bahan || '';
        document.getElementById('pengajuan_harga_lama_input').value = oldHargaLama;
        document.getElementById('pengajuanHargaNama').textContent = data.nama_bahan;
        document.getElementById('pengajuanHargaLama').textContent = oldHargaLama;
        document.getElementById('pengajuanHargaBaru').value = data.harga_beli;
        document.getElementById('modalPengajuanHarga').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    function closePengajuanHargaModal() {
        document.getElementById('modalPengajuanHarga')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // 1. Script Modal Tambah
    function openTambahModal() {
        const modal = document.getElementById('modalTambah');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeTambahModal() {
        const modal = document.getElementById('modalTambah');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // 2. Script Modal Edit
    function openEditModal(data) {
        const modal = document.getElementById('modalEdit');
        const form = document.getElementById('editForm');
        const actionUrl = "{{ url('/master-harga') }}/" + data.id;
        
        // Atur action form ke route update
        form.action = actionUrl;
        document.getElementById('edit_action_input').value = actionUrl;

        // Isi form dengan data
        document.getElementById('edit_nama_bahan').value = data.nama_bahan || '';
        document.getElementById('edit_kode_sku').value = data.kode_sku || '';
        document.getElementById('edit_kategori_bahan_id').value = data.kategori_bahan_id || '';
        document.getElementById('edit_satuan_id').value = data.satuan_id || '';
        document.getElementById('edit_harga_beli').value = data.harga_beli || 0;
        
        const statusVal = (data.status && data.status.toLowerCase() === 'aktif') ? 'aktif' : 'perlu_ditinjau';
        document.getElementById('edit_status').value = statusVal;

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeEditModal() {
        const modal = document.getElementById('modalEdit');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // 3. Filter helper functions
    function selectCategoryChip(kategori) {
        const select = document.getElementById('kategoriSelect');
        select.value = kategori;
        document.getElementById('filterForm').submit();
    }

    function clearSearch() {
        document.getElementById('searchInput').value = '';
        document.getElementById('filterForm').submit();
    }

    // 4. Close modal on backdrop click
    window.addEventListener('click', function(e) {
        const modalTambah = document.getElementById('modalTambah');
        const modalEdit = document.getElementById('modalEdit');
        const modalAjukanBaru = document.getElementById('modalAjukanBaru');
        const modalPengajuanHarga = document.getElementById('modalPengajuanHarga');
        if (e.target === modalTambah) {
            closeTambahModal();
        }
        if (e.target === modalEdit) {
            closeEditModal();
        }
        if (e.target === modalAjukanBaru) closeAjukanBaruModal();
        if (e.target === modalPengajuanHarga) closePengajuanHargaModal();
    });

    // 5. Close modal on Escape key
    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTambahModal();
            closeEditModal();
            closeAjukanBaruModal();
            closePengajuanHargaModal();
        }
    });

    // 6. Auto-reopen modal with old() data if validation/submit failed
    @if(($errors->any() || session('error')) && old('_form_type'))
        document.addEventListener('DOMContentLoaded', function() {
            const formType = @json(old('_form_type'));
            if (formType === 'ajukan_baru') {
                openAjukanBaruModal();
            } else if (formType === 'pengajuan_harga') {
                document.getElementById('modalPengajuanHarga')?.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            } else if (formType === 'tambah_harga') {
                openTambahModal();
            } else if (formType === 'edit_harga') {
                document.getElementById('modalEdit')?.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        });
    @endif
</script>
@endpush
