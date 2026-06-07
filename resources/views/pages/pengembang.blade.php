@extends('layouts.app')
@section('title', 'Identitas Pengembang')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800;900&display=swap');

    body {
        font-family: 'Nunito', sans-serif;
        background-color: #fdf2f8;
        background-image: radial-gradient(#fbcfe8 2px, transparent 2px);
        background-size: 30px 30px;
    }
    
    .font-fredoka { font-family: 'Fredoka One', cursive; }
    
    .bento-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 4px solid #fbcfe8;
        box-shadow: 0 10px 25px -5px rgba(251, 207, 232, 0.5), 0 8px 10px -6px rgba(251, 207, 232, 0.5);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .bento-card:hover {
        transform: translateY(-5px) scale(1.02);
        border-color: #f472b6;
        box-shadow: 0 20px 25px -5px rgba(244, 114, 182, 0.4), 0 10px 10px -5px rgba(244, 114, 182, 0.2);
    }

    .name-badge {
        background: linear-gradient(135deg, #fff5f5 0%, #fff0f6 100%);
        border: 2px solid #fecdd3;
        transition: all 0.2s ease;
    }
    
    .name-badge:hover {
        background: linear-gradient(135deg, #ffe4e6 0%, #fbcfe8 100%);
        border-color: #f472b6;
        transform: scale(1.03);
    }

    .info-row {
        border-bottom: 2px dashed #fce7f3;
        transition: all 0.2s ease;
    }
    
    .info-row:last-child { border-bottom: none; }
    .info-row:hover { background-color: #fff1f2; padding-left: 0.5rem; border-radius: 0.5rem; }

    .floating { animation: floating 3s ease-in-out infinite; }
    @keyframes floating {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
</style>
@endpush

@section('content')
<div class="relative w-full max-w-4xl mx-auto py-8 px-4 sm:px-6">

    {{-- Decorative Background Elements --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-[-1]">
        <div class="absolute top-10 left-10 text-6xl floating" style="animation-delay: 0s; opacity: 0.2;">✨</div>
        <div class="absolute top-1/4 right-10 text-6xl floating" style="animation-delay: 1s; opacity: 0.2;">📚</div>
        <div class="absolute bottom-20 left-1/4 text-6xl floating" style="animation-delay: 2s; opacity: 0.2;">🎓</div>
        <div class="absolute bottom-1/3 right-1/4 text-6xl floating" style="animation-delay: 0.5s; opacity: 0.2;">🌟</div>
    </div>

    {{-- Title Header --}}
    <div class="text-center mb-12">
        <div class="inline-block relative">
            <h1 class="font-fredoka text-4xl md:text-5xl lg:text-6xl text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-rose-500 to-orange-500 drop-shadow-sm mb-2 z-10 relative">
                Tim Pengembang
            </h1>
            <div class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 w-3/4 h-3 bg-pink-300 rounded-full opacity-50 blur-sm"></div>
        </div>
        <p class="text-rose-400 font-extrabold tracking-widest uppercase mt-4 text-sm bg-white/60 inline-block px-4 py-1 rounded-full border border-rose-200">
            E-LKPD Matematika SD
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- Left Column: Names --}}
        <div class="lg:col-span-7">
            <div class="bento-card rounded-[2rem] p-6 sm:p-8 h-full relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-pink-100 rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-blob"></div>
                <div class="absolute top-0 left-0 w-32 h-32 bg-orange-100 rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-blob animation-delay-2000"></div>
                
                <div class="flex items-center gap-3 mb-8 relative z-10">
                    <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-rose-500 rounded-2xl flex items-center justify-center text-2xl shadow-lg transform rotate-3">
                        👩‍🏫
                    </div>
                    <h2 class="font-fredoka text-2xl text-gray-800">Anggota Tim</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 relative z-10">
                    @foreach($pengembang['anggota'] as $index => $anggota)
                        @php
                            // Pisahkan nama dan NIM
                            preg_match('/^(.*?)\s*\((.*?)\)$/', $anggota, $matches);
                            $namaLengkap = $matches[1] ?? $anggota;
                            $nim = $matches[2] ?? '';
                            
                            // Gunakan emoji berbeda untuk Laki-laki (Gregorius) dan Perempuan
                            $emoji = str_contains(strtolower($namaLengkap), 'gregorius') ? '👨‍🎓' : '👩‍🎓';
                        @endphp
                        
                        <div class="name-badge rounded-2xl p-4 flex items-center gap-4 cursor-default">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-2xl shadow-sm border border-rose-100 shrink-0">
                                {{ $emoji }}
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-sm leading-tight mb-1">{{ $namaLengkap }}</h3>
                                @if($nim)
                                    <span class="inline-block bg-rose-100 text-rose-600 text-xs font-extrabold px-2 py-0.5 rounded-full">
                                        NIM: {{ $nim }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Column: Information --}}
        <div class="lg:col-span-5">
            <div class="bento-card rounded-[2rem] p-6 sm:p-8 h-full bg-gradient-to-b from-white/90 to-rose-50/90 relative overflow-hidden">
                
                <div class="flex items-center gap-3 mb-6 relative z-10">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-400 to-amber-500 rounded-2xl flex items-center justify-center text-2xl shadow-lg transform -rotate-3">
                        🏫
                    </div>
                    <h2 class="font-fredoka text-2xl text-gray-800">Informasi</h2>
                </div>

                <div class="space-y-4 relative z-10">
                    @php
                        $icons = [
                            'Program Studi' => '🎓',
                            'Fakultas' => '🏛️',
                            'Universitas' => '🎓',
                            'Mata Pelajaran' => '🧮',
                            'Materi' => '✖️',
                            'Sasaran' => '👦',
                            'Tahun' => '📅'
                        ];
                    @endphp

                    @foreach($pengembang['info'] as $key => $value)
                        <div class="info-row py-3 flex gap-4 items-start">
                            <div class="w-10 h-10 bg-white rounded-xl shadow-sm border border-orange-100 flex items-center justify-center text-lg shrink-0 mt-0.5">
                                {{ $icons[$key] ?? '📌' }}
                            </div>
                            <div>
                                <p class="text-orange-500 text-xs font-extrabold uppercase tracking-wider mb-0.5">{{ $key }}</p>
                                <p class="text-gray-700 font-bold text-sm leading-snug">{{ $value }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
    </div>

    {{-- Back Button --}}
    <div class="text-center mt-12 mb-8">
        <a href="{{ route('menu') }}" class="group inline-flex items-center gap-3 bg-gradient-to-r from-pink-500 to-rose-500 text-white font-fredoka text-xl px-10 py-5 rounded-full shadow-[0_8px_0_0_#be185d] hover:shadow-[0_4px_0_0_#be185d] hover:translate-y-1 transition-all">
            <span class="text-2xl group-hover:-translate-x-1 transition-transform">🏠</span> 
            Kembali ke Menu
        </a>
    </div>

</div>
@endsection
