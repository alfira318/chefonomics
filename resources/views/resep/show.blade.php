@extends('layout.app')

@section('title', $resep->judul_resep . ' | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- HEADER / BREADCRUMB -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white border border-gray-200 rounded-2xl p-5 shadow-xs">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-[#1E372C] transition flex items-center gap-1">
                    <i class="fa-solid fa-house text-[10px]"></i> Dashboard
                </a>
                <span>/</span>
                <span class="text-slate-800 font-semibold">Detail Resep</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-2.5 py-0.5 bg-emerald-50 text-[#1E372C] border border-emerald-200 rounded-lg text-xs font-bold">
                    {{ $resep->kategori ? $resep->kategori->nama_kategori : 'Kategori' }}
                </span>
                <span class="text-xs text-gray-400 font-medium flex items-center gap-1">
                    <i class="fa-regular fa-clock"></i> {{ $resep->created_at ? $resep->created_at->diffForHumans() : 'Baru saja' }}
                </span>
                @if($resep->user)
                    <span class="text-xs text-gray-400 font-medium flex items-center gap-1">
                        • Oleh: <strong class="text-slate-700">{{ $resep->user->name }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex flex-wrap items-center gap-2">
            <!-- Favorit -->
            <form action="{{ route('favorit.toggle', $resep->id) }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-2 bg-white border border-gray-200 hover:bg-rose-50 hover:text-rose-600 text-slate-700 text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs">
                    <i class="fa-solid fa-heart {{ $resep->isFavoritedBy(auth()->id()) ? 'text-rose-500' : 'text-gray-400' }}"></i>
                    <span>{{ $resep->isFavoritedBy(auth()->id()) ? 'Tersimpan' : 'Favoritkan' }}</span>
                </button>
            </form>

            @if($resep->user_id === auth()->id() || (auth()->check() && auth()->user()->isAdmin()))
                <!-- Edit -->
                <a href="{{ route('resep.edit', $resep->id) }}" class="px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-slate-700 text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs">
                    <i class="fa-regular fa-pen-to-square text-gray-500"></i>
                    <span>Edit Resep</span>
                </a>

                <!-- Hapus -->
                <button type="button" onclick="openDeleteRecipeModal({{ $resep->id }}, '{{ addslashes($resep->judul_resep) }}')" class="px-3.5 py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 text-xs font-semibold rounded-xl transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                    <i class="fa-regular fa-trash-can"></i>
                    <span>Hapus</span>
                </button>
            @endif
        </div>
    </div>

    <!-- HERO CARD RESEP -->
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-xs grid grid-cols-1 md:grid-cols-12 gap-0">
        <!-- Foto Masakan -->
        <div class="md:col-span-5 relative h-64 md:h-auto min-h-[250px] bg-gray-100">
            <img src="{{ $resep->foto_url }}" 
                 alt="{{ $resep->judul_resep }}" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent md:hidden"></div>
            <div class="absolute bottom-3 left-3 text-white md:hidden">
                <h1 class="text-lg font-bold">{{ $resep->judul_resep }}</h1>
            </div>
        </div>

        <!-- Detail Profil & Angka Biaya -->
        <div class="md:col-span-7 p-5 md:p-6 flex flex-col justify-between space-y-5">
            <div class="space-y-3">
                <div class="hidden md:block">
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">
                        {{ $resep->judul_resep }}
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 font-medium">
                    <span class="flex items-center gap-1.5 bg-gray-100 px-2.5 py-1 rounded-lg text-slate-700 font-semibold">
                        <i class="fa-solid fa-utensils text-[#1E372C]"></i> Hasil: {{ $resep->porsi }} Porsi
                    </span>
                    <span class="flex items-center gap-1.5 bg-gray-100 px-2.5 py-1 rounded-lg text-slate-700 font-semibold">
                        <i class="fa-solid fa-boxes-stacked text-[#1E372C]"></i> {{ $resep->detailResep->count() }} Bahan Baku
                    </span>
                    <span class="flex items-center gap-1.5 bg-gray-100 px-2.5 py-1 rounded-lg text-slate-700 font-semibold">
                        <i class="fa-solid fa-list-ol text-[#1E372C]"></i> {{ $resep->instruksi->count() }} Langkah
                    </span>
                </div>

                @if($resep->deskripsi)
                    <div class="p-3 bg-gray-50 border border-gray-100 rounded-xl text-xs text-gray-600 leading-relaxed">
                        <p class="font-bold text-[10px] text-gray-400 uppercase tracking-wider mb-1">Catatan & Deskripsi:</p>
                        {{ $resep->deskripsi }}
                    </div>
                @endif
            </div>

            <!-- STATISTIK BIAYA -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2 border-t border-gray-100">
                <div class="p-3 bg-emerald-50/70 border border-emerald-100 rounded-xl">
                    <div class="text-[9px] font-bold text-gray-500 uppercase tracking-wider">TOTAL BIAYA RESEP</div>
                    <div class="text-base md:text-lg font-extrabold text-[#1E372C] mt-0.5">
                        Rp {{ number_format($resep->total_biaya, 0, ',', '.') }}
                    </div>
                    <div class="text-[9px] text-gray-400">Total belanja bahan</div>
                </div>

                <div class="p-3 bg-gray-50 border border-gray-100 rounded-xl">
                    <div class="text-[9px] font-bold text-gray-500 uppercase tracking-wider">BIAYA PER PORSI</div>
                    <div class="text-base md:text-lg font-extrabold text-slate-900 mt-0.5">
                        Rp {{ number_format($resep->biaya_per_porsi, 0, ',', '.') }}
                    </div>
                    <div class="text-[9px] text-gray-400">HPP / {{ $resep->porsi }} porsi</div>
                </div>

                <div class="p-3 bg-amber-50/80 border border-amber-200/80 rounded-xl col-span-2 sm:col-span-1">
                    <div class="text-[9px] font-bold text-amber-800 uppercase tracking-wider">REKOMENDASI JUAL</div>
                    <div class="text-base md:text-lg font-extrabold text-amber-950 mt-0.5">
                        Rp {{ number_format(ceil(($resep->biaya_per_porsi / 0.35) / 500) * 500, 0, ',', '.') }}
                    </div>
                    <div class="text-[9px] text-amber-800/80">Food Cost 35%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- RINCIAN TABEL BAHAN BAKU -->
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-[#1E372C] flex items-center justify-center text-xs">
                    <i class="fa-solid fa-basket-shopping"></i>
                </span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Rincian Bahan Baku & Perhitungan Biaya</h2>
                    <p class="text-[11px] text-gray-400">Daftar takaran bahan yang dikonversi ke harga standar master data</p>
                </div>
            </div>
            <span class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-lg">
                {{ $resep->detailResep->count() }} Komponen
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="border-b border-gray-200 text-[10px] font-bold text-gray-400 uppercase tracking-wider bg-gray-50/70 rounded-xl">
                        <th class="py-2.5 px-3 rounded-l-xl w-12 text-center">No</th>
                        <th class="py-2.5 px-3">Nama Bahan Baku</th>
                        <th class="py-2.5 px-3">Takaran & Satuan</th>
                        <th class="py-2.5 px-3 text-right">Harga Acuan Master</th>
                        <th class="py-2.5 px-3 rounded-r-xl text-right">Subtotal Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($resep->detailResep as $index => $detail)
                        @php
                            $bahan = $detail->bahan;
                            $satuanInput = $detail->satuan ? $detail->satuan->simbol : ($bahan && $bahan->satuan ? $bahan->satuan->simbol : '');
                            $satuanDasar = $bahan && $bahan->satuan ? $bahan->satuan->simbol : '';
                            $hargaDasar = $bahan ? $bahan->harga_satuan_dasar : 0;
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3 text-center text-gray-400 font-semibold">{{ $index + 1 }}</td>
                            <td class="py-3 px-3">
                                <div class="font-bold text-slate-900">{{ $bahan ? $bahan->nama_bahan : 'Bahan Baku' }}</div>
                                @if($bahan && $bahan->kategori)
                                    <div class="text-[10px] text-gray-400">{{ $bahan->kategori->nama_kategori }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-800">
                                {{ rtrim(rtrim(number_format($detail->takaran, 2, '.', ''), '0'), '.') }} {{ $satuanInput }}
                            </td>
                            <td class="py-3 px-3 text-right text-gray-500">
                                Rp {{ number_format($hargaDasar, 0, ',', '.') }} / {{ $satuanDasar }}
                            </td>
                            <td class="py-3 px-3 text-right font-bold text-[#1E372C]">
                                Rp {{ number_format($detail->subtotal_biaya, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-400">Belum ada bahan baku tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-gray-200 bg-gray-50/80 font-bold text-xs text-slate-900">
                        <td colspan="4" class="py-3 px-4 text-right uppercase tracking-wider text-[11px] text-gray-500">
                            Total Perkiraan Biaya Bahan:
                        </td>
                        <td class="py-3 px-3 text-right text-base text-[#1E372C]">
                            Rp {{ number_format($resep->total_biaya, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- LANGKAH-LANGKAH PEMBUATAN -->
    <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-[#1E372C] flex items-center justify-center text-xs">
                    <i class="fa-solid fa-fire-burner"></i>
                </span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Langkah-Langkah Pembuatan Resep</h2>
                    <p class="text-[11px] text-gray-400">Instruksi tahapan memasak dari awal hingga penyajian</p>
                </div>
            </div>
            <span class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-lg">
                {{ $resep->instruksi->count() }} Tahapan
            </span>
        </div>

        <div class="space-y-3">
            @forelse($resep->instruksi as $step)
                <div class="p-4 bg-gray-50/70 border border-gray-200/80 rounded-xl flex items-start gap-3.5 hover:bg-gray-50 transition">
                    <div class="w-8 h-8 rounded-xl bg-[#1E372C] text-white flex items-center justify-center text-xs font-bold shrink-0 shadow-xs">
                        {{ $step->nomor_langkah }}
                    </div>
                    <div class="flex-1 space-y-1">
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                            Langkah {{ $step->nomor_langkah }}
                        </div>
                        <p class="text-xs text-slate-800 leading-relaxed font-normal whitespace-pre-line">
                            {{ $step->deskripsi }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-gray-400 text-xs">
                    Belum ada instruksi langkah pembuatan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- PENILAIAN GURU (JIKA ADA) -->
    @if($resep->penilaians->count() > 0)
        <div class="bg-white border border-gray-200 rounded-2xl p-5 md:p-6 shadow-xs space-y-4">
            <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-[#1E372C] flex items-center justify-center text-xs">
                    <i class="fa-solid fa-star"></i>
                </span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Catatan & Penilaian Guru</h2>
                    <p class="text-[11px] text-gray-400">Evaluasi dari pengajar tata boga</p>
                </div>
            </div>

            <div class="space-y-3">
                @foreach($resep->penilaians as $penilaian)
                    <div class="p-4 bg-emerald-50/50 border border-emerald-100 rounded-xl space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-slate-800">{{ $penilaian->guru ? $penilaian->guru->name : 'Guru' }}</span>
                                <span class="text-[10px] text-gray-400">• {{ $penilaian->created_at ? $penilaian->created_at->diffForHumans() : '' }}</span>
                            </div>
                            <span class="px-2.5 py-1 bg-[#1E372C] text-white font-extrabold text-xs rounded-lg shadow-xs">
                                Nilai: {{ $penilaian->nilai }} / 100
                            </span>
                        </div>
                        @if($penilaian->catatan)
                            <p class="text-xs text-slate-700 leading-relaxed bg-white p-3 rounded-lg border border-gray-100">
                                "{{ $penilaian->catatan }}"
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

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

