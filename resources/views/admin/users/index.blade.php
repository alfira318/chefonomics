@extends('layout.app')

@section('title', 'Manajemen Pengguna | Chefonomics')

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMB & SINKRONISASI -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 text-gray-500 font-medium">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition">Chefonomics</a>
            <span>/</span>
            <span class="text-slate-800 font-bold">Manajemen Pengguna</span>
        </div>
        <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5 text-slate-700 font-medium">
                <span class="w-2 h-2 rounded-full bg-purple-500 inline-block animate-pulse"></span>
                Sistem Otorisasi Pendidik & Admin
            </span>
            <span class="text-gray-400 border-l border-gray-200 pl-4">
                Peran Aktif: <strong class="text-purple-700 font-semibold">Administrator</strong>
            </span>
        </div>
    </div>

    <!-- 2. HEADER TITLE & TOMBOL TAMBAH PENGGUNA -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-5 md:p-6 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wider uppercase bg-purple-50 text-purple-800 border border-purple-200 mb-2">
                <i class="fa-solid fa-users-gear text-[10px]"></i> ADMINISTRASI PENDIDIK • AKSES KHUSUS ADMINISTRATOR
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Manajemen Pengguna
            </h1>
            <p class="text-xs md:text-sm text-gray-500 mt-1 max-w-2xl leading-relaxed">
                Kelola hak akses dan akun pendidik Chefonomics: Tambah akun Guru baru, kelola data pengajar, dan atur peran Administrator. Siswa mendaftar mandiri melalui registrasi publik.
            </p>
        </div>

        <div>
            <button type="button" onclick="openCreateModal()" class="px-4 py-2.5 bg-[#1E372C] hover:bg-[#15271F] text-white text-xs font-bold rounded-xl transition flex items-center gap-2 shadow-xs cursor-pointer">
                <i class="fa-solid fa-user-plus text-xs"></i>
                <span>Tambah Pengguna</span>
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
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">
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
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if (isset($errors) && $errors->any())
        <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs space-y-1 shadow-xs">
            <div class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Terjadi kesalahan pengisian formulir:</span>
            </div>
            <ul class="list-disc pl-5 space-y-0.5 text-[11px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 3. STATS CARDS (3 Cards: Total Pendidik/Admin, Guru, Admin) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        
        <!-- Total Guru & Admin -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-gray-400 tracking-wider uppercase block">TOTAL PENDIDIK & ADMIN</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Akun dikelola di sistem</span>
            </div>
            <div class="text-3xl font-extrabold text-slate-800">
                {{ $totalPendidikAdmin }}
            </div>
        </div>

        <!-- Guru Pengajar -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-emerald-700 tracking-wider uppercase block">GURU PENGAJAR</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Verifikator HPP & Resep</span>
            </div>
            <div class="text-3xl font-extrabold text-emerald-700">
                {{ $totalGuru }}
            </div>
        </div>

        <!-- Administrator -->
        <div class="bg-white border border-gray-200/90 p-4 rounded-2xl shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-purple-700 tracking-wider uppercase block">ADMINISTRATOR</span>
                <span class="text-xs text-gray-500 font-medium mt-0.5 block">Pengawas Sistem & Akun</span>
            </div>
            <div class="text-3xl font-extrabold text-purple-700">
                {{ $totalAdmin }}
            </div>
        </div>

    </div>

    <!-- 4. SEARCH & FILTER BAR -->
    <div class="bg-white border border-gray-200/90 rounded-2xl p-3.5 shadow-xs">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
            
            <!-- Input Cari -->
            <div class="relative flex-1 w-full">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, username, atau kontak guru/admin..." 
                    class="w-full pl-9 pr-4 py-2 bg-gray-50 hover:bg-gray-100/60 focus:bg-white text-xs text-slate-800 placeholder-gray-400 rounded-xl border border-gray-200 focus:outline-none focus:border-[#1E372C] transition shadow-xs"
                />
            </div>

            <!-- Filter Role Dropdown (Hanya Admin & Guru) -->
            <div class="w-full sm:w-56">
                <select name="role" onchange="this.form.submit()" class="w-full py-2 px-3 bg-gray-50 hover:bg-gray-100/60 focus:bg-white text-xs text-slate-800 rounded-xl border border-gray-200 focus:outline-none focus:border-[#1E372C] transition shadow-xs">
                    <option value="">Semua Akun ({{ $totalPendidikAdmin }})</option>
                    <option value="guru" {{ request('role') === 'guru' ? 'selected' : '' }}>Guru Pengajar ({{ $totalGuru }})</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator ({{ $totalAdmin }})</option>
                </select>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#1E372C] text-white text-xs font-semibold rounded-xl hover:bg-[#15271F] transition shadow-xs cursor-pointer">
                    Terapkan
                </button>
                @if(request('search') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-2 bg-gray-100 text-gray-600 hover:text-slate-900 hover:bg-gray-200 text-xs font-semibold rounded-xl transition shadow-xs whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- 5. TABEL PENGGUNA RIIL (ADMIN & GURU) -->
    <div class="bg-white border border-gray-200/90 rounded-2xl overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-gray-200/80 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-users text-sm text-[#1E372C]"></i>
                <h3 class="font-bold text-sm text-slate-900">Daftar Akun Guru & Administrator</h3>
            </div>
            <span class="text-xs text-gray-500">
                Menampilkan <strong>{{ $users->count() }}</strong> dari <strong>{{ $users->total() }}</strong> akun
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50/70 border-b border-gray-200/70 text-gray-400 uppercase font-semibold text-[10px] tracking-wider">
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Email & Kontak</th>
                        <th class="py-3 px-4">Role / Peran</th>
                        <th class="py-3 px-4">Terdaftar Sejak</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50/60 transition">
                            <!-- NAMA & USERNAME DARI DATABASE -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full font-bold text-xs flex items-center justify-center shrink-0 border 
                                        {{ strtolower($user->role) === 'admin' ? 'bg-purple-100 text-purple-800 border-purple-200' : 'bg-emerald-100 text-emerald-800 border-emerald-200' }}">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 text-xs flex items-center gap-1.5">
                                            <span>{{ $user->name }}</span>
                                            @if($user->id === auth()->id())
                                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-purple-100 text-purple-700">Anda</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-gray-400 font-medium">
                                            {{ '@' . $user->username }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- EMAIL & KONTAK DARI DATABASE -->
                            <td class="py-3.5 px-4">
                                <div class="text-slate-800 font-medium text-xs">{{ $user->email }}</div>
                                <div class="text-[11px] text-gray-400">
                                    {{ $user->phone ?: 'No. telp belum diisi' }}
                                </div>
                            </td>

                            <!-- ROLE BADGE (ADMIN / GURU) -->
                            <td class="py-3.5 px-4">
                                @if(strtolower($user->role) === 'admin')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                        <i class="fa-solid fa-user-shield text-[10px]"></i> Administrator
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-chalkboard-user text-[10px]"></i> Guru Pengajar
                                    </span>
                                @endif
                            </td>

                            <!-- TANGGAL TERDAFTAR DARI DATABASE -->
                            <td class="py-3.5 px-4 text-gray-500 text-[11px]">
                                {{ $user->created_at ? $user->created_at->format('d M Y, H:i') : '-' }}
                            </td>

                            <!-- AKSI -->
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Tombol Edit -->
                                    <button 
                                        type="button" 
                                        onclick="openEditModal({{ json_encode($user) }})"
                                        class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-xs font-semibold transition flex items-center gap-1 cursor-pointer"
                                        title="Edit Pengguna">
                                        <i class="fa-regular fa-pen-to-square text-[11px]"></i>
                                        <span>Edit</span>
                                    </button>

                                    <!-- Tombol Hapus (Dilindungi untuk ID 1 dan user saat ini) -->
                                    @if($user->id !== 1 && $user->id !== auth()->id())
                                        <button 
                                            type="button" 
                                            onclick="openDeleteModal({{ json_encode($user) }})"
                                            class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-xs font-semibold transition flex items-center gap-1 cursor-pointer"
                                            title="Hapus Pengguna">
                                            <i class="fa-regular fa-trash-can text-[11px]"></i>
                                            <span>Hapus</span>
                                        </button>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-400 rounded-lg text-[10px] font-semibold cursor-not-allowed" title="Akun ini diproteksi oleh sistem">
                                            <i class="fa-solid fa-lock text-[9px]"></i> Terkunci
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-gray-500">
                                <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-2 text-lg">
                                    <i class="fa-solid fa-user-slash"></i>
                                </div>
                                <p class="text-xs font-semibold text-slate-800">Tidak ada akun Guru atau Admin yang ditemukan</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Silakan sesuaikan filter pencarian atau tambahkan akun Guru baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($users->hasPages())
            <div class="px-5 py-3.5 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>

<!-- ========================================== -->
<!-- MODAL: TAMBAH PENGGUNA BARU (GURU / ADMIN) -->
<!-- ========================================== -->
<div id="createModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-800 flex items-center justify-center text-sm font-bold border border-purple-100">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-slate-900">Tambah Akun Guru / Admin</h3>
                    <p class="text-[11px] text-gray-500">Buat akun Guru Pengajar baru atau Administrator sistem.</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Form Tambah -->
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_form_type" value="create_user">
            @php
                $isCreateUserOld = old('_form_type') === 'create_user';
                $oldCreateRole = $isCreateUserOld ? old('role', 'guru') : 'guru';
            @endphp

            <!-- Role Selection: Hanya Guru dan Admin -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Role / Peran Pengguna <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="border border-gray-200 rounded-xl p-3 flex flex-col items-center gap-1.5 cursor-pointer hover:border-emerald-500 hover:bg-emerald-50/30 transition has-checked:border-emerald-600 has-checked:bg-emerald-50 has-checked:text-emerald-900">
                        <input type="radio" name="role" value="guru" class="sr-only" {{ $oldCreateRole === 'guru' ? 'checked' : '' }}>
                        <i class="fa-solid fa-chalkboard-user text-xl text-emerald-700"></i>
                        <span class="font-bold text-xs">Guru Pengajar</span>
                        <span class="text-[9px] text-gray-400 text-center">Verifikator HPP & Resep</span>
                    </label>
                    <label class="border border-gray-200 rounded-xl p-3 flex flex-col items-center gap-1.5 cursor-pointer hover:border-purple-500 hover:bg-purple-50/30 transition has-checked:border-purple-600 has-checked:bg-purple-50 has-checked:text-purple-900">
                        <input type="radio" name="role" value="admin" class="sr-only" {{ $oldCreateRole === 'admin' ? 'checked' : '' }}>
                        <i class="fa-solid fa-user-shield text-xl text-purple-700"></i>
                        <span class="font-bold text-xs">Administrator</span>
                        <span class="text-[9px] text-gray-400 text-center">Akses Penuh Sistem</span>
                    </label>
                </div>
                @if($isCreateUserOld) @error('role') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ $isCreateUserOld ? old('name') : '' }}"
                    placeholder="Contoh: Maurida Pebriani, S.Pd." 
                    required 
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isCreateUserOld && $errors->has('name') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                />
                @if($isCreateUserOld) @error('name') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Alamat Email <span class="text-red-500">*</span>
                </label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ $isCreateUserOld ? old('email') : '' }}"
                    placeholder="Contoh: mauridapebriani@smkwikrama.sch.id" 
                    required 
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isCreateUserOld && $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                />
                @if($isCreateUserOld) @error('email') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Username & Nomor Telepon (2 Kolom) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Username <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <input 
                        type="text" 
                        name="username" 
                        value="{{ $isCreateUserOld ? old('username') : '' }}"
                        placeholder="Otomatis dari email jika kosong" 
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isCreateUserOld && $errors->has('username') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    />
                    @if($isCreateUserOld) @error('username') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        No. Telepon / WhatsApp <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <input 
                        type="text" 
                        name="phone" 
                        value="{{ $isCreateUserOld ? old('phone') : '' }}"
                        placeholder="0812xxxxxxxx" 
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isCreateUserOld && $errors->has('phone') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    />
                    @if($isCreateUserOld) @error('phone') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Kata Sandi <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="create_password" 
                        name="password" 
                        placeholder="Minimal 6 karakter" 
                        required 
                        class="w-full pl-3.5 pr-9 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isCreateUserOld && $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    />
                    <button type="button" onclick="togglePass('create_password', 'create_pass_icon')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i id="create_pass_icon" class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>
                @if($isCreateUserOld) @error('password') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Footer Action -->
            <div class="pt-2 flex items-center justify-end gap-2 border-t border-gray-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-[#1E372C] hover:bg-[#15271F] text-white font-bold rounded-xl transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Simpan Pengguna</span>
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: EDIT PENGGUNA (GURU / ADMIN)        -->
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
                    <h3 class="font-bold text-sm text-slate-900">Perbarui Data Akun</h3>
                    <p class="text-[11px] text-gray-500">Edit informasi profil dan hak akses Guru atau Administrator.</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Form Edit -->
        <form id="editForm" action="{{ old('_form_type') === 'edit_user' ? old('_edit_action') : '' }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_type" value="edit_user">
            <input type="hidden" name="_edit_action" id="edit_action_input" value="{{ old('_edit_action') }}">
            @php $isEditUserOld = old('_form_type') === 'edit_user'; @endphp

            <!-- Role Selection: Hanya Guru dan Admin -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Role / Peran Pengguna <span class="text-red-500">*</span>
                </label>
                <select id="edit_role" name="role" required class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditUserOld && $errors->has('role') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}">
                    <option value="guru" {{ $isEditUserOld && old('role') === 'guru' ? 'selected' : '' }}>Guru Pengajar</option>
                    <option value="admin" {{ $isEditUserOld && old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
                <input type="hidden" id="edit_role_hidden" name="role" value="" disabled>
                @if($isEditUserOld) @error('role') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                <p id="edit_role_hint" class="text-[10px] text-amber-600 mt-1 hidden"></p>
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="edit_name"
                    name="name" 
                    value="{{ $isEditUserOld ? old('name') : '' }}"
                    required 
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditUserOld && $errors->has('name') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                />
                @if($isEditUserOld) @error('name') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Alamat Email <span class="text-red-500">*</span>
                </label>
                <input 
                    type="email" 
                    id="edit_email"
                    name="email" 
                    value="{{ $isEditUserOld ? old('email') : '' }}"
                    required 
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditUserOld && $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                />
                @if($isEditUserOld) @error('email') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
            </div>

            <!-- Username & Telepon -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="edit_username"
                        name="username" 
                        value="{{ $isEditUserOld ? old('username') : '' }}"
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditUserOld && $errors->has('username') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    />
                    @if($isEditUserOld) @error('username') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        No. Telepon / WhatsApp
                    </label>
                    <input 
                        type="text" 
                        id="edit_phone"
                        name="phone" 
                        value="{{ $isEditUserOld ? old('phone') : '' }}"
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditUserOld && $errors->has('phone') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    />
                    @if($isEditUserOld) @error('phone') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
                </div>
            </div>

            <!-- Password Baru (Opsional) -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Kata Sandi Baru <span class="text-gray-400 font-normal">(kosongkan jika tidak diubah)</span>
                </label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="edit_password" 
                        name="password" 
                        placeholder="••••••••" 
                        class="w-full pl-3.5 pr-9 py-2.5 rounded-xl text-xs text-slate-800 placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#1E372C] transition border {{ $isEditUserOld && $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-gray-200 bg-gray-50' }}"
                    />
                    <button type="button" onclick="togglePass('edit_password', 'edit_pass_icon')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i id="edit_pass_icon" class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>
                @if($isEditUserOld) @error('password') <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror @endif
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
<!-- MODAL: HAPUS PENGGUNA                      -->
<!-- ========================================== -->
<div id="deleteModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 hidden transition-opacity">
    <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-gray-200 animate-in fade-in zoom-in-95 duration-200">
        
        <div class="p-6 text-center space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto text-xl border border-rose-100">
                <i class="fa-regular fa-trash-can"></i>
            </div>

            <div>
                <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Akun</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Apakah Anda yakin ingin menghapus akun pengguna <strong id="delete_user_name" class="text-slate-900"></strong> (<span id="delete_user_role"></span>)? Tindakan ini tidak dapat dibatalkan.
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
                    <span>Hapus Pengguna</span>
                </button>
            </form>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    const currentAuthId = {{ auth()->id() ?? 'null' }};

    // Create Modal
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
    }

    // Edit Modal
    function openEditModal(user) {
        document.getElementById('edit_name').value = user.name || '';
        document.getElementById('edit_email').value = user.email || '';
        document.getElementById('edit_username').value = user.username || '';
        document.getElementById('edit_phone').value = user.phone || '';
        document.getElementById('edit_password').value = '';
        
        const roleSelect = document.getElementById('edit_role');
        const roleHidden = document.getElementById('edit_role_hidden');
        const roleHint = document.getElementById('edit_role_hint');

        if (roleSelect) {
            const roleVal = (user.role || 'guru').toLowerCase();
            roleSelect.value = roleVal;
            
            // Pengamanan: Jika user ID 1 atau user yang sedang login, kunci perubahan role
            if (user.id === 1 || user.id === currentAuthId) {
                roleSelect.setAttribute('disabled', 'disabled');
                if (roleHidden) {
                    roleHidden.removeAttribute('disabled');
                    roleHidden.value = roleVal;
                }
                roleHint.innerText = user.id === 1 
                    ? 'Role Administrator Utama (ID 1) dilindungi dan tidak dapat diubah.' 
                    : 'Anda tidak dapat mengubah role akun Anda sendiri yang sedang aktif.';
                roleHint.classList.remove('hidden');
            } else {
                roleSelect.removeAttribute('disabled');
                if (roleHidden) {
                    roleHidden.setAttribute('disabled', 'disabled');
                }
                roleHint.classList.add('hidden');
            }
        }

        const editForm = document.getElementById('editForm');
        const actionUrl = `/admin/users/${user.id}`;
        editForm.action = actionUrl;
        document.getElementById('edit_action_input').value = actionUrl;

        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // Delete Modal
    function openDeleteModal(user) {
        document.getElementById('delete_user_name').innerText = user.name || '';
        document.getElementById('delete_user_role').innerText = user.role ? (user.role.toLowerCase() === 'guru' ? 'Guru Pengajar' : 'Administrator') : '';

        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/admin/users/${user.id}`;

        document.getElementById('deleteModal').classList.remove('hidden');
    }
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Password visibility toggle
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
            closeDeleteModal();
        }
    });

    @if(($errors->any() || session('error')) && old('_form_type'))
        document.addEventListener('DOMContentLoaded', function() {
            const formType = @json(old('_form_type'));
            if (formType === 'create_user') {
                openCreateModal();
            } else if (formType === 'edit_user') {
                document.getElementById('editModal')?.classList.remove('hidden');
            }
        });
    @endif
</script>
@endpush
