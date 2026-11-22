@extends('layout.app')

@section('title', ($mode === 'edit' ? 'Edit Resep - ' . $resep->judul_resep : 'Form Input Resep & Perkiraan Harga Bahan') . ' | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- TOP BREADCRUMB & HEADER PERSIS REFERENSI -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <div class="flex items-center gap-1.5 text-[11px] font-semibold text-emerald-800 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:underline">Ruang & Estimasi Biaya</a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-500">Lembar Kerja Siswa Praktik</span>
            </div>
            <h1 class="text-2xl md:text-[26px] font-bold text-slate-900 tracking-tight leading-tight">
                Form Input Resep & Perkiraan Harga Bahan
            </h1>
            <p class="text-xs text-gray-500 mt-1 max-w-2xl leading-relaxed">
                Masukkan alokasi bahan baku resepmu untuk melihat langsung perkiraan biaya pembuatan.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start md:self-auto">
            <div class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-medium rounded-xl flex items-center gap-2 shadow-xs">
                <i class="fa-solid fa-cloud-arrow-up text-emerald-700 text-xs"></i>
                <span class="text-[11px]">Draft Tersimpan Otomatis</span>
            </div>
        </div>
    </div>

    <!-- ERROR VALIDATION ALERT -->
    @if (isset($errors) && $errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl text-red-800 shadow-xs">
            <div class="flex items-center gap-2.5 font-bold text-xs text-red-900 mb-1.5 uppercase tracking-wider">
                <i class="fa-solid fa-triangle-exclamation text-sm text-red-600"></i>
                Terdapat kesalahan dalam pengisian formulir:
            </div>
            <ul class="list-disc list-inside text-xs text-red-700 space-y-1 font-medium pl-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- MAIN FORM WRAPPER -->
    <form id="form-resep" 
          action="{{ $mode === 'edit' ? route('resep.update', $resep->id) : route('resep.store') }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ========================================== -->
            <!-- KOLOM KIRI / TENGAH: FORM UTAMA (8 KOLOM)  -->
            <!-- ========================================== -->
            <div class="lg:col-span-8 space-y-6">

                <!-- 1. KARTU PROFIL MASAKAN -->
                <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 shadow-xs space-y-5">
                    
                    <!-- Header Card 1 -->
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-[#EAF3EC] text-[#1E372C] flex items-center justify-center text-xs font-bold">
                                <i class="fa-solid fa-utensils"></i>
                            </span>
                            <h2 class="text-sm md:text-base font-bold text-slate-900">1. Profil Masakan</h2>
                        </div>
                        <button type="button" onclick="resetProfilForm()" class="text-xs font-semibold text-gray-400 hover:text-red-600 transition">
                            Batal / Reset
                        </button>
                    </div>

                    <!-- Layout Foto & Input Field -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                        
                        <!-- Foto Masakan (Piring) -->
                        <div class="md:col-span-4 space-y-2">
                            <label class="block text-xs font-bold text-slate-800">
                                Foto Masakan (Piring)
                            </label>

                            <input type="file" 
                                   id="input-foto" 
                                   name="foto" 
                                   accept="image/jpeg,image/png,image/jpg,image/webp" 
                                   class="hidden" 
                                   onchange="handlePhotoChange(event)">

                            <div class="relative w-full h-44 rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50 flex flex-col items-center justify-center overflow-hidden group cursor-pointer hover:border-[#1E372C] transition"
                                 onclick="document.getElementById('input-foto').click()">
                                
                                <img id="foto-preview-img" 
                                     src="{{ ($mode === 'edit' && $resep->foto) ? $resep->foto_url : '' }}" 
                                     alt="Foto Masakan" 
                                     class="{{ ($mode === 'edit' && $resep->foto) ? '' : 'hidden' }} w-full h-full object-cover">
                                
                                <!-- Placeholder jika belum ada foto -->
                                <div id="foto-preview-placeholder" class="text-center p-3 {{ ($mode === 'edit' && $resep->foto) ? 'hidden' : '' }}">
                                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-[#1E372C] flex items-center justify-center mx-auto mb-2">
                                        <i class="fa-solid fa-camera text-sm"></i>
                                    </div>
                                    <p class="text-xs font-bold text-slate-700">Pilih Foto Masakan</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">JPG / PNG Maks 2MB</p>
                                </div>

                                <!-- Overlay Button Ganti Foto Resep -->
                                <div id="foto-overlay-change" class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex flex-col items-center justify-center text-white p-3 {{ ($mode === 'edit' && $resep->foto) ? '' : 'hidden' }}">
                                    <div class="w-9 h-9 rounded-full bg-white/25 backdrop-blur-md flex items-center justify-center mb-1.5">
                                        <i class="fa-solid fa-camera text-sm text-white"></i>
                                    </div>
                                    <span class="text-xs font-semibold drop-shadow-sm">Ganti Foto Resep</span>
                                </div>
                            </div>

                            @error('foto')
                                <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Data Form Profil -->
                        <div class="md:col-span-8 space-y-3.5">
                            
                            <!-- Nama Resep -->
                            <div>
                                <label for="judul_resep" class="block text-xs font-bold text-slate-800 mb-1.5">
                                    Nama Resep <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="judul_resep" 
                                       name="judul_resep" 
                                       value="{{ old('judul_resep', $mode === 'edit' ? $resep->judul_resep : '') }}" 
                                       required 
                                       placeholder="Contoh: Beef Rendang Klasik Padang" 
                                       class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition shadow-xs font-medium">
                                @error('judul_resep')
                                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Grid Kategori & Porsi -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <!-- Kategori Menu -->
                                <div>
                                    <label for="kategori_resep_id" class="block text-xs font-bold text-slate-800 mb-1.5">
                                        Kategori Menu <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="kategori_resep_id" 
                                                name="kategori_resep_id" 
                                                required 
                                                class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition shadow-xs appearance-none pr-8">
                                            <option value="" disabled {{ old('kategori_resep_id', $resep->kategori_resep_id) ? '' : 'selected' }}>Pilih Kategori Menu</option>
                                            @foreach($kategoriResep as $kategori)
                                                <option value="{{ $kategori->id }}" {{ old('kategori_resep_id', $resep->kategori_resep_id) == $kategori->id ? 'selected' : '' }}>
                                                    {{ $kategori->nama_kategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i class="fa-solid fa-chevron-down absolute right-3 top-3.5 text-gray-400 text-[10px] pointer-events-none"></i>
                                    </div>
                                    @error('kategori_resep_id')
                                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Perkiraan Hasil Porsi -->
                                <div>
                                    <label for="porsi" class="block text-xs font-bold text-slate-800 mb-1.5">
                                        Perkiraan Hasil Porsi <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative flex items-center">
                                        <input type="number" 
                                               id="porsi" 
                                               name="porsi" 
                                               value="{{ old('porsi', $mode === 'edit' ? $resep->porsi : '') }}" 
                                               min="1" 
                                               max="1000" 
                                               required 
                                               placeholder="Contoh: 4"
                                               oninput="updateSummary()" 
                                               class="w-full pl-3.5 pr-20 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition shadow-xs font-semibold">
                                        <span class="absolute right-3 text-xs text-gray-500 font-medium pointer-events-none">
                                            Porsi Saji
                                        </span>
                                    </div>
                                    @error('porsi')
                                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Catatan Singkat Resep -->
                            <div>
                                <label for="deskripsi" class="block text-xs font-bold text-slate-800 mb-1.5">
                                    Catatan Singkat Resep
                                </label>
                                <textarea id="deskripsi" 
                                          name="deskripsi" 
                                          rows="3" 
                                          placeholder="Tuliskan catatan singkat mengenai karakteristik, teknik memasak, atau panduan penyajian resep..." 
                                          class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:border-[#1E372C] focus:ring-1 focus:ring-[#1E372C] transition shadow-xs leading-relaxed">{{ old('deskripsi', $mode === 'edit' ? $resep->deskripsi : '') }}</textarea>
                                @error('deskripsi')
                                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                    </div>

                </div>

                <!-- 2. KARTU DAFTAR BAHAN BAKU & PERHITUNGAN HARGA OTOMATIS -->
                <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 shadow-xs space-y-4">
                    
                    <!-- Header Card 2 -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-[#EAF3EC] text-[#1E372C] flex items-center justify-center text-xs font-bold">
                                <i class="fa-solid fa-basket-shopping"></i>
                            </span>
                            <div>
                                <h2 class="text-sm md:text-base font-bold text-slate-900">
                                    2. Daftar Bahan Baku & Perkiraan Harga Otomatis
                                </h2>
                                <p class="text-[11px] text-gray-400">
                                    Ketikkan takaran yang dibutuhkan, menghitung perkiraan biaya bahan secara real-time.
                                </p>
                            </div>
                        </div>

                        <button type="button" 
                                onclick="addBahanRow()" 
                                class="px-3.5 py-2 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs self-start sm:self-auto">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>Tambah Bahan Lain</span>
                        </button>
                    </div>

                    <!-- TABEL BAHAN BAKU DINAMIS -->
                    <div class="overflow-x-auto -mx-2 sm:mx-0">
                        <table class="w-full text-left border-collapse min-w-[660px]" id="table-bahan">
                            <thead>
                                <tr class="text-[11px] font-bold text-slate-700 bg-gray-50/80 border-b border-gray-200">
                                    <th class="py-2.5 px-3 rounded-l-xl w-[36%]">Nama Bahan Baku</th>
                                    <th class="py-2.5 px-2 text-center w-[15%]">Jumlah Takaran</th>
                                    <th class="py-2.5 px-2 w-[15%]">Satuan</th>
                                    <th class="py-2.5 px-2 text-right w-[16%]">Harga Acuan Pasar</th>
                                    <th class="py-2.5 px-3 text-right w-[14%]">Perkiraan Harga</th>
                                    <th class="py-2.5 px-2 text-center w-[40px] rounded-r-xl"></th>
                                </tr>
                            </thead>
                            <tbody id="tbody-bahan" class="divide-y divide-gray-100 text-xs">
                                <!-- Baris dinamis akan di-inject lewat JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- FOOTER KARTU BAHAN PERSIS GAMBAR REFERENSI -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-[11px] text-gray-500 pt-3 border-t border-gray-100 gap-2">
                        <div class="flex items-center gap-1.5 text-gray-500">
                            <i class="fa-solid fa-lightbulb text-amber-500 text-xs"></i>
                            <span>Seluruh data acuan harga dari: <strong>Master Harga Pasar Chefonomics</strong></span>
                        </div>
                        <div class="font-semibold text-slate-700 text-right">
                            <span id="counter-bahan-footer">0</span> Jenis Bahan Baku Terdaftar
                        </div>
                    </div>

                </div>

                <!-- 3. KARTU LANGKAH-LANGKAH PEMBUATAN RESEP -->
                <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 shadow-xs space-y-4">
                    
                    <!-- Header Card 3 -->
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-[#EAF3EC] text-[#1E372C] flex items-center justify-center text-xs font-bold">
                                <i class="fa-solid fa-list-check"></i>
                            </span>
                            <h2 class="text-sm md:text-base font-bold text-slate-900">
                                3. Langkah-Langkah Pembuatan Resep
                            </h2>
                        </div>

                        <button type="button" 
                                onclick="addInstruksiRow()" 
                                class="text-xs font-bold text-[#1E372C] hover:text-[#15271F] flex items-center gap-1 transition">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>Tambah Langkah</span>
                        </button>
                    </div>

                    <!-- CONTAINER LANGKAH PEMBUATAN -->
                    <div id="instruksi-container" class="space-y-3">
                        <!-- Komponen langkah akan di-render di sini via JS -->
                    </div>

                </div>

                <!-- BOTTOM ACTION BAR -->
                <div class="flex items-center justify-center sm:justify-end gap-3 pt-2">
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-slate-700 text-xs font-semibold rounded-xl transition shadow-xs">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition flex items-center gap-2 shadow-xs">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Simpan Resep & Perkiraan Biaya</span>
                    </button>
                </div>

            </div>

            <!-- ========================================== -->
            <!-- KOLOM KANAN: STICKY RINGKASAN ESTIMASI BIAYA -->
            <!-- ========================================== -->
            <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-20">

                <!-- CARD UTAMA RINGKASAN ESTIMASI BIAYA -->
                <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-xs space-y-4">
                    
                    <!-- Header Sidebar Ringkasan -->
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-[#EAF3EC] text-[#1E372C] flex items-center justify-center text-xs">
                                <i class="fa-solid fa-receipt"></i>
                            </span>
                            <h3 class="text-xs font-extrabold text-slate-900 tracking-wider uppercase">
                                RINGKASAN ESTIMASI BIAYA
                            </h3>
                        </div>
                        <span class="px-2 py-0.5 bg-emerald-100/80 text-[#1E372C] text-[9px] font-extrabold rounded-md uppercase tracking-wide">
                            LIVE
                        </span>
                    </div>

                    <!-- BIG SOFT GREEN CARD (TOTAL BIAYA MEMBUAT RESEP) -->
                    <div class="p-4 bg-[#F0F6F2] border border-[#D8E8DD] rounded-2xl space-y-1">
                        <div class="text-[10px] font-semibold text-gray-500 uppercase tracking-wide">
                            Total Perkiraan Biaya Membuat Resep:
                        </div>
                        <div id="summary-total-biaya" class="text-2xl md:text-3xl font-extrabold text-[#1E372C] tracking-tight">
                            Rp 0
                        </div>
                        <p class="text-[10px] text-gray-500 leading-snug">
                            Total perkiraan belanja bahan baku untuk membuat 1 resep masakan ini (<span id="summary-porsi-num" class="font-bold text-slate-800">6</span> porsi).
                        </p>
                    </div>

                    <!-- RINCIAN INFORMASI RESEP -->
                    <div class="space-y-2.5 pt-1 text-xs">
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            RINCIAN INFORMASI RESEP
                        </div>

                        <!-- Row 1: Jumlah Macam Bahan -->
                        <div class="flex justify-between items-center text-gray-600">
                            <span class="text-[11px]">Jumlah Macam Bahan</span>
                            <span id="summary-macam-bahan" class="font-bold text-slate-900 text-xs">
                                0 Macam Bahan
                            </span>
                        </div>

                        <!-- Row 2: Bahan Biaya Terbesar -->
                        <div class="flex justify-between items-center text-gray-600">
                            <span class="text-[11px]">Bahan Biaya Terbesar</span>
                            <span id="summary-top-bahan" class="font-bold text-slate-900 text-xs text-right">
                                -
                            </span>
                        </div>

                        <!-- Row 3: Porsi yang Dihasilkan -->
                        <div class="flex justify-between items-center text-gray-600">
                            <span class="text-[11px]">Porsi yang Dihasilkan</span>
                            <span id="summary-porsi-saji" class="font-bold text-slate-900 text-xs">
                                6 Porsi Saji
                            </span>
                        </div>

                        <!-- Row 4: Status Perkiraan -->
                        <div class="flex justify-between items-center text-gray-600">
                            <span class="text-[11px]">Status Perkiraan</span>
                            <span class="text-emerald-700 font-bold text-[11px] flex items-center gap-1">
                                <span class="text-[8px]">●</span> Harga Ter-update
                            </span>
                        </div>
                    </div>

                    <!-- NOTE ALERT BOX PERSIS REFERENSI -->
                    <div class="p-3 bg-[#F8FAF9] border border-gray-200/80 rounded-xl flex items-start gap-2 text-gray-500 text-[11px] leading-relaxed">
                        <i class="fa-solid fa-circle-info text-emerald-800 text-xs mt-0.5 shrink-0"></i>
                        <span>
                            Perkiraan total harga ini masih dapat mengalami penyesuaian karena fluktuasi pasar sebelum resep ini di-acc oleh Guru.
                        </span>
                    </div>

                    <!-- TOMBOL CTA UTAMA -->
                    <button type="button" 
                            onclick="document.getElementById('form-resep').submit()" 
                            class="w-full py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white font-bold text-xs rounded-xl transition flex items-center justify-center gap-2 shadow-xs">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Simpan Resep & Biaya</span>
                    </button>
                </div>

            </div>

        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
    // Master data dari database
    const MASTER_BAHAN = @json($bahanBakuList);
    const MASTER_SATUAN = @json($satuanList);
    const EXISTING_DETAILS = @json($existingDetails);
    const EXISTING_INSTRUKSI = @json($existingInstruksi);

    // Kamus faktor konversi satuan
    const WEIGHT_UNITS = {
        'kg': 1000.0,
        'gram': 1.0,
        'gr': 1.0,
        'g': 1.0,
        'sdm': 15.0,
        'sdt': 5.0
    };

    const VOLUME_UNITS = {
        'liter': 1000.0,
        'l': 1000.0,
        'ml': 1.0,
        'cc': 1.0,
        'sdm': 15.0,
        'sdt': 5.0
    };

    const COUNT_UNITS = {
        'pcs': 1.0,
        'buah': 1.0,
        'butir': 1.0,
        'btr': 1.0,
        'lembar': 1.0,
        'siung': 1.0,
        'paket': 1.0
    };

    let bahanCounter = 0;
    let instruksiCounter = 0;

    function formatRupiah(number) {
        if (isNaN(number) || number === null || number === undefined) return 'Rp 0';
        return 'Rp ' + Math.round(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function getConversionFactor(fromSymbol, baseSymbol) {
        const from = (fromSymbol || '').toLowerCase().trim();
        const base = (baseSymbol || '').toLowerCase().trim();

        if (from === base) return 1.0;

        if (WEIGHT_UNITS[from] !== undefined && WEIGHT_UNITS[base] !== undefined) {
            return WEIGHT_UNITS[from] / WEIGHT_UNITS[base];
        }

        if (VOLUME_UNITS[from] !== undefined && VOLUME_UNITS[base] !== undefined) {
            return VOLUME_UNITS[from] / VOLUME_UNITS[base];
        }

        if (COUNT_UNITS[from] !== undefined && COUNT_UNITS[base] !== undefined) {
            return 1.0;
        }

        return 1.0;
    }

    function handlePhotoChange(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto masakan melebihi batas maksimal 2MB. Silakan pilih foto lain.');
            event.target.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('foto-preview-img');
            const placeholder = document.getElementById('foto-preview-placeholder');
            const overlay = document.getElementById('foto-overlay-change');

            img.src = e.target.result;
            img.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
            if (overlay) overlay.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function resetProfilForm() {
        document.getElementById('judul_resep').value = '';
        document.getElementById('deskripsi').value = '';
        document.getElementById('porsi').value = '';
        updateSummary();
    }

    // ==========================================
    // MANAJEMEN BAHAN BAKU DINAMIS
    // ==========================================
    function addBahanRow(initialData = null) {
        bahanCounter++;
        const tbody = document.getElementById('tbody-bahan');

        const rowId = `bahan-row-${bahanCounter}`;
        const tr = document.createElement('tr');
        tr.id = rowId;
        tr.className = 'hover:bg-gray-50/50 transition';

        let bahanOptions = '<option value="" disabled selected>-- Pilih Bahan Baku --</option>';
        MASTER_BAHAN.forEach(b => {
            const isSelected = initialData && initialData.bahan_id == b.id ? 'selected' : '';
            bahanOptions += `<option value="${b.id}" data-nama="${b.nama_bahan}" data-harga="${b.harga_beli}" data-kuantitas="${b.kuantitas_beli}" data-satuan-id="${b.satuan_id}" data-satuan-simbol="${b.satuan_simbol}" ${isSelected}>${b.nama_bahan}</option>`;
        });

        let satuanOptions = '<option value="" disabled selected>-- Satuan --</option>';
        MASTER_SATUAN.forEach(s => {
            const isSelected = initialData && initialData.satuan_id == s.id ? 'selected' : '';
            satuanOptions += `<option value="${s.id}" data-simbol="${s.simbol}" ${isSelected}>${s.simbol}</option>`;
        });

        const initialTakaran = initialData ? initialData.takaran : '';

        tr.innerHTML = `
            <td class="py-2.5 px-3">
                <select name="bahan_id[]" required onchange="handleBahanSelect('${rowId}')" class="bahan-select w-full px-2.5 py-1.5 bg-white border border-gray-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-[#1E372C] shadow-xs font-medium">
                    ${bahanOptions}
                </select>
            </td>
            <td class="py-2.5 px-2 text-center">
                <input type="number" step="any" min="0.0001" name="takaran[]" value="${initialTakaran}" placeholder="0" required oninput="calculateRow('${rowId}')" class="takaran-input w-24 text-center px-2 py-1.5 bg-white border border-gray-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-[#1E372C] shadow-xs font-semibold">
            </td>
            <td class="py-2.5 px-2">
                <select name="satuan_id[]" required onchange="calculateRow('${rowId}')" class="satuan-select w-full px-2 py-1.5 bg-white border border-gray-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-[#1E372C] shadow-xs">
                    ${satuanOptions}
                </select>
            </td>
            <td class="py-2.5 px-2 text-right">
                <div class="harga-acuan-badge font-semibold text-gray-500 text-[11px]">-</div>
            </td>
            <td class="py-2.5 px-3 text-right">
                <div class="subtotal-display font-bold text-slate-900 text-xs">Rp 0</div>
                <input type="hidden" class="subtotal-value" value="0">
                <input type="hidden" class="row-bahan-name" value="">
            </td>
            <td class="py-2.5 px-2 text-center">
                <button type="button" onclick="removeBahanRow('${rowId}')" class="w-7 h-7 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 flex items-center justify-center transition" title="Hapus bahan">
                    <i class="fa-regular fa-trash-can text-xs"></i>
                </button>
            </td>
        `;

        tbody.appendChild(tr);

        if (initialData) {
            handleBahanSelect(rowId, false);
            calculateRow(rowId);
        }

        updateSummary();
    }

    function removeBahanRow(rowId) {
        const row = document.getElementById(rowId);
        if (row) {
            row.remove();
        }
        updateSummary();
    }

    function handleBahanSelect(rowId, autoSetSatuan = true) {
        const row = document.getElementById(rowId);
        if (!row) return;

        const bahanSelect = row.querySelector('.bahan-select');
        const satuanSelect = row.querySelector('.satuan-select');
        const selectedOption = bahanSelect.options[bahanSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) return;

        const defaultSatuanId = selectedOption.getAttribute('data-satuan-id');
        if (autoSetSatuan && defaultSatuanId) {
            satuanSelect.value = defaultSatuanId;
        }

        calculateRow(rowId);
    }

    function calculateRow(rowId) {
        const row = document.getElementById(rowId);
        if (!row) return;

        const bahanSelect = row.querySelector('.bahan-select');
        const takaranInput = row.querySelector('.takaran-input');
        const satuanSelect = row.querySelector('.satuan-select');
        const hargaBadge = row.querySelector('.harga-acuan-badge');
        const subtotalDisplay = row.querySelector('.subtotal-display');
        const subtotalValueInput = row.querySelector('.subtotal-value');
        const rowBahanName = row.querySelector('.row-bahan-name');

        const bahanOption = bahanSelect.options[bahanSelect.selectedIndex];
        const satuanOption = satuanSelect.options[satuanSelect.selectedIndex];

        if (!bahanOption || !bahanOption.value) {
            hargaBadge.innerText = '-';
            subtotalDisplay.innerText = 'Rp 0';
            subtotalValueInput.value = '0';
            rowBahanName.value = '';
            updateSummary();
            return;
        }

        const namaBahan = bahanOption.getAttribute('data-nama') || bahanOption.text;
        const hargaBeli = parseFloat(bahanOption.getAttribute('data-harga')) || 0;
        const kuantitasBeli = parseFloat(bahanOption.getAttribute('data-kuantitas')) || 1;
        const baseSimbol = bahanOption.getAttribute('data-satuan-simbol') || 'unit';
        const hargaDasar = hargaBeli / (kuantitasBeli > 0 ? kuantitasBeli : 1);

        hargaBadge.innerHTML = `<span class="text-gray-600 font-medium">${formatRupiah(hargaDasar)}</span> <span class="text-[10px] text-gray-400">/${baseSimbol}</span>`;
        rowBahanName.value = namaBahan;

        const takaran = parseFloat(takaranInput.value) || 0;
        const selectedSimbol = satuanOption && satuanOption.value ? satuanOption.getAttribute('data-simbol') : baseSimbol;

        if (takaran <= 0) {
            subtotalDisplay.innerText = 'Rp 0';
            subtotalValueInput.value = '0';
            updateSummary();
            return;
        }

        const factor = getConversionFactor(selectedSimbol, baseSimbol);
        const takaranDalamSatuanDasar = takaran * factor;
        const subtotal = Math.round(takaranDalamSatuanDasar * hargaDasar);

        subtotalDisplay.innerText = formatRupiah(subtotal);
        subtotalValueInput.value = subtotal;

        updateSummary();
    }

    // ==========================================
    // MANAJEMEN LANGKAH PEMBUATAN DINAMIS
    // ==========================================
    function addInstruksiRow(judul = '', deskripsi = '') {
        instruksiCounter++;
        const container = document.getElementById('instruksi-container');

        const card = document.createElement('div');
        card.className = 'instruksi-card p-4 bg-[#FBFDFB] border border-gray-200 rounded-xl flex gap-3.5 items-start transition hover:border-gray-300 relative';

        card.innerHTML = `
            <div class="w-7 h-7 rounded-full bg-[#1E372C] text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 step-number">
                1
            </div>
            <div class="flex-1 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <input type="text" 
                           name="judul_langkah[]" 
                           value="${judul}" 
                           placeholder="Judul Tahapan (Contoh: Persiapan Bumbu Halus)" 
                           class="w-full font-bold text-xs text-slate-900 border-0 border-b border-transparent hover:border-gray-300 focus:border-[#1E372C] focus:ring-0 p-0 bg-transparent transition">
                    <button type="button" onclick="removeInstruksiRow(this)" class="w-6 h-6 text-gray-400 hover:text-red-600 flex items-center justify-center transition" title="Hapus langkah">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </div>
                <textarea name="instruksi[]" 
                          rows="2" 
                          required 
                          placeholder="Masukkan instruksi atau penjelasan langkah memasak ini..." 
                          class="w-full text-xs text-gray-700 placeholder-gray-400 border-0 focus:ring-0 p-0 bg-transparent resize-y leading-relaxed">${deskripsi}</textarea>
            </div>
        `;

        container.appendChild(card);
        reindexInstruksi();
        updateSummary();
    }

    function removeInstruksiRow(btn) {
        const card = btn.closest('.instruksi-card');
        if (card) {
            card.remove();
        }
        reindexInstruksi();
        updateSummary();
    }

    function reindexInstruksi() {
        const cards = document.querySelectorAll('.instruksi-card');
        cards.forEach((card, index) => {
            const stepNum = index + 1;
            const numSpan = card.querySelector('.step-number');
            if (numSpan) {
                numSpan.innerText = stepNum;
            }
        });
    }

    // ==========================================
    // UPDATE RINGKASAN HARGA (SUMMARY)
    // ==========================================
    function updateSummary() {
        let totalBiaya = 0;
        let highestCost = 0;
        let highestBahanName = '-';

        const rows = document.querySelectorAll('#tbody-bahan tr');
        rows.forEach(r => {
            const subInput = r.querySelector('.subtotal-value');
            const nameInput = r.querySelector('.row-bahan-name');
            const val = parseFloat(subInput ? subInput.value : 0) || 0;
            totalBiaya += val;

            if (val > highestCost) {
                highestCost = val;
                highestBahanName = (nameInput && nameInput.value) ? nameInput.value : '-';
            }
        });

        const porsiInput = document.getElementById('porsi');
        let porsi = parseInt(porsiInput ? porsiInput.value : 0) || 0;

        const totalBahan = rows.length;

        // Tampilkan ke DOM
        document.getElementById('summary-total-biaya').innerText = formatRupiah(totalBiaya);
        document.getElementById('summary-porsi-num').innerText = porsi > 0 ? porsi : '-';
        document.getElementById('summary-porsi-saji').innerText = porsi > 0 ? `${porsi} Porsi Saji` : '- Porsi';
        document.getElementById('summary-macam-bahan').innerText = `${totalBahan} Macam Bahan`;
        document.getElementById('counter-bahan-footer').innerText = totalBahan;

        if (highestCost > 0) {
            // Potong nama jika terlalu panjang
            const shortName = highestBahanName.split(' ')[0] + ' ' + (highestBahanName.split(' ')[1] || '');
            document.getElementById('summary-top-bahan').innerText = `${shortName} (${formatRupiah(highestCost)})`;
        } else {
            document.getElementById('summary-top-bahan').innerText = '-';
        }
    }

    // ==========================================
    // INITIAL LOAD BERSIH TANPA TEKS CONTOH
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        if (EXISTING_DETAILS && EXISTING_DETAILS.length > 0) {
            EXISTING_DETAILS.forEach(item => addBahanRow(item));
        } else {
            // Mulai bersih: sediakan 1 baris bahan kosong siap dipilih oleh pengguna
            addBahanRow();
        }

        if (EXISTING_INSTRUKSI && EXISTING_INSTRUKSI.length > 0) {
            EXISTING_INSTRUKSI.forEach(item => addInstruksiRow(item.judul_langkah || '', item.deskripsi || ''));
        } else {
            // Mulai bersih: sediakan 1 langkah awal kosong tanpa teks dummy
            addInstruksiRow('', '');
        }

        updateSummary();
    });
</script>
@endpush
