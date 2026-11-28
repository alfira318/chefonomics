<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Chefonomics')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v3 CDN with extended design tokens -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    spacing: {
                        '4.5': '1.125rem',
                        '0.2': '0.125rem',
                    },
                    boxShadow: {
                        '2xs': '0 1px 2px 0 rgba(15, 23, 42, 0.04)',
                        'xs': '0 1px 3px 0 rgba(15, 23, 42, 0.05), 0 1px 2px -1px rgba(15, 23, 42, 0.04)',
                        'card': '0 1px 3px rgba(15, 23, 42, 0.04), 0 10px 25px -5px rgba(15, 23, 42, 0.06)',
                        'card-hover': '0 6px 14px rgba(15, 23, 42, 0.05), 0 20px 38px -10px rgba(15, 23, 42, 0.10)',
                    },
                    backdropBlur: {
                        'xs': '3px',
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#1E372C',
                            dark: '#14261E',
                            light: '#EBF3EE',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Vite Scripts (Chart.js bundle) -->
    @vite(['resources/js/app.js'])

    <style>
        html, body {
            overflow-x: hidden;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #EEF2F0;
            background-image:
                radial-gradient(at 0% 0%, rgba(30, 55, 44, 0.055) 0px, transparent 48%),
                radial-gradient(at 100% 10%, rgba(16, 185, 129, 0.045) 0px, transparent 45%),
                radial-gradient(at 50% 100%, rgba(148, 163, 184, 0.06) 0px, transparent 50%);
            background-attachment: fixed;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Tabular numbers for financial consistency */
        .tabular-nums, table td, table th {
            font-variant-numeric: tabular-nums;
        }

        /* Minimalist subtle scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.45);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(100, 116, 139, 0.7);
        }

        /* Layered elevation on surface cards (prevents flat look) */
        main .bg-white.rounded-2xl {
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04),
                        0 8px 24px -6px rgba(15, 23, 42, 0.06),
                        inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border-color: rgba(203, 213, 225, 0.75);
            transition: box-shadow 0.22s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.22s ease,
                        transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Tactile elevated primary buttons */
        main button[class*="bg-[#1E372C]"],
        main a[class*="bg-[#1E372C]"],
        main button[class*="from-[#1E372C]"],
        main a[class*="from-[#1E372C]"] {
            box-shadow: 0 2px 6px rgba(30, 55, 44, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.18);
        }
        main button[class*="bg-[#1E372C]"]:hover,
        main a[class*="bg-[#1E372C]"]:hover,
        main button[class*="from-[#1E372C]"]:hover,
        main a[class*="from-[#1E372C]"]:hover {
            box-shadow: 0 6px 16px rgba(30, 55, 44, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        /* Elevated tables */
        main table thead tr {
            background: linear-gradient(to bottom, #F8FAFC, #F1F5F9) !important;
        }
        main table tbody tr {
            transition: background-color 0.15s ease;
        }
        main table tbody tr:hover {
            background-color: rgba(241, 245, 249, 0.65) !important;
        }

        main button, main a[class*="rounded-xl"], main a[class*="rounded-lg"] {
            transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }
        main button:active:not(:disabled) {
            transform: scale(0.98);
        }

        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        main select,
        main textarea {
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }

        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        main select:focus,
        main textarea:focus {
            outline: none;
            border-color: #1E372C;
            box-shadow: 0 0 0 3px rgba(30, 55, 44, 0.10);
        }

        /* Modal depth */
        [id*="Modal"] > div,
        [id*="modal"] > div {
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.28), 0 0 0 1px rgba(255, 255, 255, 0.6) inset !important;
        }

        /* Subtle entrance animations */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes modalPopIn {
            from { opacity: 0; transform: scale(0.96) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        main > * {
            animation: fadeSlideUp 0.28s ease-out;
        }
        [id*="Modal"]:not(.hidden) > div,
        [id*="modal"]:not(.hidden) > div {
            animation: modalPopIn 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
    @stack('styles')
</head>

<body class="text-slate-800 antialiased min-h-screen flex flex-col selection:bg-[#1E372C]/15 selection:text-[#1E372C]">

    <!-- 1. NAVBAR -->
    <x-navbar />

    <!-- 2. WRAPPER UTAMA -->
    <div class="max-w-[1600px] mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 lg:py-7 flex-1 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7">

        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main Content -->
        <main class="lg:col-span-10 space-y-6 min-w-0">

            <!-- ALERT ERROR SESSION -->
            @if(session('error'))
                <div id="alert-error" class="p-4 bg-white border border-rose-200/90 rounded-2xl flex items-center justify-between gap-3 text-rose-900 shadow-card">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-50 to-rose-100 border border-rose-200/70 flex items-center justify-center text-rose-600 shrink-0 shadow-2xs">
                            <i class="fa-solid fa-circle-exclamation text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-[11px] text-rose-800 uppercase tracking-wider">Pemberitahuan</p>
                            <p class="text-xs text-rose-700 font-medium mt-0.5 leading-relaxed">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="this.closest('#alert-error').remove()" class="text-rose-400 hover:text-rose-700 p-1.5 rounded-lg hover:bg-rose-50 transition leading-none cursor-pointer" title="Tutup">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            @endif

            <!-- ALERT SUKSES SESSION -->
            @if(session('success'))
                <div id="alert-success" class="p-4 bg-white border border-emerald-200/90 rounded-2xl flex items-center justify-between gap-3 text-emerald-900 shadow-card">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200/70 flex items-center justify-center text-emerald-700 shrink-0 shadow-2xs">
                            <i class="fa-solid fa-circle-check text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-[11px] text-emerald-800 uppercase tracking-wider">Berhasil</p>
                            <p class="text-xs text-emerald-700 font-medium mt-0.5 leading-relaxed">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="this.closest('#alert-success').remove()" class="text-emerald-400 hover:text-emerald-700 p-1.5 rounded-lg hover:bg-emerald-50 transition leading-none cursor-pointer" title="Tutup">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    @stack('scripts')
</body>

</html>
