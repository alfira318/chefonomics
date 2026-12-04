@extends('layout.auth')

@section('title', 'Daftar - Chefonomics')

@section('content')
<div class="auth-card-enter max-w-4xl w-full bg-white rounded-3xl shadow-[0_20px_50px_-15px_rgba(15,23,42,0.08)] border border-slate-200/80 p-4 sm:p-6 lg:p-7 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 my-auto">
    
    <!-- Kolom Kiri: Foto Dapur & Branding -->
    <div class="lg:col-span-5 relative rounded-2xl overflow-hidden min-h-[220px] lg:min-h-[500px] flex flex-col justify-end p-6 text-white bg-slate-900">
        <img src="{{ asset('images/foto.jpeg') }}" 
             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1556910103-1c02745aae4d?q=80&w=1000&auto=format&fit=crop'"
             alt="Praktikum Siswa Kuliner" 
             class="absolute inset-0 w-full h-full object-cover scale-105">
        
        <div class="absolute inset-0 bg-gradient-to-t from-[#0D1B15]/95 via-[#1E372C]/55 to-transparent"></div>

        <div class="relative z-10 space-y-2.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-[11px] font-semibold text-white">
                <i class="fa-solid fa-mortar-pestle text-[10px]"></i>
                Chefonomics Studio
            </span>
            <h2 class="text-lg lg:text-xl font-extrabold leading-snug text-white tracking-tight">
                Mulai Perjalanan Kuliner & Akuntansi Dapur Anda
            </h2>
            <p class="text-xs text-white/80 leading-relaxed hidden sm:block">
                Buat formula resep baku, hitung HPP otomatis, dan catat kegiatan produksi praktikum sekolah.
            </p>
        </div>
    </div>

    <!-- Kolom Kanan: Form Register -->
    <div class="lg:col-span-7 flex flex-col justify-center px-1 sm:px-3 md:px-4 py-2">
        
        <!-- Title & Subtitle -->
        <div class="mb-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 bg-sky-50 text-sky-800 border border-sky-200/80 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> Pendaftaran Siswa
                </span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Buat Akun Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Daftarkan diri Anda untuk mulai menghitung HPP resep praktikum.</p>
        </div>

        <!-- ALERT SUKSES SESSION -->
        @if (session()->has('success'))
            <div class="mb-4 p-3.5 bg-emerald-50/80 border border-emerald-200 rounded-2xl flex items-start justify-between gap-3 text-emerald-800 text-xs">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 text-sm"></i>
                    <span class="font-medium leading-relaxed">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold text-sm leading-none cursor-pointer">&times;</button>
            </div>
        @endif

        <!-- ALERT ERROR SESSION -->
        @if (session()->has('error'))
            <div class="mb-4 p-3.5 bg-rose-50/80 border border-rose-200 rounded-2xl flex items-start justify-between gap-3 text-rose-800 text-xs">
                <div class="flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 mt-0.5 text-sm"></i>
                    <span class="font-medium leading-relaxed">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 font-bold text-sm leading-none cursor-pointer">&times;</button>
            </div>
        @endif

        <!-- Form Register -->
        <form action="{{ route('register') }}" method="POST" class="space-y-3.5" novalidate>
            @csrf

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Maya Anindita"
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white transition-all border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200 bg-slate-50/70' }}">
                @error('name') 
                    <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Grid 2 Kolom: Username & Email -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="alfi"
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white transition-all border {{ $errors->has('username') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200 bg-slate-50/70' }}">
                    @error('username')
                        <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Siswa</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="siswa@sekolah.sch.id"
                        class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white transition-all border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200 bg-slate-50/70' }}">
                    @error('email')
                        <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Nomor WhatsApp / Telepon -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890"
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white transition-all border {{ $errors->has('phone') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200 bg-slate-50/70' }}">
                @error('phone') 
                    <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Grid 2 Kolom: Password & Konfirmasi Password -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" placeholder="••••••••"
                            class="w-full pl-3.5 pr-9 py-2.5 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white transition-all border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200 bg-slate-50/70' }}">
                        <button type="button" onclick="togglePassword('password', 'icon-pass')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer">
                            <i id="icon-pass" class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-[10px] text-rose-600 mt-1 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Sandi</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••"
                            class="w-full pl-3.5 pr-9 py-2.5 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white transition-all border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200 bg-slate-50/70' }}">
                        <button type="button" onclick="togglePassword('password_confirmation', 'icon-pass-confirm')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer">
                            <i id="icon-pass-confirm" class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Button Submit -->
            <button type="submit" 
                class="w-full bg-gradient-to-r from-[#1E372C] to-[#27483A] hover:from-[#15271F] hover:to-[#1E372C] text-white font-bold py-3 rounded-xl transition-all duration-200 text-xs shadow-sm hover:shadow-md mt-2 cursor-pointer active:scale-[0.99]">
                Daftar Akun Sekarang
            </button>

            <!-- Link Login -->
            <div class="text-center pt-2.5 border-t border-slate-100">
                <span class="text-xs text-slate-500">
                    Sudah memiliki akun? 
                    <a href="{{ route('login') }}" class="text-[#1E372C] font-bold hover:underline ml-0.5">Masuk di sini</a>
                </span>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId, iconId) {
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
</script>
@endpush
