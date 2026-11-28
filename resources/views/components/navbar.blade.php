<header class="bg-white/85 backdrop-blur-md border-b border-slate-200/80 w-full sticky top-0 z-50 transition-all">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
        
        <!-- Logo & Brand -->
        @php
            $currentUser = auth()->user();
            $currentRole = strtolower($currentUser?->role ?? 'siswa');
            $homeRoute = match($currentRole) {
                'admin' => route('admin.dashboard'),
                'guru'  => route('guru.dashboard'),
                default => route('dashboard'),
            };
        @endphp
        <a href="{{ $homeRoute }}" class="flex items-center gap-3 no-underline shrink-0 group">
            <div class="w-9 h-9 bg-gradient-to-br from-[#1E372C] to-[#2B4D3E] rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-sm group-hover:scale-105 transition-transform duration-200">
                <i class="fa-solid fa-utensils text-xs"></i>
            </div>
            <div>
                <span class="font-extrabold text-sm md:text-[15px] text-slate-900 tracking-tight block leading-tight">Chefonomics</span>
                <span class="text-[10px] text-slate-400 font-medium tracking-wide block leading-tight">Akademi Kuliner & HPP Studio</span>
            </div>
        </a>

        <!-- Center Global Search (Desktop) -->
        <div class="hidden md:flex flex-1 max-w-md lg:max-w-lg mx-4">
            <form action="{{ route('master-harga') }}" method="GET" class="w-full relative">
                <div class="relative w-full group">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[#1E372C] transition-colors">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari resep, formula bahan baku, atau kode SKU standar..." 
                        class="w-full pl-9 pr-4 py-2 bg-slate-100/75 hover:bg-slate-100 focus:bg-white text-xs text-slate-800 placeholder-slate-400 rounded-xl border border-slate-200/80 focus:outline-none focus:border-[#1E372C] transition-all duration-150"
                    />
                </div>
            </form>
        </div>

        <!-- Right Side: Mode, Notification, Profile, Logout -->
        <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
            @php
                $notifCount = 0;
                if ($currentUser) {
                    if (in_array($currentRole, ['admin', 'guru'])) {
                        $notifCount = \App\Models\PengajuanBahan::where('status', 'menunggu')->count();
                    } else {
                        $notifCount = \App\Models\PengajuanBahan::where('user_id', $currentUser->id)
                            ->whereIn('status', ['perlu_klarifikasi', 'disetujui', 'ditolak'])
                            ->where('updated_at', '>=', now()->subDays(2))
                            ->count();
                    }
                }
            @endphp

            <!-- Mode Badge (Role-aware) -->
            @if($currentRole === 'admin')
                <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-purple-50/80 text-purple-800 border border-purple-200/80">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-1.5"></span> Mode: Admin
                </span>
            @elseif($currentRole === 'guru')
                <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50/80 text-[#1E372C] border border-emerald-200/80">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Mode: Guru
                </span>
            @else
                <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-50/80 text-sky-800 border border-sky-200/80">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 mr-1.5"></span> Mode: Siswa
                </span>
            @endif

            <!-- Notification Bell -->
            <div class="relative">
                <a href="{{ in_array($currentRole, ['admin', 'guru']) ? route('admin.moderasi') : route('master-harga') }}"
                   class="relative w-9 h-9 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100/80 transition inline-flex items-center justify-center"
                   title="{{ $notifCount > 0 ? $notifCount . ' pengajuan menunggu' : 'Tidak ada notifikasi baru' }}">
                    <i class="fa-regular fa-bell text-sm"></i>
                    @if($notifCount > 0)
                        <span class="absolute top-2 right-2 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white animate-pulse"></span>
                    @endif
                </a>
            </div>

            <!-- User Info & Identity -->
            <div class="flex items-center gap-2.5 pl-2.5 border-l border-slate-200/80">
                <div class="w-8 h-8 rounded-full {{ $currentRole === 'admin' ? 'bg-purple-100 text-purple-800 border-purple-200' : ($currentRole === 'guru' ? 'bg-emerald-100 text-[#1E372C] border-emerald-200' : 'bg-sky-100 text-sky-800 border-sky-200') }} font-bold text-xs flex items-center justify-center border ring-2 ring-white shadow-2xs overflow-hidden shrink-0">
                    @if($currentUser && $currentUser->avatar)
                        <img src="{{ asset('storage/' . $currentUser->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <span>{{ strtoupper(substr($currentUser?->name ?? 'User', 0, 2)) }}</span>
                    @endif
                </div>
                <div class="hidden sm:block text-left">
                    <p class="text-xs font-bold text-slate-900 leading-tight">
                        {{ $currentUser?->name ?? 'Pengguna' }}
                    </p>
                    <p class="text-[10px] text-slate-400 font-medium leading-tight mt-0.5">
                        @if($currentRole === 'admin')
                            Administrator Sistem
                        @elseif($currentRole === 'guru')
                            Guru Pengajar / Verifikator
                        @else
                            {{ $currentUser?->username ? 'NIS: ' . $currentUser->username : 'Siswa Kuliner' }}
                        @endif
                    </p>
                </div>
            </div>

            <!-- Logout Button -->
            <form action="{{ route('logout') }}" method="POST" class="ml-1">
                @csrf
                <button type="submit" class="px-3 py-1.5 bg-white hover:bg-rose-50 text-slate-500 hover:text-rose-600 text-xs font-semibold rounded-xl transition-all duration-150 flex items-center gap-1.5 border border-slate-200/90 hover:border-rose-200 shadow-2xs cursor-pointer" title="Keluar">
                    <i class="fa-solid fa-right-from-bracket text-[11px]"></i>
                    <span class="hidden lg:inline text-[11px]">Keluar</span>
                </button>
            </form>
        </div>

    </div>
</header>
