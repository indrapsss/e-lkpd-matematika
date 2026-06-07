@extends('layouts.app')

@section('title', 'Menu Utama')

@section('content')
<div x-data>

    {{-- Welcome Banner --}}
    <div class="bg-gradient-to-r from-orange-500 to-amber-400 rounded-3xl p-6 mb-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-7xl opacity-20 select-none">🧮</div>
        <div class="relative z-10">
            <p class="font-extrabold text-orange-100 text-sm uppercase tracking-widest">Selamat Datang!</p>
            <h1 class="text-3xl md:text-4xl mt-1 leading-tight">
                Halo, <span class="text-yellow-200">{{ session('nama_siswa') }}</span>! 👋
            </h1>
            <p class="text-orange-100 font-semibold mt-1">{{ session('kelas_siswa') }} &nbsp;|&nbsp; E-LKPD Matematika</p>
            <p class="text-white/80 text-sm mt-3 font-semibold">
                📐 Materi: <span class="text-yellow-200">Perkalian Sebagai Penjumlahan Berulang</span>
            </p>
        </div>
    </div>

    {{-- Menu Cards --}}
    <h2 class="text-orange-700 text-2xl mb-5 font-fredoka tracking-wide text-center">
        📚 Pilih Menu Pembelajaran
    </h2>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($menus as $i => $menu)
        <a href="{{ route($menu['route']) }}"
           class="group bg-white rounded-2xl border-3 border-orange-100 hover:border-orange-400 p-5 text-center
                  shadow-md hover:shadow-xl transition-all duration-200 hover:-translate-y-1 hover:scale-102
                  block cursor-pointer"
           style="animation: popIn 0.4s ease-out {{ $i * 0.08 }}s both">
            <div class="text-4xl mb-3 group-hover:scale-125 transition-transform duration-300 inline-block">
                {{ $menu['icon'] }}
            </div>
            <h3 class="font-fredoka text-gray-800 text-lg leading-tight group-hover:text-orange-600 transition-colors">
                {{ $menu['title'] }}
            </h3>
            <p class="text-gray-400 text-xs font-semibold mt-1 leading-snug">
                {{ $menu['description'] }}
            </p>
            <div class="mt-3 h-1.5 rounded-full bg-gradient-to-r {{ $menu['color'] }} opacity-60 group-hover:opacity-100 transition-opacity"></div>
        </a>
        @endforeach
    </div>

    {{-- Progress section --}}
    @if(session('nilai'))
    <div class="mt-8 bg-green-50 border-2 border-green-200 rounded-2xl p-5">
        <div class="flex items-center gap-3">
            <span class="text-3xl">🏆</span>
            <div>
                <p class="font-extrabold text-green-800">Nilai Latihanmu: {{ session('nilai') }}/100</p>
                <p class="text-green-600 text-sm font-semibold">
                    @if(session('nilai') >= 80) Luar biasa! Kamu sudah menguasai materi ini!
                    @elseif(session('nilai') >= 60) Bagus! Terus berlatih ya!
                    @else Jangan menyerah, coba lagi!
                    @endif
                </p>
            </div>
        </div>
        <div class="mt-3 bg-green-100 rounded-full h-4 overflow-hidden">
            <div class="bg-gradient-to-r from-green-400 to-emerald-500 h-full rounded-full progress-bar"
                 style="width: {{ session('nilai') }}%"></div>
        </div>
    </div>
    @endif

    {{-- Info card --}}
    <div class="mt-6 bg-orange-50 border-2 border-orange-200 rounded-2xl p-4 text-center">
        <p class="text-orange-700 font-bold text-sm">
            💡 <strong>Tips:</strong> Kerjakan secara berurutan ya — mulai dari Petunjuk sampai Refleksi!
        </p>
    </div>

</div>

<style>
    @keyframes popIn {
        from { opacity:0; transform:scale(0.8) translateY(10px); }
        to   { opacity:1; transform:scale(1) translateY(0); }
    }
    .border-3 { border-width: 3px; }
</style>
@endsection
