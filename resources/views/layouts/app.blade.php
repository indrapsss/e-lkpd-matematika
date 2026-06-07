<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-LKPD Matematika') | Kelas 3 SD</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts: Nunito (ramah anak) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'nunito': ['Nunito', 'sans-serif'],
                        'fredoka': ['Fredoka One', 'cursive'],
                    },
                    colors: {
                        primary:   { DEFAULT: '#f97316', light: '#fdba74', dark: '#ea580c', darker: '#c2410c' },
                        secondary: { DEFAULT: '#fbbf24', light: '#fde68a', dark: '#d97706' },
                        accent:    { DEFAULT: '#fb923c', light: '#fed7aa' },
                        cream:     { DEFAULT: '#fffbf5', dark: '#fef3c7' },
                    },
                    animation: {
                        'bounce-slow': 'bounce 2s infinite',
                        'wiggle':      'wiggle 1s ease-in-out infinite',
                        'float':       'float 3s ease-in-out infinite',
                        'pop-in':      'popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)',
                    },
                    keyframes: {
                        wiggle: {
                            '0%,100%': { transform: 'rotate(-3deg)' },
                            '50%':     { transform: 'rotate(3deg)' },
                        },
                        float: {
                            '0%,100%': { transform: 'translateY(0px)' },
                            '50%':     { transform: 'translateY(-10px)' },
                        },
                        popIn: {
                            '0%':   { transform: 'scale(0.5)', opacity: '0' },
                            '100%': { transform: 'scale(1)',   opacity: '1' },
                        },
                    },
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #fffbf5; }
        h1, h2, .font-fredoka { font-family: 'Fredoka One', cursive; }

        /* Scrollbar styling */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #fed7aa; border-radius: 4px; }
        ::-webkit-scrollbar-thumb { background: #f97316; border-radius: 4px; }

        /* Dot pattern background */
        .dot-bg {
            background-color: #fffbf5;
            background-image: radial-gradient(#fdba74 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Wobbly card effect */
        .card-fun {
            border-radius: 20px;
            box-shadow: 5px 5px 0 #f97316;
            transition: all 0.2s ease;
        }
        .card-fun:hover {
            transform: translate(-3px, -3px);
            box-shadow: 8px 8px 0 #ea580c;
        }

        /* Nav active state */
        .nav-active { background-color: #f97316; color: white !important; }

        /* Input fun style */
        .input-fun {
            border: 3px solid #fdba74;
            border-radius: 12px;
            background: white;
            transition: all 0.2s;
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
        }
        .input-fun:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.2);
            transform: scale(1.02);
        }
        .input-fun.correct  { border-color: #22c55e; background-color: #f0fdf4; }
        .input-fun.incorrect { border-color: #ef4444; background-color: #fef2f2; }

        /* Drag & Drop styles */
        .drag-item {
            cursor: grab;
            transition: all 0.2s;
        }
        .drag-item:active { cursor: grabbing; transform: scale(1.05) rotate(2deg); }
        .drag-item.dragging { opacity: 0.5; }
        .drop-zone {
            border: 3px dashed #fdba74;
            border-radius: 12px;
            min-height: 60px;
            transition: all 0.2s;
        }
        .drop-zone.drag-over { border-color: #f97316; background-color: #fff7ed; transform: scale(1.02); }
        .drop-zone.matched  { border-color: #22c55e; background-color: #f0fdf4; border-style: solid; }
        .drop-zone.wrong    { border-color: #ef4444; background-color: #fef2f2; border-style: solid; }

        /* Progress bar */
        .progress-bar { transition: width 0.5s ease-in-out; }

        /* Page transition */
        .page-enter { animation: popIn 0.4s ease-out; }

        /* Sticker bounce */
        .sticker { animation: float 3s ease-in-out infinite; }
        .sticker:nth-child(2) { animation-delay: 0.5s; }
        .sticker:nth-child(3) { animation-delay: 1s; }

        /* Fun button */
        .btn-fun {
            font-family: 'Fredoka One', cursive;
            letter-spacing: 0.5px;
            border-radius: 50px;
            padding: 12px 28px;
            font-size: 1.1rem;
            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 0 rgba(0,0,0,0.15);
        }
        .btn-fun:hover  { transform: translateY(-3px); box-shadow: 0 7px 0 rgba(0,0,0,0.15); }
        .btn-fun:active { transform: translateY(1px);  box-shadow: 0 2px 0 rgba(0,0,0,0.15); }

        /* Clouds decoration */
        .cloud-decoration::before {
            content: '☁️';
            position: absolute;
            font-size: 2rem;
            opacity: 0.3;
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen dot-bg">

    {{-- ===== TOP NAVBAR ===== --}}
    @if(session()->has('nama_siswa'))
    <nav class="bg-white border-b-4 border-orange-400 sticky top-0 z-50 shadow-md">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">

            {{-- Logo/Brand --}}
            <a href="{{ route('menu') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-amber-400 rounded-xl flex items-center justify-center text-white text-xl shadow-md group-hover:rotate-12 transition-transform">
                    🧮
                </div>
                <div class="leading-tight">
                    <span class="font-fredoka text-orange-600 text-lg block leading-none">E-LKPD</span>
                    <span class="text-xs text-orange-400 font-bold">Matematika Kelas 3</span>
                </div>
            </a>

            {{-- Navigation Links --}}
            <div class="hidden md:flex items-center gap-1 text-sm font-bold">
                @foreach([
                    ['route' => 'petunjuk', 'label' => 'Petunjuk', 'icon' => '📋'],
                    ['route' => 'tujuan',   'label' => 'CP & TP',   'icon' => '🎯'],
                    ['route' => 'materi',   'label' => 'Materi',    'icon' => '📚'],
                    ['route' => 'latihan',  'label' => 'Latihan',   'icon' => '✏️'],
                    ['route' => 'refleksi', 'label' => 'Refleksi',  'icon' => '💭'],
                ] as $nav)
                <a href="{{ route($nav['route']) }}"
                   class="flex items-center gap-1 px-3 py-1.5 rounded-full text-orange-700 hover:bg-orange-100 transition-colors
                          {{ request()->routeIs($nav['route']) ? 'nav-active' : '' }}">
                    <span>{{ $nav['icon'] }}</span>
                    <span>{{ $nav['label'] }}</span>
                </a>
                @endforeach
            </div>

            {{-- User Badge + Logout --}}
            <div class="flex items-center gap-2">
                <div class="bg-orange-50 border-2 border-orange-200 rounded-full px-3 py-1 text-sm font-bold text-orange-700 hidden sm:block">
                    👤 {{ session('nama_siswa') }}
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            onclick="return confirm('Yakin mau keluar? Data latihanmu akan terhapus.')"
                            class="bg-orange-100 hover:bg-red-100 text-orange-600 hover:text-red-600 rounded-full px-3 py-1 text-sm font-bold transition-colors border-2 border-orange-200">
                        Keluar 👋
                    </button>
                </form>
            </div>

        </div>

        {{-- Mobile Navigation --}}
        <div class="md:hidden overflow-x-auto border-t border-orange-100">
            <div class="flex px-4 py-2 gap-1 min-w-max">
                @foreach([
                    ['route' => 'menu',     'label' => 'Menu',     'icon' => '🏠'],
                    ['route' => 'petunjuk', 'label' => 'Petunjuk', 'icon' => '📋'],
                    ['route' => 'tujuan',   'label' => 'CP & TP',  'icon' => '🎯'],
                    ['route' => 'materi',   'label' => 'Materi',   'icon' => '📚'],
                    ['route' => 'latihan',  'label' => 'Latihan',  'icon' => '✏️'],
                    ['route' => 'refleksi', 'label' => 'Refleksi', 'icon' => '💭'],
                ] as $nav)
                <a href="{{ route($nav['route']) }}"
                   class="flex flex-col items-center px-3 py-1 rounded-xl text-xs font-bold text-orange-700 whitespace-nowrap
                          {{ request()->routeIs($nav['route']) ? 'bg-orange-500 text-white' : 'hover:bg-orange-100' }}">
                    <span class="text-base">{{ $nav['icon'] }}</span>
                    <span>{{ $nav['label'] }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </nav>
    @endif

    {{-- ===== FLASH MESSAGES ===== --}}
    @if(session()->has('success') || session()->has('warning') || session()->has('info'))
    <div class="max-w-5xl mx-auto px-4 mt-4" id="flash-msg">
        @if(session('success'))
        <div class="bg-green-50 border-2 border-green-300 text-green-800 rounded-2xl px-5 py-3 flex items-center gap-3 font-bold animate-pop-in">
            <span class="text-2xl">✅</span> {{ session('success') }}
        </div>
        @endif
        @if(session('warning'))
        <div class="bg-yellow-50 border-2 border-yellow-300 text-yellow-800 rounded-2xl px-5 py-3 flex items-center gap-3 font-bold">
            <span class="text-2xl">⚠️</span> {{ session('warning') }}
        </div>
        @endif
        @if(session('info'))
        <div class="bg-blue-50 border-2 border-blue-300 text-blue-800 rounded-2xl px-5 py-3 flex items-center gap-3 font-bold">
            <span class="text-2xl">ℹ️</span> {{ session('info') }}
        </div>
        @endif
    </div>
    <script>setTimeout(() => { const el = document.getElementById('flash-msg'); if(el) el.style.opacity='0', el.style.transition='opacity 0.5s', setTimeout(()=>el.remove(),500); }, 4000);</script>
    @endif

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="max-w-5xl mx-auto px-4 py-6 page-enter">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="mt-12 bg-orange-600 text-white py-4 text-center">
        <p class="font-bold text-sm">
            🧮 E-LKPD Matematika Kelas 3 SD &nbsp;|&nbsp;
            <span class="opacity-75">Materi Perkalian Sebagai Penjumlahan Berulang</span>
        </p>
        <p class="text-orange-200 text-xs mt-1">Dikembangkan untuk pembelajaran yang menyenangkan 🌟</p>
    </footer>

    @stack('scripts')
</body>
</html>
