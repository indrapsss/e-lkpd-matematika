@extends('layouts.app')
@section('title', 'Petunjuk E-LKPD')

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-r from-orange-500 to-amber-400 rounded-3xl p-6 mb-8 text-white shadow-xl">
        <div class="flex items-center gap-4">
            <div class="text-5xl">📋</div>
            <div>
                <h1 class="text-3xl font-fredoka">Petunjuk E-LKPD</h1>
                <p class="text-orange-100 font-semibold">Baca baik-baik sebelum mulai belajar ya!</p>
            </div>
        </div>
    </div>

    {{-- Intro --}}
    <div class="bg-amber-50 border-3 border-amber-200 rounded-2xl p-5 mb-6 text-center">
        <p class="text-amber-800 font-extrabold text-base">
            🌟 Ikuti petunjuk berikut agar kegiatan belajarmu berjalan lancar dan menyenangkan!
        </p>
    </div>

    {{-- Petunjuk Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        @foreach($petunjuk as $i => $item)
        <div class="bg-white rounded-2xl border-3 border-orange-100 p-5 flex items-start gap-4
                    hover:border-orange-300 hover:shadow-md transition-all duration-200
                    hover:-translate-y-0.5"
             style="animation: slideIn 0.4s ease-out {{ $i * 0.07 }}s both">
            <div class="w-12 h-12 bg-gradient-to-br from-orange-400 to-amber-400 rounded-xl
                        flex items-center justify-center text-2xl shrink-0 shadow-md">
                {{ $item['icon'] }}
            </div>
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="bg-orange-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-extrabold shrink-0">
                        {{ $i + 1 }}
                    </span>
                    <span class="text-gray-700 font-bold text-sm leading-snug">{{ $item['teks'] }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Alat yang dibutuhkan --}}
    <div class="bg-white border-3 border-orange-200 rounded-2xl p-6 mb-6">
        <h2 class="font-fredoka text-orange-600 text-xl mb-4 flex items-center gap-2">
            🛠️ Yang Kamu Butuhkan
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach([
                ['icon' => '💻', 'label' => 'Komputer / Tablet'],
                ['icon' => '🌐', 'label' => 'Koneksi Internet'],
                ['icon' => '🔊', 'label' => 'Speaker / Headset'],
                ['icon' => '📝', 'label' => 'Buku Catatan'],
            ] as $alat)
            <div class="bg-orange-50 rounded-xl p-3 text-center">
                <div class="text-3xl mb-1">{{ $alat['icon'] }}</div>
                <p class="text-orange-700 font-bold text-xs">{{ $alat['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Navigation buttons --}}
    <div class="flex flex-wrap gap-3 justify-between">
        <a href="{{ route('menu') }}"
           class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-3 rounded-full transition-all hover:-translate-y-0.5">
            ← Menu Utama
        </a>
        <a href="{{ route('tujuan') }}"
           class="flex items-center gap-2 bg-gradient-to-r from-orange-500 to-amber-400 hover:from-orange-600 hover:to-amber-500 text-white font-bold px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5">
            Selanjutnya: CP & TP →
        </a>
    </div>

<style>
    .border-3 { border-width: 3px; }
    @keyframes slideIn {
        from { opacity:0; transform:translateX(-15px); }
        to   { opacity:1; transform:translateX(0); }
    }
</style>
@endsection
