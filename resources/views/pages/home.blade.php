<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-LKPD Matematika Kelas 3 SD</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'nunito':  ['Nunito', 'sans-serif'],
                        'fredoka': ['Fredoka One', 'cursive'],
                    },
                    animation: {
                        'float': 'float 3s ease-in-out infinite',
                        'pop':   'popIn 0.5s cubic-bezier(0.175,0.885,0.32,1.275)',
                        'spin-slow': 'spin 8s linear infinite',
                    },
                    keyframes: {
                        float:  { '0%,100%': { transform:'translateY(0)' }, '50%': { transform:'translateY(-14px)' } },
                        popIn:  { '0%': { transform:'scale(0.5)', opacity:'0' }, '100%': { transform:'scale(1)', opacity:'1' } },
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family:'Nunito',sans-serif; overflow-x:hidden; }
        h1,h2,.fredoka { font-family:'Fredoka One',cursive; }
        .dot-bg {
            background-color: #fff7ed;
            background-image: radial-gradient(#fdba74 1.5px, transparent 1.5px);
            background-size: 28px 28px;
        }
        .input-fun {
            border: 3px solid #fdba74; border-radius: 14px; font-family:'Nunito',sans-serif;
            font-weight:700; font-size:1.05rem; padding:12px 18px; width:100%;
            transition:all 0.2s; background:white; color:#1c1917;
        }
        .input-fun:focus { outline:none; border-color:#f97316; box-shadow:0 0 0 4px rgba(249,115,22,0.2); transform:scale(1.01); }
        .btn-fun {
            font-family:'Fredoka One',cursive; letter-spacing:0.5px; border-radius:50px;
            padding:14px 36px; font-size:1.2rem; transition:all 0.2s cubic-bezier(0.175,0.885,0.32,1.275);
            box-shadow:0 5px 0 rgba(0,0,0,0.15);
        }
        .btn-fun:hover  { transform:translateY(-4px); box-shadow:0 9px 0 rgba(0,0,0,0.15); }
        .btn-fun:active { transform:translateY(1px);  box-shadow:0 2px 0 rgba(0,0,0,0.1); }
        /* Ribbon */
        .ribbon {
            background: linear-gradient(135deg, #f97316, #fbbf24);
            clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 50%, calc(100% - 20px) 100%, 0 100%);
        }

        /* Decorative circles */
        .deco-circle {
            position:absolute; border-radius:50%; opacity:0.15;
            animation: float 4s ease-in-out infinite;
        }
    </style>
</head>

<body class="min-h-screen dot-bg flex items-center justify-center p-4" x-data>

    {{-- Decorative floating elements --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="deco-circle w-64 h-64 bg-orange-400 -top-20 -left-20" style="animation-delay:0s"></div>
        <div class="deco-circle w-48 h-48 bg-yellow-400 top-1/4 -right-16" style="animation-delay:1s"></div>
        <div class="deco-circle w-32 h-32 bg-orange-300 bottom-20 left-10" style="animation-delay:2s"></div>
        <div class="deco-circle w-56 h-56 bg-amber-300 -bottom-10 -right-10" style="animation-delay:0.5s"></div>

        {{-- Floating emoji stickers --}}
        <div class="absolute top-12 left-12 text-4xl" style="animation:float 3s ease-in-out infinite">🧮</div>
        <div class="absolute top-24 right-20 text-3xl" style="animation:float 3.5s ease-in-out infinite 0.5s">⭐</div>
        <div class="absolute bottom-32 left-24 text-3xl" style="animation:float 4s ease-in-out infinite 1s">🍎</div>
        <div class="absolute bottom-16 right-16 text-4xl" style="animation:float 2.8s ease-in-out infinite 1.5s">🌟</div>
        <div class="absolute top-1/2 left-8 text-2xl" style="animation:float 3.2s ease-in-out infinite 0.8s">✏️</div>
        <div class="absolute top-1/3 right-8 text-2xl" style="animation:float 3.8s ease-in-out infinite 0.3s">📚</div>
    </div>

    {{-- Main Card --}}
    <div class="w-full max-w-lg relative z-10">

        {{-- Cover Card --}}
        <div class="bg-white rounded-3xl overflow-hidden shadow-2xl border-4 border-orange-300">

            {{-- Header Banner --}}
            <div class="bg-gradient-to-br from-orange-500 via-orange-400 to-amber-400 px-8 py-10 text-center relative overflow-hidden">
                {{-- Background pattern in header --}}
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-2 left-4 text-5xl">×</div>
                    <div class="absolute top-6 right-8 text-4xl">+</div>
                    <div class="absolute bottom-4 left-12 text-3xl">÷</div>
                    <div class="absolute bottom-2 right-4 text-5xl">×</div>
                </div>

                {{-- Rotating gear decoration --}}
                <div class="text-5xl mb-3 inline-block animate-spin-slow">⚙️</div>

                {{-- Ribbon label --}}
                <div class="inline-block ribbon text-white text-xs font-bold px-5 py-1.5 mb-4 tracking-widest uppercase">
                    Lembar Kerja Peserta Didik Digital
                </div>

                <h1 class="fredoka text-white text-4xl leading-tight drop-shadow-md">
                    E-LKPD
                </h1>
                <h2 class="fredoka text-orange-100 text-2xl mt-1">
                    Matematika
                </h2>
                <div class="mt-3 inline-block bg-white/20 backdrop-blur rounded-full px-5 py-2">
                    <p class="text-white font-extrabold text-lg">Kelas 3 Sekolah Dasar</p>
                </div>

                <div class="mt-4 bg-white/25 rounded-2xl px-4 py-2 text-white font-bold text-sm">
                    📐 Perkalian Sebagai Penjumlahan Berulang
                </div>
            </div>

            {{-- Form Section --}}
            <div class="px-8 py-8">
                <div class="text-center mb-6">
                    <div class="text-4xl mb-2">👋</div>
                    <h3 class="fredoka text-orange-600 text-2xl">Halo, Teman!</h3>
                    <p class="text-gray-500 font-semibold text-sm mt-1">Isi namamu sebelum mulai belajar ya!</p>
                </div>

                {{-- Flash error --}}
                @if($errors->any())
                <div class="bg-red-50 border-2 border-red-200 rounded-2xl px-4 py-3 mb-4">
                    @foreach($errors->all() as $error)
                    <p class="text-red-600 font-bold text-sm flex items-center gap-2">
                        <span>❌</span> {{ $error }}
                    </p>
                    @endforeach
                </div>
                @endif

                <form action="{{ route('mulai') }}" method="POST" x-data="{ nama: '', kelas: '', loading: false }" @submit="loading = true">
                    @csrf

                    {{-- Nama --}}
                    <div class="mb-5">
                        <label class="block text-orange-700 font-extrabold text-sm mb-2 ml-1">
                            ✏️ Nama Lengkap
                        </label>
                        <input
                            type="text"
                            name="nama"
                            x-model="nama"
                            placeholder="Tulis namamu di sini..."
                            class="input-fun"
                            value="{{ old('nama') }}"
                            required
                            autocomplete="off"
                        >
                    </div>

                    {{-- Kelas --}}
                    <div class="mb-7">
                        <label class="block text-orange-700 font-extrabold text-sm mb-2 ml-1">
                            🏫 Kelas
                        </label>
                        <select name="kelas" class="input-fun" required x-model="kelas">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach(['3A','3B','3C','3D','3E','3F'] as $k)
                            <option value="{{ $k }}" {{ old('kelas') == $k ? 'selected' : '' }}>
                                Kelas {{ $k }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        :disabled="loading || nama.length < 2 || !kelas"
                        class="btn-fun w-full bg-gradient-to-r from-orange-500 to-amber-400 hover:from-orange-600 hover:to-amber-500 text-white disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                    >
                        <span x-show="!loading">🚀 Mulai Belajar!</span>
                        <span x-show="loading">⏳ Memuat...</span>
                    </button>
                </form>

                {{-- Decorative math facts --}}
                <div class="mt-6 grid grid-cols-3 gap-2">
                    @foreach(['2×3=6','4×5=20','3×7=21'] as $fact)
                    <div class="bg-orange-50 border-2 border-orange-100 rounded-xl py-2 text-center text-orange-500 font-extrabold text-sm">
                        {{ $fact }}
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bottom label --}}
        <p class="text-center text-orange-400 font-bold text-xs mt-4">
            🌟 Belajar matematika itu menyenangkan! 🌟
        </p>
    </div>

</body>
</html>
