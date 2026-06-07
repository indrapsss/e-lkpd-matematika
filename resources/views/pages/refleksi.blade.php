@extends('layouts.app')
@section('title', 'Refleksi')

@section('content')
<div x-data="{ mood: '{{ session('refleksi.mood', '') }}' }">

    {{-- Header --}}
    <div class="bg-gradient-to-r from-rose-500 to-orange-500 rounded-3xl p-6 mb-8 text-white shadow-xl">
        <div class="flex items-center gap-4">
            <div class="text-5xl">💭</div>
            <div>
                <h1 class="text-3xl font-fredoka">Refleksi Belajar</h1>
                <p class="text-rose-100 font-semibold">Bagaimana pengalaman belajarmu hari ini?</p>
            </div>
        </div>
    </div>

    @if(session('refleksi'))
    <div class="bg-green-50 border-3 border-green-200 rounded-2xl p-5 mb-6 text-center">
        <p class="text-green-700 font-extrabold text-base">✅ Kamu sudah mengisi refleksi! Lihat di bawah.</p>
    </div>
    @endif

    <form action="{{ route('refleksi.simpan') }}" method="POST">
        @csrf

        {{-- Mood Selector --}}
        <div class="bg-white rounded-2xl border-3 border-orange-200 p-6 mb-6 shadow-md">
            <h2 class="font-fredoka text-orange-700 text-xl mb-2">😊 Bagaimana Perasaanmu?</h2>
            <p class="text-gray-400 font-semibold text-sm mb-4">Klik emoji yang paling mewakili perasaanmu!</p>

            @if($errors->has('mood'))
            <p class="text-red-500 font-bold text-sm mb-3">⚠️ {{ $errors->first('mood') }}</p>
            @endif

            <div class="flex flex-wrap gap-3 justify-center">
                @foreach($emojiMood as $item)
                <label class="cursor-pointer">
                    <input type="radio" name="mood" value="{{ $item['label'] }}"
                           x-model="mood" class="sr-only"
                           {{ session('refleksi.mood') == $item['label'] ? 'checked' : '' }}>
                    <div :class="mood === '{{ $item['label'] }}' ? 'ring-4 ring-orange-400 scale-110 bg-orange-50' : 'hover:scale-105 bg-gray-50'"
                         class="w-20 h-24 rounded-2xl border-3 border-gray-200 flex flex-col items-center justify-center gap-1 transition-all">
                        <span class="text-4xl">{{ $item['emoji'] }}</span>
                        <span class="text-xs font-extrabold text-gray-500">{{ $item['label'] }}</span>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Reflection Questions --}}
        <div class="bg-white rounded-2xl border-3 border-orange-200 p-6 mb-6 shadow-md">
            <h2 class="font-fredoka text-orange-700 text-xl mb-5">📝 Ceritakan Pengalamanmu!</h2>
            <div class="space-y-5">
                @foreach($pertanyaan as $q)
                <div class="bg-orange-50 rounded-xl p-4 border-2 border-orange-100"
                     style="animation: slideUp 0.4s ease-out {{ $loop->index * 0.1 }}s both">
                    <label class="block text-orange-700 font-extrabold text-sm mb-2">
                        {{ $loop->iteration }}. {{ $q['teks'] }}
                    </label>
                    <textarea
                        name="{{ $q['id'] }}"
                        rows="3"
                        placeholder="Tulis jawabanmu di sini..."
                        class="w-full border-3 border-orange-200 rounded-xl p-3 font-semibold text-gray-700
                               text-sm resize-none focus:outline-none focus:border-orange-400
                               focus:ring-4 focus:ring-orange-200 transition-all bg-white"
                    >{{ session('refleksi.' . $q['id']) }}</textarea>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Submit --}}
        <div class="text-center mb-8">
            <button type="submit"
                    class="bg-gradient-to-r from-orange-500 to-amber-400 hover:from-orange-600 hover:to-amber-500
                           text-white font-fredoka text-xl px-10 py-4 rounded-full shadow-xl
                           hover:shadow-2xl transition-all hover:-translate-y-1">
                💾 Simpan Refleksiku!
            </button>
        </div>
    </form>

    {{-- Congrats Section --}}
    <div class="bg-gradient-to-br from-orange-500 via-amber-400 to-yellow-400 rounded-3xl p-8 text-white text-center shadow-2xl relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 text-6xl flex flex-wrap justify-around p-4">
            @foreach(['⭐','🏆','🎉','✨','🌟','🎊','👏','💪'] as $e)
            <span>{{ $e }}</span>
            @endforeach
        </div>
        <div class="relative z-10">
            <div class="text-6xl mb-4">🏆</div>
            <h3 class="font-fredoka text-3xl mb-2">Selamat, {{ session('nama_siswa') }}!</h3>
            <p class="text-orange-100 font-bold text-lg">Kamu telah menyelesaikan E-LKPD ini!</p>
            @if(session('nilai'))
            <div class="bg-white/20 rounded-2xl px-6 py-3 mt-4 inline-block">
                <p class="text-orange-200 text-sm font-bold">Nilai Latihan Soalmu</p>
                <p class="font-fredoka text-4xl">{{ session('nilai') }}/100</p>
            </div>
            @endif
            <p class="mt-4 text-orange-100 font-semibold">
                Terus semangat belajar ya! Kamu luar biasa! 🌟
            </p>
        </div>
    </div>

    {{-- Nav --}}
    <div class="flex flex-wrap gap-3 justify-between mt-6">
        <a href="{{ route('latihan') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-3 rounded-full transition-all">
            ← Latihan Soal
        </a>
        <a href="{{ route('pengembang') }}"
           class="bg-gradient-to-r from-orange-500 to-amber-400 text-white font-bold px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5">
            Identitas Pengembang →
        </a>
    </div>
</div>

<style>
    .border-3 { border-width: 3px; }
    @keyframes slideUp {
        from { opacity:0; transform:translateY(20px); }
        to   { opacity:1; transform:translateY(0); }
    }
</style>
@endsection
