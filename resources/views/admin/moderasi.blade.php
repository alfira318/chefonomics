@extends('layout.app')

@section('title', 'Moderasi Bahan Baku | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. HEADER ROW: Breadcrumb & Sinkronisasi Info -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Moderasi Bahan Baku</span>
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

    <!-- 2. TITLE ROW -->
    <div>
        <div class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wider uppercase bg-[#E8F5E9] text-[#1E372C] border border-[#C8E6C9] mb-1.5">
            VERIFIKASI BAHAN • KHUSUS GURU
        </div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
            Moderasi Bahan Baku
        </h1>
        <p class="text-xs md:text-sm text-gray-500 mt-1 max-w-2xl leading-relaxed">
            Tinjau pengajuan bahan dari Siswa sebelum digunakan pada kalkulasi HPP dan praktikum.
        </p>
    </div>

    <!-- 3. RINGKASAN STATISTIK (4 Cards Sesuai Figma) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Card 1: PERLU DITINJAU -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">PERLU DITINJAU</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">{{ $diajukanHariIni }} diajukan hari ini</span>
            </div>
            <div class="text-3xl font-extrabold text-[#D97706]">
                {{ number_format($perluDitinjau) }}
            </div>
        </div>

        <!-- Card 2: DISETUJUI MINGGU INI -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">DISETUJUI MINGGU INI</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Rata-rata {{ $avgDisetujuiPerHari }} per hari</span>
            </div>
            <div class="text-3xl font-extrabold text-[#1E372C]">
                {{ number_format($disetujuiMingguIni) }}
            </div>
        </div>

        <!-- Card 3: PERLU KLARIFIKASI -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">PERLU KLARIFIKASI</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Menunggu respons Siswa</span>
            </div>
            <div class="text-3xl font-extrabold text-[#2563EB]">
                {{ number_format($perluKlarifikasi) }}
            </div>
        </div>

        <!-- Card 4: DITOLAK MINGGU INI -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">DITOLAK MINGGU INI</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">{{ $persenDitolak }}% dari total</span>
            </div>
            <div class="text-3xl font-extrabold text-slate-800">
                {{ number_format($ditolakMingguIni) }}
            </div>
        </div>

    </div>

    <!-- 4. SEARCH & FILTER BAR + AKSI MASSAL (Sesuai Figma) -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-3.5 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            
            <!-- Filter Form -->
            <form id="filterForm" action="{{ route('admin.moderasi') }}" method="GET" class="flex-1 grid grid-cols-1 sm:grid-cols-12 gap-3">
                
                <!-- Search Input -->
                <div class="sm:col-span-6 relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        id="searchInput"
                        value="{{ $selectedSearch }}" 
                        placeholder="Cari bahan, nama Siswa, atau NIS..." 
                        class="w-full pl-9 pr-8 py-2 text-xs text-slate-800 placeholder-gray-400 rounded-xl border border-gray-200 focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-gray-50/50 hover:bg-white focus:bg-white"
                    />
                    @if($selectedSearch)
                        <button type="button" onclick="clearSearch()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    @endif
                </div>

                <!-- Dropdown Kategori -->
                <div class="sm:col-span-3">
                    <select 
                        name="kategori" 
                        id="kategoriSelect"
                        onchange="document.getElementById('filterForm').submit()" 
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border border-gray-200 focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-gray-50/50 hover:bg-white focus:bg-white cursor-pointer"
                    >
                        <option value="semua">Semua Kategori</option>
                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori->nama_kategori }}" @selected($selectedKategori == $kategori->nama_kategori || $selectedKategori == $kategori->id)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Status (Default Menunggu) -->
                <div class="sm:col-span-3">
                    <select 
                        name="status" 
                        id="statusSelect"
                        onchange="document.getElementById('filterForm').submit()" 
                        class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border border-gray-200 focus:outline-hidden focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition bg-gray-50/50 hover:bg-white focus:bg-white cursor-pointer"
                    >
                        <option value="semua" @selected($selectedStatus === 'semua')>Semua Status</option>
                        <option value="menunggu" @selected($selectedStatus === 'menunggu')>Status: Menunggu</option>
                        <option value="disetujui" @selected($selectedStatus === 'disetujui')>Status: Disetujui</option>
                        <option value="ditolak" @selected($selectedStatus === 'ditolak')>Status: Ditolak</option>
                        <option value="perlu_klarifikasi" @selected($selectedStatus === 'perlu_klarifikasi')>Status: Perlu Klarifikasi</option>
                    </select>
                </div>

            </form>

            <!-- Tombol Bulk Approve (Setujui Terpilih) -->
            <div class="shrink-0">
                <button 
                    type="button" 
                    id="btnBulkApprove"
                    onclick="submitBulkApprove()"
                    disabled
                    class="w-full sm:w-auto px-4 py-2 bg-[#1E372C] hover:bg-[#15271F] disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs font-semibold rounded-xl transition flex items-center justify-center gap-2 shadow-xs cursor-pointer"
                >
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Setujui Terpilih (<span id="selectedCount">0</span>)</span>
                </button>
            </div>

        </div>
    </div>

    <!-- 5. TABEL DAFTAR PENGAJUAN BAHAN -->
    <div class="bg-white border border-gray-200/90 rounded-2xl shadow-xs overflow-hidden">
        
        <!-- Table Header Info -->
        <div class="px-5 py-4 border-b border-gray-200/80 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <i class="fa-regular fa-clipboard text-gray-500 text-sm"></i>
                <h3 class="font-bold text-sm md:text-base text-slate-900">Daftar Pengajuan Bahan dari Siswa</h3>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                {{ $perluDitinjau }} menunggu
            </span>
        </div>

        <!-- Table Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-200 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3 px-4 w-10 text-center">
                            <input 
                                type="checkbox" 
                                id="selectAllCheckbox" 
                                onchange="toggleSelectAll(this)" 
                                class="w-4 h-4 rounded border-gray-300 text-[#1E372C] focus:ring-[#1E372C] cursor-pointer"
                            />
                        </th>
                        <th class="py-3 px-4">BAHAN BAKU</th>
                        <th class="py-3 px-4">PENGAJU (SISWA)</th>
                        <th class="py-3 px-4">KUANTITAS</th>
                        <th class="py-3 px-4">HARGA BELI</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($pengajuanList as $item)
                        @php
                            $isPending = in_array($item->status, ['menunggu', 'perlu_klarifikasi']);
                            $statusStyle = match($item->status) {
                                'disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'ditolak' => 'bg-red-50 text-red-700 border-red-200',
                                'perlu_klarifikasi' => 'bg-amber-100 text-amber-900 border-amber-300',
                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                            };
                            $kategoriNama = $item->kategori?->nama_kategori ?? 'Umum';
                            $jurusan = match($item->user?->name) {
                                'Raffi Danendra', 'Kevin Ardiansyah' => 'Pastry Art',
                                'Bayu Wicaksono' => 'Hot Kitchen',
                                'Nadia Syahrini' => 'Nusantara',
                                'Alfira Ramadhani' => 'Baking Science',
                                default => 'Tata Boga',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition group">
                            
                            <!-- 0. Checkbox -->
                            <td class="py-3.5 px-4 text-center">
                                <input 
                                    type="checkbox" 
                                    name="item_id" 
                                    value="{{ $item->id }}" 
                                    onchange="updateSelectedCount()" 
                                    class="item-checkbox w-4 h-4 rounded border-gray-300 text-[#1E372C] focus:ring-[#1E372C] cursor-pointer"
                                    {{ !$isPending ? 'disabled' : '' }}
                                />
                            </td>

                            <!-- 1. BAHAN BAKU -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 text-xs leading-snug group-hover:text-[#1E372C] transition">
                                    {{ $item->nama_bahan }}
                                </div>
                                <div class="text-[11px] text-gray-400 mt-0.5">
                                    {{ $kategoriNama }} • {{ $item->jenis_label }}
                                </div>
                            </td>

                            <!-- 2. PENGAJU (SISWA) -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900 text-xs">
                                    {{ $item->user?->name ?? 'Siswa' }}
                                </div>
                                <div class="text-[11px] text-gray-400 mt-0.5">
                                    NIS: {{ $item->user?->username ?? '2024-CUL-' . str_pad($item->user_id, 3, '0', STR_PAD_LEFT) }}
                                </div>
                                <div class="text-[10px] text-gray-400 font-medium">
                                    {{ $jurusan }}
                                </div>
                            </td>

                            <!-- 3. KUANTITAS -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                    {{ $item->kuantitas_formatted }}
                                </span>
                            </td>

                            <!-- 4. HARGA BELI -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900 text-xs">
                                    Rp {{ number_format($item->harga_diajukan, 0, ',', '.') }}
                                </div>
                                <div class="text-[10px] text-gray-400 mt-0.5">
                                    {{ $item->waktu_pengajuan_formatted }}
                                </div>
                            </td>

                            <!-- 5. STATUS -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold border {{ $statusStyle }}">
                                    {{ $item->status_label }}
                                </span>
                            </td>

                            <!-- 6. AKSI -->
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Tombol Detail -->
                                    <button 
                                        type="button" 
                                        onclick="openDetailModal({{ $item->id }})" 
                                        class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-100 hover:border-gray-300 transition shadow-2xs cursor-pointer"
                                        title="Lihat Detail"
                                    >
                                        <i class="fa-regular fa-eye text-[11px]"></i>
                                        <span>Detail</span>
                                    </button>

                                    <!-- Hidden JSON Data for Detail Modal -->
                                    <script type="application/json" id="detail-data-{{ $item->id }}">{!! json_encode([
                                        'id' => $item->id,
                                        'nama' => $item->nama_bahan,
                                        'jenis' => $item->jenis_label,
                                        'jenis_raw' => $item->jenis_pengajuan,
                                        'siswa' => $item->user?->name ?? 'Siswa',
                                        'nis' => $item->user?->username ?? '-',
                                        'jurusan' => $jurusan,
                                        'kategori' => $kategoriNama,
                                        'satuan' => $item->satuan?->nama_satuan ?? 'unit',
                                        'kuantitas' => $item->kuantitas_formatted,
                                        'harga_lama' => $item->harga_lama,
                                        'harga_diajukan' => $item->harga_diajukan,
                                        'status' => $item->status,
                                        'status_label' => $item->status_label,
                                        'catatan_siswa' => $item->catatan_siswa,
                                        'catatan_guru' => $item->catatan_guru,
                                        'alasan_penolakan' => $item->alasan_penolakan,
                                        'waktu' => $item->waktu_pengajuan_formatted,
                                    ], JSON_UNESCAPED_UNICODE) !!}</script>

                                    @if($isPending)
                                        <!-- Tombol Setujui -->
                                        <form action="{{ route('admin.moderasi.approve', $item) }}" method="POST" onsubmit="return confirm('Setujui pengajuan bahan {{ addslashes($item->nama_bahan) }}?')">
                                            @csrf
                                            <button 
                                                type="submit" 
                                                class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg text-white bg-[#1E372C] hover:bg-[#15271F] transition shadow-2xs cursor-pointer"
                                                title="Setujui"
                                            >
                                                <i class="fa-solid fa-check text-[11px]"></i>
                                                <span>Setujui</span>
                                            </button>
                                        </form>

                                        <!-- Tombol Tolak -->
                                        <button 
                                            type="button" 
                                            onclick="openRejectModal({{ $item->id }}, {{ Illuminate\Support\Js::from($item->nama_bahan) }})" 
                                            class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 transition shadow-2xs cursor-pointer"
                                            title="Tolak"
                                        >
                                            <i class="fa-solid fa-xmark text-[11px]"></i>
                                            <span>Tolak</span>
                                        </button>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500">
                                <div class="w-12 h-12 rounded-full bg-gray-100 mx-auto flex items-center justify-center text-gray-400 mb-3">
                                    <i class="fa-regular fa-clipboard text-lg"></i>
                                </div>
                                @if(!empty($selectedSearch) || (!empty($selectedKategori) && $selectedKategori !== 'semua') || (!empty($selectedStatus) && $selectedStatus !== 'menunggu' && $selectedStatus !== 'semua'))
                                    <p class="text-sm font-semibold text-slate-800">Tidak ada pengajuan yang sesuai filter</p>
                                    <p class="text-xs text-gray-400 mt-1">Coba gunakan kata kunci pencarian lain atau ubah status filter.</p>
                                    <a href="{{ route('admin.moderasi') }}" class="inline-block mt-3 px-3 py-1.5 text-xs font-semibold text-[#1E372C] bg-emerald-50 rounded-lg hover:bg-emerald-100 transition">
                                        Reset Filter
                                    </a>
                                @else
                                    <p class="text-sm font-semibold text-slate-800">Belum ada pengajuan bahan dari Siswa</p>
                                    <p class="text-xs text-gray-400 mt-1">Pengajuan perubahan harga atau bahan baru dari Siswa akan muncul di sini untuk dimoderasi.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer / Pagination -->
        <div class="px-5 py-4 border-t border-gray-200/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="text-gray-500 font-medium">
                @if($pengajuanList->total() > 0)
                    Menampilkan {{ $pengajuanList->firstItem() }}-{{ $pengajuanList->lastItem() }} dari {{ $pengajuanList->total() }} pengajuan Siswa • Status terkini
                @else
                    Menampilkan 0 pengajuan Siswa
                @endif
            </div>

            <!-- Custom Pagination -->
            <div>
                {{ $pengajuanList->links('vendor.pagination.chefonomics') }}
            </div>
        </div>

    </div>

</div>

<!-- ========================================== -->
<!-- FORM HIDDEN: BULK APPROVE                  -->
<!-- ========================================== -->
<form id="bulkApproveForm" action="{{ route('admin.moderasi.bulk-approve') }}" method="POST" class="hidden">
    @csrf
    <div id="bulkApproveInputs"></div>
</form>

<!-- ========================================== -->
<!-- MODAL: TOLAK PENGAJUAN                     -->
<!-- ========================================== -->
<div id="rejectModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-xmark"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Tolak Pengajuan Bahan</h3>
                    <p id="rejectNama" class="text-[11px] text-gray-500 truncate max-w-[260px]">{{ old('_form_type') === 'reject' ? old('_reject_nama') : '' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        <form id="rejectForm" action="{{ old('_form_type') === 'reject' ? old('_reject_action') : '' }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_form_type" value="reject">
            <input type="hidden" name="_reject_action" id="reject_action_input" value="{{ old('_reject_action') }}">
            <input type="hidden" name="_reject_nama" id="reject_nama_input" value="{{ old('_reject_nama') }}">
            @php $isRejectOld = old('_form_type') === 'reject'; @endphp
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Alasan Penolakan <span class="text-red-500">*</span>
                </label>
                <textarea 
                    name="alasan_penolakan" 
                    required 
                    maxlength="500" 
                    rows="4" 
                    placeholder="Tuliskan alasan penolakan secara jelas agar siswa dapat memperbaikinya..."
                    class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isRejectOld && $errors->has('alasan_penolakan') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-red-500 focus:ring-1 focus:ring-red-500 transition"
                >{{ $isRejectOld ? old('alasan_penolakan') : '' }}</textarea>
                @if($isRejectOld) @error('alasan_penolakan') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                <p class="text-[10px] text-gray-400 mt-1">Alasan penolakan akan dapat dibaca langsung oleh Siswa.</p>
            </div>
            <div class="pt-2 border-t border-gray-100 flex items-center justify-end gap-2.5">
                <button 
                    type="button" 
                    onclick="closeRejectModal()" 
                    class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer"
                >
                    Batal
                </button>
                <button 
                    type="submit" 
                    class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition shadow-xs cursor-pointer flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-xmark text-xs"></i>
                    <span>Tolak Pengajuan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: PERMINTAAN KLARIFIKASI              -->
<!-- ========================================== -->
<div id="clarifyModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-circle-question"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Minta Klarifikasi Siswa</h3>
                    <p id="clarifyNama" class="text-[11px] text-gray-500 truncate max-w-[260px]">{{ old('_form_type') === 'clarify' ? old('_clarify_nama') : '' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeClarifyModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        <form id="clarifyForm" action="{{ old('_form_type') === 'clarify' ? old('_clarify_action') : '' }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_form_type" value="clarify">
            <input type="hidden" name="_clarify_action" id="clarify_action_input" value="{{ old('_clarify_action') }}">
            <input type="hidden" name="_clarify_nama" id="clarify_nama_input" value="{{ old('_clarify_nama') }}">
            @php $isClarifyOld = old('_form_type') === 'clarify'; @endphp
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">
                    Catatan Klarifikasi Guru <span class="text-red-500">*</span>
                </label>
                <textarea 
                    name="catatan_guru" 
                    required 
                    maxlength="500" 
                    rows="4" 
                    placeholder="Contoh: Mohon lampirkan foto struk pembelian atau nama toko referensi..."
                    class="w-full px-3 py-2 text-xs text-slate-800 rounded-xl border {{ $isClarifyOld && $errors->has('catatan_guru') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200' }} focus:outline-hidden focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition"
                >{{ $isClarifyOld ? old('catatan_guru') : '' }}</textarea>
                @if($isClarifyOld) @error('catatan_guru') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                <p class="text-[10px] text-gray-400 mt-1">Status pengajuan akan berubah menjadi 'Perlu Klarifikasi'.</p>
            </div>
            <div class="pt-2 border-t border-gray-100 flex items-center justify-end gap-2.5">
                <button 
                    type="button" 
                    onclick="closeClarifyModal()" 
                    class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer"
                >
                    Batal
                </button>
                <button 
                    type="submit" 
                    class="px-4 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl transition shadow-xs cursor-pointer flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Kirim Permintaan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: DETAIL PENGAJUAN                    -->
<!-- ========================================== -->
<div id="detailModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Detail Pengajuan Bahan</h3>
                    <p class="text-[11px] text-gray-500">Informasi lengkap pengajuan harga dari Siswa.</p>
                </div>
            </div>
            <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        
        <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-xs">
            <!-- Header Bahan & Status -->
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 flex items-start justify-between gap-3">
                <div>
                    <span id="dtJenis" class="inline-block text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-0.5"></span>
                    <h4 id="dtNama" class="font-extrabold text-base text-slate-900"></h4>
                    <p id="dtSub" class="text-[11px] text-gray-500 mt-0.5"></p>
                </div>
                <div id="dtStatusBadge"></div>
            </div>

            <!-- Grid 2 Kolom Info -->
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Siswa Pengaju</div>
                    <div id="dtSiswa" class="font-bold text-slate-900"></div>
                    <div id="dtNis" class="text-[11px] text-gray-500"></div>
                </div>
                <div class="space-y-1">
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Waktu Pengajuan</div>
                    <div id="dtWaktu" class="font-bold text-slate-900"></div>
                </div>
            </div>

            <!-- Perbandingan Harga -->
            <div class="grid grid-cols-2 gap-4 p-3.5 rounded-xl border border-gray-100 bg-gray-50/50">
                <div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Harga Lama</div>
                    <div id="dtHargaLama" class="text-sm font-semibold text-gray-400 mt-0.5">-</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-[#1E372C] uppercase tracking-wider">Harga Diajukan</div>
                    <div id="dtHargaDiajukan" class="text-base font-extrabold text-slate-900 mt-0.5"></div>
                </div>
            </div>

            <!-- Kuantitas & Satuan -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Kuantitas & Satuan</div>
                    <div id="dtQty" class="font-semibold text-slate-800 mt-0.5"></div>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Kategori</div>
                    <div id="dtKategori" class="font-semibold text-slate-800 mt-0.5"></div>
                </div>
            </div>

            <!-- Catatan Siswa -->
            <div class="space-y-1">
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Catatan Siswa</div>
                <div id="dtCatatanSiswa" class="p-3 rounded-xl bg-gray-50 border border-gray-100 text-gray-700 leading-relaxed text-[11px]">
                    -
                </div>
            </div>

            <!-- Catatan Guru / Alasan Penolakan -->
            <div id="dtCatatanGuruSection" class="space-y-1 hidden">
                <div id="dtCatatanGuruLabel" class="text-[10px] font-bold uppercase tracking-wider"></div>
                <div id="dtCatatanGuru" class="p-3 rounded-xl text-[11px] leading-relaxed"></div>
            </div>
        </div>

        <!-- Footer Action Buttons inside Modal -->
        <div id="dtModalActions" class="p-4 border-t border-gray-100 bg-gray-50/50 flex items-center justify-end gap-2">
            <button 
                type="button" 
                onclick="closeDetailModal()" 
                class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer"
            >
                Tutup
            </button>
            <div id="dtPendingActions" class="inline-flex items-center gap-2"></div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    // Search input clear function
    function clearSearch() {
        document.getElementById('searchInput').value = '';
        document.getElementById('filterForm').submit();
    }

    // Toggle All Checkboxes
    function toggleSelectAll(masterCheckbox) {
        const checkboxes = document.querySelectorAll('.item-checkbox:not(:disabled)');
        checkboxes.forEach(cb => cb.checked = masterCheckbox.checked);
        updateSelectedCount();
    }

    // Update count of selected items
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.item-checkbox:checked');
        const count = checked.length;
        document.getElementById('selectedCount').textContent = count;
        
        const btn = document.getElementById('btnBulkApprove');
        if (count > 0) {
            btn.removeAttribute('disabled');
        } else {
            btn.setAttribute('disabled', 'disabled');
        }

        // Sync master checkbox
        const totalPending = document.querySelectorAll('.item-checkbox:not(:disabled)').length;
        const master = document.getElementById('selectAllCheckbox');
        if (master) {
            master.checked = (totalPending > 0 && count === totalPending);
        }
    }

    // Submit Bulk Approve
    function submitBulkApprove() {
        const checked = document.querySelectorAll('.item-checkbox:checked');
        if (checked.length === 0) return;

        if (!confirm(`Setujui ${checked.length} pengajuan bahan yang dipilih secara sekaligus?`)) {
            return;
        }

        const container = document.getElementById('bulkApproveInputs');
        container.innerHTML = '';
        checked.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = cb.value;
            container.appendChild(input);
        });

        document.getElementById('bulkApproveForm').submit();
    }

    // Modal Reject
    function openRejectModal(id, nama) {
        const actionUrl = "{{ url('/admin/moderasi') }}/" + id + "/reject";
        document.getElementById('rejectForm').action = actionUrl;
        document.getElementById('reject_action_input').value = actionUrl;
        document.getElementById('reject_nama_input').value = nama;
        document.getElementById('rejectNama').textContent = nama;
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }

    // Modal Clarify
    function openClarifyModal(id, nama) {
        const actionUrl = "{{ url('/admin/moderasi') }}/" + id + "/clarify";
        document.getElementById('clarifyForm').action = actionUrl;
        document.getElementById('clarify_action_input').value = actionUrl;
        document.getElementById('clarify_nama_input').value = nama;
        document.getElementById('clarifyNama').textContent = nama;
        document.getElementById('clarifyModal').classList.remove('hidden');
    }
    function closeClarifyModal() {
        document.getElementById('clarifyModal').classList.add('hidden');
    }

    // Modal Detail
    function openDetailModal(id) {
        const rawJson = document.getElementById('detail-data-' + id);
        if (!rawJson) return;
        const data = JSON.parse(rawJson.textContent);

        const formatRupiah = num => num ? 'Rp ' + Number(num).toLocaleString('id-ID') : '-';

        document.getElementById('dtNama').textContent = data.nama;
        document.getElementById('dtJenis').textContent = data.jenis;
        document.getElementById('dtSub').textContent = data.kategori + ' • ' + data.kuantitas;
        document.getElementById('dtSiswa').textContent = data.siswa;
        document.getElementById('dtNis').textContent = 'NIS: ' + data.nis + ' (' + data.jurusan + ')';
        document.getElementById('dtWaktu').textContent = data.waktu;
        document.getElementById('dtHargaLama').textContent = formatRupiah(data.harga_lama);
        document.getElementById('dtHargaDiajukan').textContent = formatRupiah(data.harga_diajukan);
        document.getElementById('dtQty').textContent = data.kuantitas;
        document.getElementById('dtKategori').textContent = data.kategori;
        document.getElementById('dtCatatanSiswa').textContent = data.catatan_siswa || 'Tidak ada catatan tambahan dari siswa.';

        // Status badge
        let badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
        if (data.status === 'disetujui') badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        else if (data.status === 'ditolak') badgeClass = 'bg-red-50 text-red-700 border-red-200';
        else if (data.status === 'perlu_klarifikasi') badgeClass = 'bg-amber-100 text-amber-900 border-amber-300';
        
        document.getElementById('dtStatusBadge').innerHTML = `
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border ${badgeClass}">
                ${data.status_label}
            </span>
        `;

        // Catatan Guru / Penolakan section
        const guruSection = document.getElementById('dtCatatanGuruSection');
        const guruLabel = document.getElementById('dtCatatanGuruLabel');
        const guruText = document.getElementById('dtCatatanGuru');

        if (data.alasan_penolakan) {
            guruSection.classList.remove('hidden');
            guruLabel.textContent = 'Alasan Penolakan';
            guruLabel.className = 'text-[10px] font-bold uppercase tracking-wider text-red-600';
            guruText.className = 'p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-[11px] leading-relaxed';
            guruText.textContent = data.alasan_penolakan;
        } else if (data.catatan_guru) {
            guruSection.classList.remove('hidden');
            guruLabel.textContent = 'Catatan Verifikasi Guru';
            guruLabel.className = 'text-[10px] font-bold uppercase tracking-wider text-slate-700';
            guruText.className = 'p-3 rounded-xl bg-gray-50 border border-gray-100 text-slate-800 text-[11px] leading-relaxed';
            guruText.textContent = data.catatan_guru;
        } else {
            guruSection.classList.add('hidden');
        }

        // Action Buttons inside Modal
        const pendingContainer = document.getElementById('dtPendingActions');
        pendingContainer.innerHTML = '';

        if (data.status === 'menunggu' || data.status === 'perlu_klarifikasi') {
            pendingContainer.innerHTML = `
                <button type="button" onclick="closeDetailModal(); openClarifyModal(${data.id}, '${data.nama.replace(/'/g, "\\'")}')" class="px-3 py-1.5 text-xs font-semibold rounded-xl text-amber-800 bg-amber-50 border border-amber-200 hover:bg-amber-100 transition">
                    Minta Klarifikasi
                </button>
                <button type="button" onclick="closeDetailModal(); openRejectModal(${data.id}, '${data.nama.replace(/'/g, "\\'")}')" class="px-3 py-1.5 text-xs font-semibold rounded-xl text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 transition">
                    Tolak
                </button>
                <form action="{{ url('/admin/moderasi') }}/${data.id}/approve" method="POST" onsubmit="return confirm('Setujui pengajuan bahan ${data.nama.replace(/'/g, "\\'")}?')">
                    @csrf
                    <button type="submit" class="px-4 py-1.5 text-xs font-semibold rounded-xl text-white bg-[#1E372C] hover:bg-[#15271F] transition shadow-xs">
                        Setujui Pengajuan
                    </button>
                </form>
            `;
        }

        document.getElementById('detailModal').classList.remove('hidden');
    }
    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    @if(($errors->any() || session('error')) && old('_form_type'))
        document.addEventListener('DOMContentLoaded', function() {
            const formType = @json(old('_form_type'));
            if (formType === 'reject') {
                document.getElementById('rejectModal')?.classList.remove('hidden');
            } else if (formType === 'clarify') {
                document.getElementById('clarifyModal')?.classList.remove('hidden');
            }
        });
    @endif
</script>
@endpush
