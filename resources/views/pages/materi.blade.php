@extends('layouts.app')
@section('title', 'Materi Pembelajaran')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap');

    .font-comic { font-family: 'Comic Neue', cursive; }
    .font-fredoka { font-family: 'Fredoka One', cursive; }
    .font-nunito { font-family: 'Nunito', sans-serif; }

    /* Custom styles for realistic look */
    .plate {
        background: radial-gradient(ellipse at center, #e0f2fe 0%, #bae6fd 100%);
        box-shadow: inset 0 -2px 4px rgba(0,0,0,0.1), 0 4px 6px rgba(0,0,0,0.05);
    }
    
    .apple-shadow {
        filter: drop-shadow(0 4px 3px rgba(0,0,0,0.2));
    }

    .star-shadow {
        filter: drop-shadow(0 2px 2px rgba(234, 179, 8, 0.4));
    }

    .cloud-bubble {
        position: relative;
        background: #fef08a;
        border-radius: 50%;
    }
    .cloud-bubble::before, .cloud-bubble::after {
        content: '';
        position: absolute;
        background: #fef08a;
        border-radius: 50%;
        z-index: -1;
    }
    .cloud-bubble::before {
        width: 30px; height: 30px;
        top: -10px; left: 10px;
    }
    .cloud-bubble::after {
        width: 40px; height: 40px;
        top: -15px; right: 10px;
    }
    
    .bracket-svg {
        width: 100%;
        height: 12px;
        margin-top: 4px;
        overflow: visible;
    }
    .bracket-path {
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Background pattern like a notebook */
    .notebook-bg {
        background-color: #f8fafc;
        background-image: linear-gradient(#e2e8f0 1px, transparent 1px);
        background-size: 100% 2rem;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto font-nunito pb-12">

    {{-- Title Banner --}}
    <div class="flex justify-center mb-8">
        <div class="bg-[#fee5b5] border-[3px] border-black rounded-full px-6 md:px-8 py-3 relative shadow-[4px_4px_0_0_rgba(0,0,0,1)]">
            <h1 class="font-fredoka text-2xl md:text-3xl lg:text-4xl text-black tracking-wide">Materi Pembelajaran</h1>
            <div class="hidden sm:block absolute -right-12 bottom-0 text-gray-500 text-xl font-bold tracking-widest">>>>>></div>
        </div>
    </div>

    {{-- Section 1: Intro --}}
    <div class="mb-8 pl-4">
        <h2 class="font-fredoka text-3xl text-black mb-3 uppercase tracking-wide">APA ITU PERKALIAN?</h2>
        <div class="bg-[#fbf1dc] border border-[#e6d5b8] p-6 text-lg text-black font-semibold leading-relaxed shadow-sm">
            <p class="mb-2">
                Perkalian adalah cara cepat untuk menjumlahkan angka yang sama berulang-ulang. Jadi, kita tidak perlu menulis penjumlahan panjang.
            </p>
            <p class="mb-2 font-bold">Contohnya:</p>
            <p class="mb-2 text-xl font-comic text-gray-800">
                4 × 3 artinya 3 + 3 + 3 + 3
            </p>
            <p class="mb-2 font-bold text-xl">Hasilnya adalah 12.</p>
            <p>
                Jadi, perkalian itu bukan hanya dihafal, tapi juga bisa dipahami sebagai penjumlahan yang diulang.
            </p>
        </div>
    </div>

    {{-- Section 2: CONTOH --}}
    <div class="mb-10 text-center relative">
        <div class="inline-block relative">
            <div class="absolute -inset-4 text-yellow-300 text-4xl flex justify-between items-center z-0 pointer-events-none">
                <span class="transform -translate-x-6 -rotate-12">✨</span>
                <span class="transform translate-x-6 rotate-12">✨</span>
            </div>
            <div class="bg-[#1c64d8] text-white font-fredoka text-3xl px-10 py-3 rounded-2xl relative z-10 shadow-[0_4px_0_0_#1e3a8a] border-2 border-white ring-4 ring-[#1c64d8]/20">
                CONTOH
            </div>
        </div>
        <div class="mt-6 flex justify-center items-center gap-3">
            <h3 class="font-bold text-xl text-black bg-yellow-100/50 px-4 py-2 rounded-full">
                Perkalian sebagai <span class="text-red-500 font-extrabold">Penjumlahan Berulang</span>
            </h3>
            <span class="text-4xl">✏️</span>
        </div>
    </div>

    {{-- Contoh 1 (Apples) --}}
    <div class="border-[3px] border-[#4a90e2] rounded-3xl bg-white mb-8 relative pt-8 pb-4 px-4 sm:px-6 shadow-sm overflow-visible">
        {{-- Tag Contoh 1 --}}
        <div class="absolute -top-4 left-6 bg-[#1c64d8] text-white font-fredoka px-6 py-1.5 rounded-full border-2 border-white shadow-sm text-lg">
            Contoh 1
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            
            {{-- Left Side: Visuals --}}
            <div class="lg:col-span-7">
                <div class="flex flex-wrap justify-around items-end gap-2 mb-6 mt-4">
                    {{-- 4 Groups of 3 Apples --}}
                    @for($i = 0; $i < 4; $i++)
                    <div class="flex flex-col items-center">
                        <div class="relative w-24 h-24 flex items-end justify-center pb-3">
                            <!-- Apples -->
                            <div class="relative z-10 flex gap-0 justify-center">
                                <span class="text-4xl apple-shadow transform -rotate-12 translate-y-1 translate-x-2">🍎</span>
                                <span class="text-4xl apple-shadow z-20">🍎</span>
                                <span class="text-4xl apple-shadow transform rotate-12 translate-y-1 -translate-x-2">🍎</span>
                            </div>
                            <!-- Plate -->
                            <div class="absolute bottom-1 w-24 h-7 plate rounded-[100%] border border-blue-200 z-0"></div>
                        </div>
                        
                        <!-- Bracket -->
                        <div class="w-full px-2">
                            <svg class="bracket-svg stroke-blue-500" viewBox="0 0 100 20" preserveAspectRatio="none">
                                <path class="bracket-path" d="M0,0 Q0,20 50,20 Q100,20 100,0"></path>
                            </svg>
                        </div>
                        <span class="text-[#1c64d8] font-extrabold text-2xl mt-1 font-comic">3</span>
                    </div>
                    @endfor
                </div>
                
                {{-- Text --}}
                <div class="border-2 border-[#4a90e2] rounded-full py-2 px-6 text-center mx-auto max-w-md bg-blue-50/30">
                    <p class="text-gray-800 font-bold text-lg">
                        Ada <span class="text-[#1c64d8] font-extrabold">4</span> kelompok, setiap kelompok ada <span class="text-[#1c64d8] font-extrabold">3</span> apel.
                    </p>
                </div>
            </div>

            {{-- Right Side: Math --}}
            <div class="lg:col-span-5 relative">
                <!-- Dashed separator for desktop -->
                <div class="hidden lg:block absolute -left-3 top-0 bottom-0 border-l-2 border-dashed border-gray-300"></div>
                
                <div class="flex flex-col items-center justify-center gap-6 h-full pl-0 lg:pl-6 xl:pr-28 relative">
                    
                    <!-- Penjumlahan -->
                    <div class="text-center w-full">
                        <div class="bg-blue-100 text-[#1c64d8] font-bold text-sm px-4 py-1 rounded-full inline-block mb-3">
                            Penjumlahan Berulang
                        </div>
                        <div class="font-comic text-2xl font-bold flex justify-center items-center gap-2 flex-wrap">
                            <span class="text-[#1c64d8] text-3xl">3</span> <span>+</span>
                            <span class="text-[#1c64d8] text-3xl">3</span> <span>+</span>
                            <span class="text-[#1c64d8] text-3xl">3</span> <span>+</span>
                            <span class="text-[#1c64d8] text-3xl">3</span> <span>=</span>
                            <span class="text-red-500 text-3xl">12</span>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="w-32 border-b-2 border-dashed border-gray-300"></div>

                    <!-- Perkalian -->
                    <div class="text-center w-full">
                        <div class="bg-blue-100 text-[#1c64d8] font-bold text-sm px-4 py-1 rounded-full inline-block mb-3">
                            Perkalian
                        </div>
                        <div class="font-comic text-2xl font-bold flex justify-center items-center gap-3">
                            <span class="text-[#1c64d8] text-4xl">4</span> <span class="text-xl">×</span>
                            <span class="text-[#1c64d8] text-4xl">3</span> <span class="text-xl">=</span>
                            <span class="text-red-500 text-4xl">12</span>
                        </div>
                    </div>
                    
                    <!-- Thought Bubble (Desktop) -->
                    <div class="absolute right-0 top-1/2 transform -translate-y-1/2 hidden xl:flex items-center justify-center w-28 h-28 bg-[#ffebb3] border-2 border-[#fcd34d] rounded-full shadow-sm z-20" style="border-radius: 60% 40% 50% 50% / 40% 50% 60% 50%;">
                        <div class="text-center">
                            <p class="text-xs font-bold text-gray-700">Jadi,</p>
                            <p class="font-comic font-extrabold text-[#1c64d8] text-xl">4 × 3 =</p>
                            <p class="font-comic font-extrabold text-red-500 text-2xl">12</p>
                        </div>
                        <!-- Tiny bubbles -->
                        <div class="absolute -bottom-2 -left-3 w-4 h-4 bg-[#ffebb3] border border-[#fcd34d] rounded-full"></div>
                        <div class="absolute -bottom-5 -left-6 w-2 h-2 bg-[#ffebb3] border border-[#fcd34d] rounded-full"></div>
                    </div>
                    
                    <!-- Thought Bubble (Mobile) -->
                    <div class="xl:hidden flex items-center justify-center w-28 h-28 bg-[#ffebb3] border-2 border-[#fcd34d] rounded-full shadow-sm z-20 mt-4 mx-auto" style="border-radius: 60% 40% 50% 50% / 40% 50% 60% 50%;">
                        <div class="text-center">
                            <p class="text-xs font-bold text-gray-700">Jadi,</p>
                            <p class="font-comic font-extrabold text-[#1c64d8] text-xl">4 × 3 =</p>
                            <p class="font-comic font-extrabold text-red-500 text-2xl">12</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Contoh 2 (Stars) --}}
    <div class="border-[3px] border-[#5fb260] rounded-3xl bg-white mb-10 relative pt-8 pb-4 px-4 sm:px-6 shadow-sm overflow-visible">
        {{-- Tag Contoh 2 --}}
        <div class="absolute -top-4 left-6 bg-[#5fb260] text-white font-fredoka px-6 py-1.5 rounded-full border-2 border-white shadow-sm text-lg">
            Contoh 2
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            
            {{-- Left Side: Visuals --}}
            <div class="lg:col-span-7">
                <div class="flex flex-wrap justify-around items-end gap-2 mb-6 mt-4">
                    {{-- 5 Groups of 2 Stars --}}
                    @for($i = 0; $i < 5; $i++)
                    <div class="flex flex-col items-center">
                        <!-- Card for stars -->
                        <div class="w-16 h-[5.5rem] border-2 border-[#5fb260] rounded-xl bg-green-50 flex flex-col items-center justify-center gap-1 shadow-sm">
                            <span class="text-3xl star-shadow">⭐</span>
                            <span class="text-3xl star-shadow">⭐</span>
                        </div>
                        
                        <!-- Bracket -->
                        <div class="w-full px-1">
                            <svg class="bracket-svg stroke-[#5fb260]" viewBox="0 0 100 20" preserveAspectRatio="none">
                                <path class="bracket-path" d="M0,0 Q0,20 50,20 Q100,20 100,0"></path>
                            </svg>
                        </div>
                        <span class="text-[#5fb260] font-extrabold text-2xl mt-1 font-comic">2</span>
                    </div>
                    @endfor
                </div>
                
                {{-- Text --}}
                <div class="border-2 border-[#5fb260] rounded-full py-2 px-6 text-center mx-auto max-w-md bg-green-50/30">
                    <p class="text-gray-800 font-bold text-lg">
                        Ada <span class="text-[#5fb260] font-extrabold">5</span> kelompok, setiap kelompok ada <span class="text-[#5fb260] font-extrabold">2</span> bintang.
                    </p>
                </div>
            </div>

            {{-- Right Side: Math --}}
            <div class="lg:col-span-5 relative">
                <!-- Dashed separator for desktop -->
                <div class="hidden lg:block absolute -left-3 top-0 bottom-0 border-l-2 border-dashed border-gray-300"></div>
                
                <div class="flex flex-col items-center justify-center gap-6 h-full pl-0 lg:pl-6 xl:pr-28 relative">
                    
                    <!-- Penjumlahan -->
                    <div class="text-center w-full">
                        <div class="bg-green-100 text-[#4c974d] font-bold text-sm px-4 py-1 rounded-full inline-block mb-3">
                            Penjumlahan Berulang
                        </div>
                        <div class="font-comic text-2xl font-bold flex justify-center items-center gap-1.5 flex-wrap">
                            <span class="text-[#5fb260] text-3xl">2</span> <span>+</span>
                            <span class="text-[#5fb260] text-3xl">2</span> <span>+</span>
                            <span class="text-[#5fb260] text-3xl">2</span> <span>+</span>
                            <span class="text-[#5fb260] text-3xl">2</span> <span>+</span>
                            <span class="text-[#5fb260] text-3xl">2</span> <span>=</span>
                            <span class="text-red-500 text-3xl">10</span>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="w-32 border-b-2 border-dashed border-gray-300"></div>

                    <!-- Perkalian -->
                    <div class="text-center w-full">
                        <div class="bg-green-100 text-[#4c974d] font-bold text-sm px-4 py-1 rounded-full inline-block mb-3">
                            Perkalian
                        </div>
                        <div class="font-comic text-2xl font-bold flex justify-center items-center gap-3">
                            <span class="text-[#5fb260] text-4xl">5</span> <span class="text-xl">×</span>
                            <span class="text-[#5fb260] text-4xl">2</span> <span class="text-xl">=</span>
                            <span class="text-red-500 text-4xl">10</span>
                        </div>
                    </div>
                    
                    <!-- Thought Bubble (Desktop) -->
                    <div class="absolute right-0 top-1/2 transform -translate-y-1/2 hidden xl:flex items-center justify-center w-28 h-28 bg-[#ffebb3] border-2 border-[#fcd34d] rounded-full shadow-sm z-20" style="border-radius: 50% 60% 40% 50% / 50% 40% 60% 50%;">
                        <div class="text-center">
                            <p class="text-xs font-bold text-gray-700">Jadi,</p>
                            <p class="font-comic font-extrabold text-[#5fb260] text-xl">5 × 2 =</p>
                            <p class="font-comic font-extrabold text-red-500 text-2xl">10</p>
                        </div>
                        <!-- Tiny bubbles -->
                        <div class="absolute -bottom-2 -left-3 w-4 h-4 bg-[#ffebb3] border border-[#fcd34d] rounded-full"></div>
                        <div class="absolute -bottom-5 -left-6 w-2 h-2 bg-[#ffebb3] border border-[#fcd34d] rounded-full"></div>
                    </div>

                    <!-- Thought Bubble (Mobile) -->
                    <div class="xl:hidden flex items-center justify-center w-28 h-28 bg-[#ffebb3] border-2 border-[#fcd34d] rounded-full shadow-sm z-20 mt-4 mx-auto" style="border-radius: 50% 60% 40% 50% / 50% 40% 60% 50%;">
                        <div class="text-center">
                            <p class="text-xs font-bold text-gray-700">Jadi,</p>
                            <p class="font-comic font-extrabold text-[#5fb260] text-xl">5 × 2 =</p>
                            <p class="font-comic font-extrabold text-red-500 text-2xl">10</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Summary --}}
    <div class="flex items-center justify-center gap-4 mt-8 px-4">
        <div class="text-4xl animate-pulse">💡</div>
        <div class="bg-[#fef4cc] border-2 border-yellow-300 rounded-3xl py-4 px-6 md:px-10 text-center shadow-sm relative max-w-3xl">
            <p class="text-gray-800 font-bold text-lg md:text-xl">
                Perkalian <span class="text-[#d84078] font-extrabold">memudahkan</span> kita menghitung banyak benda
                yang dikelompokkan <span class="text-[#1c64d8] font-extrabold">sama banyak</span>.
            </p>
            <div class="absolute right-0 md:-right-6 -top-8 md:-top-4 text-5xl transform rotate-12">👦🏻</div>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="flex flex-wrap gap-3 justify-between mt-16 px-4">
        <a href="{{ route('tujuan') }}"
           class="bg-white border-2 border-gray-300 hover:bg-gray-100 text-gray-700 font-bold px-6 py-3 rounded-full transition-all shadow-sm">
            ← CP & TP
        </a>
        <a href="{{ route('latihan') }}"
           class="bg-[#1c64d8] text-white font-bold px-8 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-1 border-2 border-blue-600">
            Selanjutnya: Latihan Soal →
        </a>
    </div>

</div>
@endsection
