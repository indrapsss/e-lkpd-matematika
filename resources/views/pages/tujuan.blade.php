@extends('layouts.app')
@section('title', 'CP & Tujuan Pembelajaran')

@section('content')

    {{-- Header --}}
    <div class="bg-gradient-to-r from-yellow-500 to-orange-500 rounded-3xl p-6 mb-8 text-white shadow-xl">
        <div class="flex items-center gap-4">
            <div class="text-5xl">🎯</div>
            <div>
                <h1 class="text-3xl font-fredoka">Capaian & Tujuan Pembelajaran</h1>
                <p class="text-yellow-100 font-semibold">Apa yang akan kamu capai hari ini?</p>
            </div>
        </div>
    </div>

    {{-- CP Card --}}
    <div class="bg-white rounded-2xl border-3 border-yellow-300 overflow-hidden mb-6 shadow-md">
        {{-- CP Header --}}
        <div class="bg-gradient-to-r from-yellow-400 to-orange-400 px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="bg-white/30 rounded-xl px-3 py-1.5 font-fredoka text-white text-lg">
                    CP
                </div>
                <div>
                    <h2 class="font-fredoka text-white text-xl">Capaian Pembelajaran</h2>
                    <p class="text-yellow-100 text-xs font-semibold">{{ $cp['fase'] }}</p>
                </div>
            </div>
        </div>
        {{-- CP Body --}}
        <div class="p-6">
            <div class="flex gap-3 mb-4">
                <span class="bg-orange-100 text-orange-600 font-extrabold text-xs px-3 py-1 rounded-full">
                    Elemen: {{ $cp['elemen'] }}
                </span>
                <span class="bg-yellow-100 text-yellow-700 font-extrabold text-xs px-3 py-1 rounded-full">
                    Kode: {{ $cp['kode'] }}
                </span>
            </div>
            <div class="bg-orange-50 border-l-4 border-orange-400 rounded-r-xl p-4">
                <p class="text-gray-700 font-bold text-base leading-relaxed">
                    📖 {{ $cp['deskripsi'] }}
                </p>
            </div>
        </div>
    </div>

    {{-- TP Cards --}}
    <div class="bg-white rounded-2xl border-3 border-orange-200 overflow-hidden mb-6 shadow-md">
        {{-- TP Header --}}
        <div class="bg-gradient-to-r from-orange-500 to-red-400 px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="bg-white/30 rounded-xl px-3 py-1.5 font-fredoka text-white text-lg">TP</div>
                <div>
                    <h2 class="font-fredoka text-white text-xl">Tujuan Pembelajaran</h2>
                    <p class="text-orange-100 text-xs font-semibold">Yang akan kamu kuasai setelah belajar</p>
                </div>
            </div>
        </div>
        {{-- TP List --}}
        <div class="p-6 space-y-4">
            @foreach($tp as $item)
            <div class="flex items-start gap-4 p-4 bg-orange-50 rounded-xl border border-orange-100
                        hover:bg-orange-100 hover:border-orange-200 transition-all"
                 style="animation: slideUp 0.4s ease-out {{ ($item['nomor']-1)*0.1 }}s both">
                {{-- Number badge --}}
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-400 rounded-full
                            flex items-center justify-center text-white font-fredoka text-lg shrink-0 shadow-md">
                    {{ $item['nomor'] }}
                </div>
                <div class="flex-1">
                    <p class="text-gray-700 font-bold text-sm leading-relaxed">{{ $item['teks'] }}</p>
                    <span class="inline-block mt-2 bg-white border border-orange-200 text-orange-600 font-extrabold text-xs px-3 py-1 rounded-full">
                        {{ $item['level'] }}
                    </span>
                </div>
                <div class="text-2xl shrink-0">
                    @if($item['nomor'] == 1) 💡
                    @elseif($item['nomor'] == 2) 🔄
                    @elseif($item['nomor'] == 3) 🧮
                    @else 📝
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Motivasi Box --}}
    <div class="bg-gradient-to-r from-orange-50 to-yellow-50 border-3 border-orange-200 rounded-2xl p-5 mb-6 text-center">
        <div class="text-4xl mb-3">💪</div>
        <p class="text-orange-800 font-extrabold text-base">
            Ayo kita capai tujuan pembelajaran ini bersama-sama!
        </p>
        <p class="text-orange-500 font-semibold text-sm mt-1">
            Kamu pasti bisa! 🌟
        </p>
    </div>

    {{-- Navigation --}}
    <div class="flex flex-wrap gap-3 justify-between">
        <a href="{{ route('petunjuk') }}"
           class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-3 rounded-full transition-all">
            ← Petunjuk
        </a>
        <a href="{{ route('materi') }}"
           class="flex items-center gap-2 bg-gradient-to-r from-orange-500 to-amber-400 text-white font-bold px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5">
            Selanjutnya: Materi →
        </a>
    </div>

<style>
    .border-3 { border-width: 3px; }
    @keyframes slideUp {
        from { opacity:0; transform:translateY(20px); }
        to   { opacity:1; transform:translateY(0); }
    }
</style>
@endsection
