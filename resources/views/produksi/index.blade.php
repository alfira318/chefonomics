@extends('layout.app')

@section('title', 'Riwayat Produksi Siswa | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMB & SINKRONISASI -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Riwayat Produksi</span>
        </div>
        <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5 text-slate-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                Pencatatan Produksi Praktikum
            </span>
            <span class="text-gray-400 border-l border-gray-200 pl-4">
                Peran: <strong class="text-emerald-700 font-semibold">Siswa Kuliner</strong>
            </span>
        </div>
    </div>

    <!-- 2. HEADER TITLE & TOMBOL CATAT PRODUKSI -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-5 md:p-6 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wider uppercase bg-[#E8F5E9] text-[#1E372C] border border-[#C8E6C9] mb-2">
                <i class="fa-solid fa-clipboard-list text-[10px]"></i> CATATAN PRAKTIKUM • KHUSUS SISWA
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Riwayat Produksi Siswa
            </h1>
            <p class="text-xs md:text-sm text-gray-500 mt-1 max-w-2xl leading-relaxed">
                Catat dan pantau seluruh hasil kegiatan produksi olahan kuliner Anda berdasarkan formula resep yang telah dibuat.
            </p>
        </div>

        <div>
            <button type="button" onclick="openCreateModal()" class="px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition flex items-center gap-2 shadow-xs cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Catat Produksi Baru</span>
            </button>
        </div>
    </div>

    <!-- TABLER UI ALERT (SUCCESS & ERROR) -->
    @if (Session::get('success'))
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs flex items-center justify-between shadow-xs" role="alert">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                <span class="font-medium">{{ Session::get('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if (Session::get('error'))
        <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs flex items-center justify-between shadow-xs" role="alert">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm"></i>
                <span class="font-medium">{{ Session::get('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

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

    <!-- 3. STATS CARDS (3 Cards: Total Kegiatan, Total Porsi/Unit, Resep Terpakai) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        
        <!-- Total Kegiatan Produksi -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">TOTAL KEGIATAN</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Aktivitas produksi tercatat</span>
            </div>
            <div class="text-3xl font-extrabold text-[#1E372C]">
                {{ $totalActivities }}
            </div>
        </div>

        <!-- Total Produk/Porsi Dihasilkan -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">TOTAL PRODUK DIHASILKAN</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Akumulasi porsi/kemasan</span>
            </div>
            <div class="text-3xl font-extrabold text-emerald-700">
                {{ number_format($totalQuantity, 0, ',', '.') }}
            </div>
        </div>

        <!-- Resep Berbeda yang Diproduksi -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">VARIASI RESEP AKTIF</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Resep yang pernah diproduksi</span>
            </div>
            <div class="text-3xl font-extrabold text-blue-700">
                {{ $distinctRecipesCount }}
            </div>
        </div>

    </div>

    <!-- 4. SEARCH & FILTER BAR -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-3.5 shadow-xs">
        <form method="GET" action="{{ route('produksi.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
            
            <!-- Input Cari Judul Resep / Catatan -->
            <div class="relative flex-1 w-full">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Cari berdasarkan judul resep atau catatan kegiatan produksi..." 
                    class="w-full pl-9 pr-4 py-2 bg-gray-50 hover:bg-gray-100/60 focus:bg-white text-xs text-slate-800 placeholder-gray-400 rounded-xl border border-gray-200 focus:outline-none focus:border-[#1E372C] transition shadow-xs"
                />
            </div>

            <!-- Filter Tanggal Produksi -->
            <div class="w-full sm:w-48">
                <input 
                    type="date" 
                    name="date" 
                    value="{{ request('date') }}"
                    onchange="this.form.submit()"
                    class="w-full py-2 px-3 bg-gray-50 hover:bg-gray-100/60 focus:bg-white text-xs text-slate-800 rounded-xl border border-gray-200 focus:outline-none focus:border-[#1E372C] transition shadow-xs"
                />
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#1E372C] text-white text-xs font-semibold rounded-xl hover:bg-[#15271F] transition shadow-xs cursor-pointer">
                    Filter
                </button>
                @if(request('search') || request('date'))
                    <a href="{{ route('produksi.index') }}" class="px-3 py-2 bg-gray-100 text-gray-600 hover:text-slate-900 hover:bg-gray-200 text-xs font-semibold rounded-xl transition shadow-xs whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- 5. TABEL DAFTAR KEGIATAN PRODUKSI -->
    <div class="bg-white border border-gray-200/90 rounded-2xl overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-gray-200/80 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-clipboard-check text-sm text-[#1E372C]"></i>
                <h3 class="font-bold text-sm text-slate-900">Catatan Kegiatan Produksi</h3>
            </div>
            <span class="text-xs text-gray-500">
                Menampilkan <strong>{{ $productions->count() }}</strong> dari <strong>{{ $productions->total() }}</strong> kegiatan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-200/70 text-gray-400 uppercase font-semibold text-[10px] tracking-wider">
                        <th class="py-3 px-4">Resep Masakan</th>
                        <th class="py-3 px-4">Tanggal Produksi</th>
                        <th class="py-3 px-4">Hasil Produksi</th>
                        <th class="py-3 px-4">Catatan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($productions as $item)
                        <tr class="hover:bg-gray-50/60 transition">
                            <!-- RESEP MASAKAN -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl overflow-hidden bg-gray-100 shrink-0 border border-gray-200">
                                        <img src="{{ $item->resep?->foto_url ?? asset('images/foto.jpeg') }}" 
                                             alt="{{ $item->resep?->judul_resep }}" 
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-xs">
                                            @if($item->resep)
                                                <a href="{{ route('resep.show', $item->resep->id) }}" class="hover:text-[#1E372C] transition">
                                                    {{ $item->resep->judul_resep }}
                                                </a>
                                            @else
                                                <span class="text-gray-400 italic">Resep Dihapus</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-gray-400 flex items-center gap-2 mt-0.5">
                                            <span>Formula Acuan: {{ $item->resep?->porsi ?? 1 }} Porsi</span>
                                            <span>•</span>
                                            <span>Rp {{ number_format($item->resep?->biaya_per_porsi ?? 0, 0, ',', '.') }}/porsi</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- TANGGAL PRODUKSI -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800 text-xs">
                                    {{ $item->production_date ? $item->production_date->format('d M Y') : '-' }}
                                </div>
                                <div class="text-[11px] text-gray-400 mt-0.5">
                                    {{ $item->production_date ? $item->production_date->diffForHumans() : '' }}
                                </div>
                            </td>

                            <!-- KUANTITAS PRODUKSI -->
                            <td class="py-3.5 px-4">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    <i class="fa-solid fa-boxes-packing text-[10px]"></i>
                                    <span>{{ number_format($item->quantity, 0, ',', '.') }} Porsi/Unit</span>
                                </div>
                                @if($item->resep && $item->resep->biaya_per_porsi)
                                    <div class="text-[10px] text-gray-400 mt-1">
                                        Est. Biaya: Rp {{ number_format($item->quantity * $item->resep->biaya_per_porsi, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>

                            <!-- CATATAN -->
                            <td class="py-3.5 px-4 max-w-xs">
                                @if($item->notes)
                                    <p class="text-[11px] text-slate-700 line-clamp-2 leading-relaxed">
                                        {{ $item->notes }}
                                    </p>
                                @else
                                    <span class="text-gray-300 italic text-[11px]">Tidak ada catatan</span>
                                @endif
                            </td>

                            <!-- AKSI (DETAIL, EDIT, HAPUS) -->
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Tombol Detail -->
                                    <button 
                                        type="button" 
                                        onclick="openDetailModal({{ json_encode($item) }})"
                                        class="px-2.5 py-1.5 bg-gray-50 hover:bg-gray-100 text-slate-700 border border-gray-200 rounded-lg text-xs font-semibold transition flex items-center gap-1 cursor-pointer"
                                        title="Detail Produksi">
                                        <i class="fa-regular fa-eye text-[11px]"></i>
                                        <span>Detail</span>
                                    </button>

                                    <!-- Tombol Edit -->
                                    <button 
                                        type="button" 
                                        onclick="openEditModal({{ json_encode($item) }})"
                                        class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-xs font-semibold transition flex items-center gap-1 cursor-pointer"
                                        title="Edit Catatan Produksi">
                                        <i class="fa-regular fa-pen-to-square text-[11px]"></i>
                                        <span>Edit</span>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <button 
                                        type="button" 
                                        onclick="openDeleteModal({{ json_encode($item) }})"
                                        class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-xs font-semibold transition flex items-center gap-1 cursor-pointer"
                                        title="Hapus Catatan Produksi">
                                        <i class="fa-regular fa-trash-can text-[11px]"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-500">
                                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-800 flex items-center justify-center mx-auto mb-3 text-2xl border border-emerald-100">
                                    <i class="fa-solid fa-kitchen-set"></i>
                                </div>
                                <h4 class="text-sm font-bold text-slate-900">Belum Ada Riwayat Kegiatan Produksi</h4>
                                <p class="text-xs text-gray-400 mt-1 max-w-sm mx-auto leading-relaxed">
                                    Catat jumlah porsi dan tanggal kegiatan produksi praktikum Anda berdasarkan formula resep yang telah dibuat.
                                </p>
                                <div class="mt-4">
                                    <button type="button" onclick="openCreateModal()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1E372C] text-white text-xs font-bold rounded-xl hover:bg-[#15271F] transition shadow-xs cursor-pointer">
                                        <i class="fa-solid fa-plus text-xs"></i>
                                        <span>Catat Produksi Pertama</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($productions->hasPages())
            <div class="px-5 py-3.5 border-t border-gray-100">
                {{ $productions->links() }}
            </div>
        @endif
    </div>

</div>

<!-- ========================================== -->
<!-- MODAL: CATAT PRODUKSI BARU                 -->
<!-- ========================================== -->
<div id="createModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-[#1E372C] flex items-center justify-center text-sm font-bold border border-emerald-100">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Catat Kegiatan Produksi Baru</h3>
                    <p class="text-[11px] text-gray-500">Pilih resep masakan Anda dan masukkan jumlah porsi yang diproduksi.</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Form Tambah -->
        <form action="{{ route('produksi.store') }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_form_type" value="create_produksi">
            @php $isCreateProdOld = old('_form_type') === 'create_produksi'; @endphp

            @if($myRecipes->isEmpty())
                <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl space-y-2">
                    <div class="font-bold flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Anda belum memiliki resep aktif!</span>
                    </div>
                    <p class="text-[11px] text-amber-700 leading-relaxed">
                        Kegiatan produksi harus mengacu pada formula resep masakan Anda sendiri. Silakan buat resep terlebih dahulu sebelum mencatat kegiatan produksi.
                    </p>
                    <div class="pt-1">
                        <a href="{{ route('resep') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1E372C] text-white rounded-lg font-bold text-xs">
                            <i class="fa-solid fa-plus text-[10px]"></i> Buat Resep Sekarang
                        </a>
                    </div>
                </div>
            @else
                <!-- Pilih Resep Masakan -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Resep Masakan yang Diproduksi <span class="text-red-500">*</span>
                    </label>
                    <select name="resep_id" required class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isCreateProdOld && $errors->has('resep_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}">
                        <option value="">-- Pilih salah satu resep Anda --</option>
                        @foreach($myRecipes as $resep)
                            <option value="{{ $resep->id }}" {{ $isCreateProdOld && old('resep_id') == $resep->id ? 'selected' : '' }}>
                                {{ $resep->judul_resep }} (Acuan: {{ $resep->porsi }} porsi | Rp {{ number_format($resep->biaya_per_porsi, 0, ',', '.') }}/porsi)
                            </option>
                        @endforeach
                    </select>
                    @if($isCreateProdOld) @error('resep_id') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                    <span class="text-[10px] text-gray-400 mt-1 block">Hanya menampilkan resep buatan Anda sendiri.</span>
                </div>

                <!-- Grid 2 Kolom: Tanggal & Jumlah Kuantitas -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- Tanggal Produksi -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tanggal Produksi <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="date" 
                            name="production_date" 
                            value="{{ $isCreateProdOld ? old('production_date', date('Y-m-d')) : date('Y-m-d') }}"
                            required 
                            class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isCreateProdOld && $errors->has('production_date') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                        />
                        @if($isCreateProdOld) @error('production_date') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                    </div>

                    <!-- Jumlah Porsi / Unit -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Jumlah Produk/Porsi <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            name="quantity" 
                            min="1" 
                            value="{{ $isCreateProdOld ? old('quantity', 1) : 1 }}"
                            placeholder="Contoh: 20" 
                            required 
                            class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isCreateProdOld && $errors->has('quantity') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                        />
                        @if($isCreateProdOld) @error('quantity') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                    </div>
                </div>

                <!-- Catatan Produksi -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Catatan Praktikum / Keterangan <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <textarea 
                        name="notes" 
                        rows="3" 
                        placeholder="Contoh: Praktikum kelompok 2 sesi pagi. Hasil tekstur kue sangat lembut, aroma vanila pas."
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition resize-none border {{ $isCreateProdOld && $errors->has('notes') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    >{{ $isCreateProdOld ? old('notes') : '' }}</textarea>
                    @if($isCreateProdOld) @error('notes') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>

                <!-- Footer Action -->
                <div class="pt-2 flex items-center justify-end gap-2 border-t border-gray-100">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-[#1E372C] hover:bg-[#15271F] text-white font-bold rounded-xl transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                        <i class="fa-solid fa-check text-xs"></i>
                        <span>Simpan Catatan Produksi</span>
                    </button>
                </div>
            @endif
        </form>

    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: EDIT KEGIATAN PRODUKSI              -->
<!-- ========================================== -->
<div id="editModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center text-sm font-bold border border-amber-100">
                    <i class="fa-regular fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Perbarui Catatan Produksi</h3>
                    <p class="text-[11px] text-gray-500">Koreksi tanggal, kuantitas hasil produksi, atau catatan praktikum.</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Form Edit -->
        <form id="editForm" action="{{ old('_form_type') === 'edit_produksi' ? old('_edit_action') : '' }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_type" value="edit_produksi">
            <input type="hidden" name="_edit_action" id="edit_action_input" value="{{ old('_edit_action') }}">
            @php $isEditProdOld = old('_form_type') === 'edit_produksi'; @endphp

            <!-- Pilih Resep -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Resep Masakan yang Diproduksi <span class="text-red-500">*</span>
                </label>
                <select id="edit_resep_id" name="resep_id" required class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditProdOld && $errors->has('resep_id') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}">
                    @foreach($myRecipes as $resep)
                        <option value="{{ $resep->id }}" {{ $isEditProdOld && old('resep_id') == $resep->id ? 'selected' : '' }}>
                            {{ $resep->judul_resep }} (Acuan: {{ $resep->porsi }} porsi | Rp {{ number_format($resep->biaya_per_porsi, 0, ',', '.') }}/porsi)
                        </option>
                    @endforeach
                </select>
                @if($isEditProdOld) @error('resep_id') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Grid 2 Kolom: Tanggal & Kuantitas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tanggal Produksi <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="edit_production_date"
                        name="production_date" 
                        value="{{ $isEditProdOld ? old('production_date') : '' }}"
                        required 
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditProdOld && $errors->has('production_date') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    />
                    @if($isEditProdOld) @error('production_date') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Jumlah Produk/Porsi <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="edit_quantity"
                        name="quantity" 
                        value="{{ $isEditProdOld ? old('quantity') : '' }}"
                        min="1" 
                        required 
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditProdOld && $errors->has('quantity') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    />
                    @if($isEditProdOld) @error('quantity') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <!-- Catatan -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Catatan Praktikum / Keterangan <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea 
                    id="edit_notes"
                    name="notes" 
                    rows="3" 
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition resize-none border {{ $isEditProdOld && $errors->has('notes') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                >{{ $isEditProdOld ? old('notes') : '' }}</textarea>
                @if($isEditProdOld) @error('notes') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Footer Action -->
            <div class="pt-2 flex items-center justify-end gap-2 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-[#1E372C] hover:bg-[#15271F] text-white font-bold rounded-xl transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: DETAIL KEGIATAN PRODUKSI            -->
<!-- ========================================== -->
<div id="detailModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-sm font-bold border border-blue-100">
                    <i class="fa-regular fa-eye"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Rincian Kegiatan Produksi</h3>
                    <p class="text-[11px] text-gray-500">Detail kalkulasi dan catatan pelaksanaan produksi masakan.</p>
                </div>
            </div>
            <button type="button" onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div class="p-6 space-y-4 text-xs">
            <!-- Header Resep & Foto -->
            <div class="flex items-center gap-4 p-3.5 bg-gray-50 rounded-xl border border-gray-100">
                <img id="dt_resep_img" src="{{ asset('images/foto.jpeg') }}" alt="Resep" class="w-16 h-16 rounded-xl object-cover border border-gray-200 shrink-0">
                <div class="flex-1 min-w-0">
                    <span id="dt_kategori" class="px-2 py-0.5 rounded text-[10px] font-bold bg-white text-slate-700 border border-gray-200 inline-block mb-1"></span>
                    <h4 id="dt_resep_title" class="font-extrabold text-sm text-slate-900 truncate"></h4>
                    <p id="dt_resep_desc" class="text-[11px] text-gray-400 line-clamp-1 mt-0.5"></p>
                </div>
            </div>

            <!-- Grid Rincian Angka -->
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Tanggal Produksi</span>
                    <span id="dt_date" class="font-bold text-slate-900 text-sm mt-0.5 block"></span>
                </div>
                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-100">
                    <span class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider block">Kuantitas Dihasilkan</span>
                    <span id="dt_qty" class="font-extrabold text-emerald-900 text-sm mt-0.5 block"></span>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Biaya / Porsi Acuan</span>
                    <span id="dt_cost_portion" class="font-bold text-slate-900 text-sm mt-0.5 block"></span>
                </div>
                <div class="p-3 bg-[#E8F5E9] rounded-xl border border-[#C8E6C9]">
                    <span class="text-[10px] font-bold text-[#1E372C] uppercase tracking-wider block">Estimasi Biaya Total</span>
                    <span id="dt_total_cost" class="font-extrabold text-[#1E372C] text-sm mt-0.5 block"></span>
                </div>
            </div>

            <!-- Catatan Praktikum -->
            <div>
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block mb-1">Catatan Pelaksanaan</span>
                <div id="dt_notes" class="p-3 bg-gray-50 rounded-xl border border-gray-100 text-slate-700 leading-relaxed text-[11px]">
                    -
                </div>
            </div>

            <!-- Footer Action -->
            <div class="pt-2 flex items-center justify-end border-t border-gray-100">
                <button type="button" onclick="closeDetailModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>

    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: HAPUS CATATAN PRODUKSI              -->
<!-- ========================================== -->
<div id="deleteModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        
        <div class="p-6 text-center space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto text-xl border border-rose-100">
                <i class="fa-regular fa-trash-can"></i>
            </div>

            <div>
                <h3 class="text-base font-bold text-slate-900">Hapus Catatan Produksi?</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Apakah Anda yakin ingin menghapus catatan produksi resep <strong id="delete_recipe_name" class="text-slate-900"></strong> pada tanggal <span id="delete_date"></span>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

            <form id="deleteForm" method="POST" class="pt-2 flex items-center justify-center gap-2">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-xs transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                    <span>Hapus Catatan</span>
                </button>
            </form>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    // Create Modal
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
    }

    // Edit Modal
    function openEditModal(item) {
        document.getElementById('edit_resep_id').value = item.resep_id;
        
        let formattedDate = item.production_date;
        if (formattedDate && formattedDate.length > 10) {
            formattedDate = formattedDate.substring(0, 10);
        }
        document.getElementById('edit_production_date').value = formattedDate || '';
        document.getElementById('edit_quantity').value = item.quantity || 1;
        document.getElementById('edit_notes').value = item.notes || '';

        const editForm = document.getElementById('editForm');
        const actionUrl = `/produksi/${item.id}`;
        editForm.action = actionUrl;
        document.getElementById('edit_action_input').value = actionUrl;

        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // Detail Modal
    function openDetailModal(item) {
        const resep = item.resep || {};
        document.getElementById('dt_resep_title').innerText = resep.judul_resep || 'Resep Tidak Ditemukan';
        document.getElementById('dt_kategori').innerText = resep.kategori ? resep.kategori.nama_kategori : 'Kuliner';
        document.getElementById('dt_resep_desc').innerText = resep.deskripsi || '-';
        document.getElementById('dt_resep_img').src = resep.foto_url || '{{ asset("images/foto.jpeg") }}';

        let formattedDate = item.production_date;
        if (formattedDate && formattedDate.length > 10) {
            formattedDate = formattedDate.substring(0, 10);
        }
        document.getElementById('dt_date').innerText = formattedDate || '-';
        document.getElementById('dt_qty').innerText = `${item.quantity || 0} Porsi/Unit`;

        const costPerPortion = Number(resep.biaya_per_porsi || 0);
        const totalCost = (item.quantity || 0) * costPerPortion;
        document.getElementById('dt_cost_portion').innerText = `Rp ${costPerPortion.toLocaleString('id-ID')}`;
        document.getElementById('dt_total_cost').innerText = `Rp ${totalCost.toLocaleString('id-ID')}`;

        document.getElementById('dt_notes').innerText = item.notes ? item.notes : 'Tidak ada catatan praktikum tambahan.';

        document.getElementById('detailModal').classList.remove('hidden');
    }
    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    // Delete Modal
    function openDeleteModal(item) {
        const resepTitle = item.resep ? item.resep.judul_resep : 'Resep';
        document.getElementById('delete_recipe_name').innerText = resepTitle;
        
        let formattedDate = item.production_date;
        if (formattedDate && formattedDate.length > 10) {
            formattedDate = formattedDate.substring(0, 10);
        }
        document.getElementById('delete_date').innerText = formattedDate || '-';

        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/produksi/${item.id}`;

        document.getElementById('deleteModal').classList.remove('hidden');
    }
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Close on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
            closeDetailModal();
            closeDeleteModal();
        }
    });

    @if(($errors->any() || session('error')) && old('_form_type'))
        document.addEventListener('DOMContentLoaded', function() {
            const formType = @json(old('_form_type'));
            if (formType === 'create_produksi') {
                openCreateModal();
            } else if (formType === 'edit_produksi') {
                document.getElementById('editModal')?.classList.remove('hidden');
            }
        });
    @endif
</script>
@endpush
