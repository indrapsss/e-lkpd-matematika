@extends('layouts.app')
@section('title', 'Latihan Soal')

@push('styles')
<style>
    .border-3 { border-width: 3px; }
    .border-4 { border-width: 4px; }

    /* Section tabs */
    .tab-btn { transition: all 0.25s; }
    .tab-btn.active {
        background: linear-gradient(135deg, #f97316, #fbbf24);
        color: white;
        box-shadow: 0 4px 0 rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }

    /* Input isian */
    .isian-input {
        width: 65px; text-align: center;
        border: 3px solid #fdba74; border-radius: 12px;
        background: white; font-family: 'Fredoka One', cursive;
        font-size: 1.25rem; padding: 4px;
        transition: all 0.2s; color: #1c1917;
    }
    .isian-input:focus { outline:none; border-color:#f97316; box-shadow:0 0 0 4px rgba(249,115,22,0.25); transform:scale(1.05); }
    .isian-input.correct  { border-color:#22c55e; background:#f0fdf4; color:#166534; }
    .isian-input.incorrect { border-color:#ef4444; background:#fef2f2; color:#991b1b; animation:shake 0.4s ease-in-out; }
    .isian-input.filled   { border-color:#f97316; background:#fff7ed; }

    /* Tabel interaktif */
    .tabel-input {
        border: 2px solid #fdba74; border-radius: 10px;
        padding: 8px; font-family:'Nunito',sans-serif; font-weight:700;
        font-size:0.9rem; text-align:center; width:100%; background:white;
        transition:all 0.2s;
    }
    .tabel-input:focus { outline:none; border-color:#f97316; box-shadow:0 0 0 3px rgba(249,115,22,0.2); }
    .tabel-input.correct   { border-color:#22c55e; background:#f0fdf4; color:#166534; }
    .tabel-input.incorrect { border-color:#ef4444; background:#fef2f2; color:#991b1b; }
    .tabel-input.filled    { border-color:#f97316; background:#fff7ed; }

    /* Drag and Drop */
    .drag-item {
        cursor: grab; user-select:none;
        transition: all 0.2s cubic-bezier(0.175,0.885,0.32,1.275);
    }
    .drag-item:hover { transform:translateY(-4px) rotate(1deg); }
    .drag-item.dragging { opacity:0.4; transform:scale(0.95) rotate(-3deg); cursor:grabbing; }

    .drop-zone {
        border: 3px dashed #fdba74; border-radius:16px;
        min-height:64px; transition:all 0.2s;
        display:flex; align-items:center; justify-content:center;
        background: #fffbf5;
    }
    .drop-zone.drag-over  { border-color:#f97316; background:#fff7ed; transform:scale(1.03); box-shadow:0 0 0 4px rgba(249,115,22,0.2); }
    .drop-zone.matched    { border-style:solid; border-color:#22c55e; background:#f0fdf4; }
    .drop-zone.wrong-ans  { border-style:solid; border-color:#ef4444; background:#fef2f2; animation:shake 0.4s ease-in-out; }

    /* Score display */
    .score-bar-fill { transition: width 1s ease-out; }

    @keyframes shake {
        0%,100%{ transform:translateX(0); }
        20%    { transform:translateX(-8px); }
        40%    { transform:translateX(8px); }
        60%    { transform:translateX(-5px); }
        80%    { transform:translateX(5px); }
    }
    @keyframes popIn {
        from{ transform:scale(0.5); opacity:0; }
        to  { transform:scale(1); opacity:1; }
    }
    @keyframes slideUp {
        from{ transform:translateY(20px); opacity:0; }
        to  { transform:translateY(0); opacity:1; }
    }
    .pop-in { animation: popIn 0.4s cubic-bezier(0.175,0.885,0.32,1.275) both; }
</style>
@endpush

@section('content')
<div x-data="latihanApp()" x-init="init()">

    {{-- Header --}}
    <div class="bg-gradient-to-r from-orange-600 to-red-500 rounded-3xl p-6 mb-6 text-white shadow-xl">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-4">
                <div class="text-5xl">✏️</div>
                <div>
                    <h1 class="text-3xl font-fredoka">Latihan Soal</h1>
                    <p class="text-orange-100 font-semibold">Yuk uji kemampuanmu!</p>
                </div>
            </div>
            {{-- Score Badge --}}
            <div class="bg-white/20 rounded-2xl px-4 py-3 text-center min-w-20">
                <p class="text-orange-200 text-xs font-bold">SKOR</p>
                <p class="text-3xl font-fredoka" x-text="totalSkor + '%'">0%</p>
            </div>
        </div>
        {{-- Progress --}}
        <div class="mt-4">
            <div class="flex justify-between text-xs font-bold text-orange-200 mb-1">
                <span>Progress</span>
                <span x-text="jawabBenar + ' / ' + totalSoal + ' benar'">0 / 0 benar</span>
            </div>
            <div class="bg-white/20 rounded-full h-3 overflow-hidden">
                <div class="bg-yellow-300 h-full rounded-full score-bar-fill"
                     :style="'width:' + totalSkor + '%'"></div>
            </div>
        </div>
    </div>

    {{-- Section Tabs --}}
    <div class="flex gap-2 mb-6 overflow-x-auto pb-1">
        @foreach([
            ['key' => 'isian',   'label' => 'Isian Bergambar', 'icon' => '🎨'],
            ['key' => 'tabel',   'label' => 'Tabel Interaktif', 'icon' => '📊'],
            ['key' => 'dragdrop','label' => 'Geser Cocok (Drag)', 'icon' => '🎮'],
        ] as $tab)
        <button
            @click="activeTab = '{{ $tab['key'] }}'"
            :class="activeTab === '{{ $tab['key'] }}' ? 'active' : 'bg-white border-2 border-orange-200 text-orange-600 hover:bg-orange-50'"
            class="tab-btn font-extrabold text-sm px-5 py-2.5 rounded-full whitespace-nowrap flex items-center gap-2">
            <span>{{ $tab['icon'] }}</span>
            <span>{{ $tab['label'] }}</span>
        </button>
        @endforeach
    </div>

    {{-- ============================================================ --}}
    {{-- SECTION 1: VISUAL FILL IN THE BLANKS (Isian Bergambar)       --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'isian'" x-transition>
        <div class="bg-white rounded-2xl border-3 border-orange-200 shadow-md overflow-hidden">
            <div class="bg-orange-50 border-b-3 border-orange-200 px-6 py-4">
                <h2 class="font-fredoka text-orange-700 text-xl flex items-center gap-2">
                    📝 Bagian 1: Lengkapi Persamaan Berdasarkan Gambar!
                </h2>
                <p class="text-orange-500 font-semibold text-sm mt-1">
                    Hitung jumlah benda di setiap kelompok dan isi kotak penjumlahannya beserta perkaliannya!
                </p>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($soalIsian as $soal)
                    @if($soal['is_contoh'])
                        {{-- Contoh Row (Semangka) --}}
                        <div class="bg-amber-50/50 rounded-2xl p-5 border-2 border-amber-300 shadow-sm relative overflow-hidden flex flex-col justify-between"
                             style="animation: slideUp 0.4s ease-out both">
                            <span class="absolute top-2 right-2 bg-amber-400 text-white font-extrabold px-3 py-1 rounded-full text-[10px] uppercase">Contoh</span>
                            
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <div class="w-8 h-8 bg-amber-500 text-white rounded-full flex items-center justify-center font-fredoka text-base">
                                        {{ $soal['id'] }}
                                    </div>
                                    <h3 class="font-fredoka text-gray-700 text-lg">{{ $soal['nama'] }}</h3>
                                </div>

                                {{-- Visual Emojis --}}
                                <div class="flex flex-wrap justify-center gap-3 mb-5">
                                    @for($k = 0; $k < $soal['kelompok']; $k++)
                                        <div class="bg-white rounded-xl p-3 border-2 border-amber-200 shadow-sm flex items-center justify-center min-w-[70px] min-h-[50px]">
                                            <span class="text-3xl">
                                                @for($j = 0; $j < $soal['isi']; $j++)
                                                    {{ $soal['emoji'] }}
                                                @endfor
                                            </span>
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            {{-- Static Equations --}}
                            <div class="bg-white/80 border-2 border-amber-200 rounded-xl p-4 text-center space-y-2">
                                <div class="font-fredoka text-xl text-gray-700">
                                    2 + 2 + 2 = 6
                                </div>
                                <div class="font-fredoka text-2xl text-orange-600">
                                    3 × 2 = 6
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Interactive Question --}}
                        @php
                            // Strawbery is idx 0 in our isian array
                            $idx = $soal['id'] - 2;
                        @endphp
                        <div class="bg-orange-50/40 rounded-2xl p-5 border-2 border-orange-200 shadow-sm flex flex-col justify-between"
                             x-data="{ q: isian[{{ $idx }}] }"
                             style="animation: slideUp 0.4s ease-out {{ ($idx * 0.1) }}s both">
                            
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <div class="w-8 h-8 bg-orange-500 text-white rounded-full flex items-center justify-center font-fredoka text-base">
                                        {{ $soal['id'] }}
                                    </div>
                                    <h3 class="font-fredoka text-gray-800 text-lg">{{ $soal['nama'] }}</h3>
                                </div>

                                {{-- Visual Emojis --}}
                                <div class="flex flex-wrap justify-center gap-3 mb-5">
                                    @for($k = 0; $k < $soal['kelompok']; $k++)
                                        <div class="bg-white rounded-xl p-3 border-2 border-orange-200 shadow-sm flex items-center justify-center min-w-[70px] min-h-[50px]">
                                            <span class="text-3xl">
                                                @for($j = 0; $j < $soal['isi']; $j++)
                                                    {{ $soal['emoji'] }}
                                                @endfor
                                            </span>
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            <div class="bg-white border-2 border-orange-100 rounded-2xl p-4 space-y-4">
                                {{-- Penjumlahan Inputs --}}
                                <div class="flex flex-wrap items-center gap-1.5 justify-center text-center">
                                    @for($k = 0; $k < $soal['kelompok']; $k++)
                                        <input type="number" 
                                               class="isian-input" 
                                               :class="q.checked ? (parseInt(q.addInputs[{{ $k }}]) === q.isi ? 'correct' : 'incorrect') : (q.addInputs[{{ $k }}] ? 'filled' : '')" 
                                               x-model="q.addInputs[{{ $k }}]"
                                               placeholder="?">
                                        @if($k < $soal['kelompok'] - 1)
                                            <span class="font-fredoka text-orange-500 text-xl">+</span>
                                        @endif
                                    @endfor
                                    <span class="font-fredoka text-gray-500 text-xl">=</span>
                                    <input type="number" 
                                           class="isian-input" 
                                           :class="q.checked ? (parseInt(q.addResult) === q.hasil ? 'correct' : 'incorrect') : (q.addResult ? 'filled' : '')" 
                                           x-model="q.addResult"
                                           placeholder="?">
                                </div>

                                {{-- Perkalian Inputs --}}
                                <div class="flex flex-wrap items-center gap-2 justify-center text-center border-t border-dashed border-orange-200 pt-3">
                                    <input type="number" 
                                           class="isian-input" 
                                           :class="q.checked ? (parseInt(q.mulA) === q.kelompok ? 'correct' : 'incorrect') : (q.mulA ? 'filled' : '')" 
                                           x-model="q.mulA"
                                           placeholder="?">
                                    <span class="font-fredoka text-orange-600 text-2xl">×</span>
                                    <input type="number" 
                                           class="isian-input" 
                                           :class="q.checked ? (parseInt(q.mulB) === q.isi ? 'correct' : 'incorrect') : (q.mulB ? 'filled' : '')" 
                                           x-model="q.mulB"
                                           placeholder="?">
                                    <span class="font-fredoka text-gray-500 text-xl">=</span>
                                    <input type="number" 
                                           class="isian-input font-bold" 
                                           :class="q.checked ? (parseInt(q.mulResult) === q.hasil ? 'correct' : 'incorrect') : (q.mulResult ? 'filled' : '')" 
                                           x-model="q.mulResult"
                                           placeholder="?">
                                </div>
                            </div>

                            {{-- Check Button --}}
                            <div class="text-center mt-4">
                                <button @click="cekIsian(q.id)"
                                        class="bg-orange-500 hover:bg-orange-600 text-white font-extrabold px-6 py-2 rounded-full text-sm transition-all shadow hover:-translate-y-0.5">
                                    Periksa Jawaban ✔️
                                </button>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- SECTION 2: TABEL INTERAKTIF                                  --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'tabel'" x-transition>
        <div class="bg-white rounded-2xl border-3 border-orange-200 shadow-md overflow-hidden">
            <div class="bg-orange-50 border-b-3 border-orange-200 px-6 py-4">
                <h2 class="font-fredoka text-orange-700 text-xl flex items-center gap-2">
                    📊 Bagian 2: Lengkapi Tabel!
                </h2>
                <p class="text-orange-500 font-semibold text-sm mt-1">
                    Isi kolom-kolom kosong dengan memperhatikan visual gambar benda yang disediakan.
                </p>
            </div>
            <div class="p-4 md:p-6 overflow-x-auto">
                <table class="w-full border-collapse min-w-[650px]">
                    <thead>
                        <tr class="bg-gradient-to-r from-orange-500 to-amber-400 text-white">
                            <th class="p-3 rounded-tl-xl font-fredoka text-base text-center w-12">No</th>
                            <th class="p-3 font-fredoka text-base text-center w-[230px]">Benda</th>
                            <th class="p-3 font-fredoka text-base text-center w-[180px]">Banyak benda dalam penjumlahan</th>
                            <th class="p-3 font-fredoka text-base text-center w-[120px]">Notasi perkalian</th>
                            <th class="p-3 rounded-tr-xl font-fredoka text-base text-center w-[160px]">Kalimat matematika</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($soalTabel as $row)
                            @if($row['is_contoh'])
                                {{-- Row Contoh (Row 1) --}}
                                <tr class="bg-amber-50/80 border-b-2 border-orange-100 font-bold text-gray-700 text-sm">
                                    <td class="p-3 text-center font-fredoka text-orange-500 text-lg">1</td>
                                    <td class="p-3 text-center">
                                        <div class="flex justify-center gap-1.5">
                                            @for($k = 0; $k < 3; $k++)
                                                <div class="bg-white border border-orange-200 px-2 py-1 rounded-md shadow-sm">⭐⭐⭐</div>
                                            @endfor
                                        </div>
                                    </td>
                                    <td class="p-3 text-center">3 + 3 + 3</td>
                                    <td class="p-3 text-center">3 x 3</td>
                                    <td class="p-3 text-center">3 x 3 = 9</td>
                                </tr>
                            @else
                                {{-- Row Interaktif --}}
                                @php
                                    $idx = $row['id'] - 2;
                                @endphp
                                <tr class="border-b-2 border-orange-100 hover:bg-orange-50/40 transition-colors"
                                    x-data="{ r: tabel[{{ $idx }}] }">
                                    <td class="p-3 text-center font-fredoka text-orange-500 text-lg">{{ $row['id'] }}</td>
                                    
                                    {{-- Visual Benda --}}
                                    <td class="p-3 text-center">
                                        <div class="flex flex-wrap justify-center gap-1.5 max-w-[220px] mx-auto">
                                            @for($k = 0; $k < $row['banyak_benda']; $k++)
                                                <div class="bg-white border-2 border-orange-100 px-2 py-1 rounded-md shadow-sm flex items-center justify-center shrink-0">
                                                    @php
                                                        preg_match('/^\d+\s*x\s*(\d+)$/', $row['notasi'], $matches);
                                                        $itemsPerGroup = isset($matches[1]) ? (int)$matches[1] : 1;
                                                    @endphp
                                                    @for($j = 0; $j < $itemsPerGroup; $j++)
                                                        <span class="text-base leading-none">{{ $row['emoji'] }}</span>
                                                    @endfor
                                                </div>
                                            @endfor
                                        </div>
                                    </td>

                                    {{-- Penjumlahan --}}
                                    <td class="p-3 text-center">
                                        <input type="text"
                                            class="tabel-input" 
                                            :class="tabelChecked ? (r.inputBanyak.toLowerCase().replace(/\s/g, '') === r.penjumlahan.toLowerCase().replace(/\s/g, '') ? 'correct' : 'incorrect') : (r.inputBanyak ? 'filled' : '')"
                                            x-model="r.inputBanyak"
                                            placeholder="contoh: 4 + 4">
                                    </td>

                                    {{-- Notasi --}}
                                    <td class="p-3 text-center">
                                        <input type="text"
                                            class="tabel-input" 
                                            :class="tabelChecked ? (r.inputNotasi.toLowerCase().replace(/\s/g, '').replace('×', 'x') === r.notasi.toLowerCase().replace(/\s/g, '') ? 'correct' : 'incorrect') : (r.inputNotasi ? 'filled' : '')"
                                            x-model="r.inputNotasi"
                                            placeholder="contoh: 2 x 4">
                                    </td>

                                    {{-- Kalimat --}}
                                    <td class="p-3 text-center">
                                        <input type="text"
                                            class="tabel-input" 
                                            :class="tabelChecked ? (r.inputKalimat.toLowerCase().replace(/\s/g, '').replace('×', 'x') === r.kalimat.toLowerCase().replace(/\s/g, '') ? 'correct' : 'incorrect') : (r.inputKalimat ? 'filled' : '')"
                                            x-model="r.inputKalimat"
                                            placeholder="contoh: 2 x 4 = 8">
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-5 bg-orange-50 rounded-2xl p-5 text-center border-2 border-orange-100">
                    <button @click="cekTabelSemua()"
                            class="bg-orange-500 hover:bg-orange-600 text-white font-extrabold px-8 py-3.5 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5">
                        🔍 Periksa Semua Jawaban Tabel
                    </button>
                    <p class="text-orange-600 font-fredoka text-lg mt-3" x-show="tabelFeedback !== ''" x-text="tabelFeedback"></p>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- SECTION 3: DRAG AND DROP (Cocok-Cocokan)                      --}}
    {{-- ============================================================ --}}
    <div x-show="activeTab === 'dragdrop'" x-transition>
        <div class="bg-white rounded-2xl border-3 border-orange-200 shadow-md overflow-hidden">
            <div class="bg-orange-50 border-b-3 border-orange-200 px-6 py-4">
                <h2 class="font-fredoka text-orange-700 text-xl flex items-center gap-2">
                    🎮 Bagian 3: Geser dan Pasangkan!
                </h2>
                <p class="text-orange-500 font-semibold text-sm mt-1">
                    Pasangkan Gambar dengan Kalimat Matematika yang tepat!
                </p>
            </div>
            <div class="p-6 bg-[#fffdfa]">
                
                {{-- Panduan / Instruksi --}}
                <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-4 mb-8 flex gap-3 max-w-2xl mx-auto shadow-sm">
                    <span class="text-2xl">💡</span>
                    <p class="text-blue-800 font-semibold text-sm leading-relaxed">
                        <strong>Cara Menjawab:</strong><br>
                        • <strong>Pakai Komputer:</strong> Klik dan seret (drag) kartu kalimat matematika di bagian bawah, lalu jatuhkan (drop) di kotak kosong di bawah gambarnya.<br>
                        • <strong>Pakai HP/Tablet:</strong> Klik kartu jawabannya terlebih dahulu (akan muncul garis merah), lalu klik kotak kosong di bawah gambar tujuannya!
                    </p>
                </div>

                {{-- Visual Grid - Sesuai Gambar ke-3 --}}
                <div class="space-y-8 max-w-3xl mx-auto">
                    
                    {{-- Row Atas: Pineapple (Nanas) & Pear (Pir) --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        {{-- Nanas (dd1) --}}
                        <div class="bg-white rounded-2xl border-3 border-orange-200 p-6 shadow-sm flex flex-col justify-between items-center text-center">
                            <div>
                                <span class="inline-block bg-orange-100 text-orange-800 font-extrabold px-3 py-1 rounded-full text-xs mb-4">SOAL A</span>
                                <div class="grid grid-cols-2 gap-2 mb-6">
                                    @for($k = 0; $k < 4; $k++)
                                        <div class="bg-orange-50/50 border-2 border-orange-100 rounded-xl p-3 flex items-center justify-center min-w-[75px]">
                                            <span class="text-3xl">🍍🍍</span>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                            
                            {{-- Drop Zone --}}
                            <div class="w-full max-w-[200px]">
                                <div class="drop-zone p-2 text-center transition-all"
                                     :class="getAnswerForZone('dd1') ? 'matched border-solid' : 'border-dashed'"
                                     @dragover.prevent
                                     @drop="dropAnswer($event, 'dd1')">
                                    <template x-if="getAnswerForZone('dd1')">
                                        <div class="bg-gradient-to-r from-orange-500 to-amber-500 text-white font-fredoka px-4 py-3 rounded-xl shadow cursor-pointer relative group"
                                             @click="removeAnswer('dd1')">
                                            <span x-text="getAnswerForZone('dd1')" class="text-lg"></span>
                                            <div class="text-[10px] text-orange-200 mt-1 font-sans">(Klik untuk hapus)</div>
                                        </div>
                                    </template>
                                    <template x-if="!getAnswerForZone('dd1')">
                                        <div class="text-orange-300 font-bold text-sm py-4 border-2 border-dashed border-orange-200 rounded-xl hover:bg-orange-50/50 cursor-pointer"
                                             @click="selectedAnswer && assignAnswer('dd1', selectedAnswer)">
                                             Taruh di sini 🖐️
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Pir (dd2) --}}
                        <div class="bg-white rounded-2xl border-3 border-orange-200 p-6 shadow-sm flex flex-col justify-between items-center text-center">
                            <div>
                                <span class="inline-block bg-orange-100 text-orange-800 font-extrabold px-3 py-1 rounded-full text-xs mb-4">SOAL B</span>
                                <div class="grid grid-cols-3 gap-2 mb-6">
                                    @for($k = 0; $k < 3; $k++)
                                        <div class="bg-orange-50/50 border-2 border-orange-100 rounded-xl p-3 flex items-center justify-center min-w-[65px]">
                                            <span class="text-3xl">🍐🍐🍐</span>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                            
                            {{-- Drop Zone --}}
                            <div class="w-full max-w-[200px]">
                                <div class="drop-zone p-2 text-center transition-all"
                                     :class="getAnswerForZone('dd2') ? 'matched border-solid' : 'border-dashed'"
                                     @dragover.prevent
                                     @drop="dropAnswer($event, 'dd2')">
                                    <template x-if="getAnswerForZone('dd2')">
                                        <div class="bg-gradient-to-r from-orange-500 to-amber-500 text-white font-fredoka px-4 py-3 rounded-xl shadow cursor-pointer relative group"
                                             @click="removeAnswer('dd2')">
                                            <span x-text="getAnswerForZone('dd2')" class="text-lg"></span>
                                            <div class="text-[10px] text-orange-200 mt-1 font-sans">(Klik untuk hapus)</div>
                                        </div>
                                    </template>
                                    <template x-if="!getAnswerForZone('dd2')">
                                        <div class="text-orange-300 font-bold text-sm py-4 border-2 border-dashed border-orange-200 rounded-xl hover:bg-orange-50/50 cursor-pointer"
                                             @click="selectedAnswer && assignAnswer('dd2', selectedAnswer)">
                                             Taruh di sini 🖐️
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Row Tengah / Bawah: Apple (Apel Merah) --}}
                    <div class="max-w-md mx-auto">
                        <div class="bg-white rounded-2xl border-3 border-orange-200 p-6 shadow-sm flex flex-col justify-between items-center text-center w-full">
                            <div>
                                <span class="inline-block bg-orange-100 text-orange-800 font-extrabold px-3 py-1 rounded-full text-xs mb-4">SOAL C</span>
                                <div class="flex gap-3 mb-6 justify-center">
                                    @for($k = 0; $k < 2; $k++)
                                        <div class="bg-orange-50/50 border-2 border-orange-100 rounded-xl p-3 flex items-center justify-center min-w-[90px]">
                                            <span class="text-3xl">🍎🍎🍎</span>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                            
                            {{-- Drop Zone --}}
                            <div class="w-full max-w-[200px]">
                                <div class="drop-zone p-2 text-center transition-all"
                                     :class="getAnswerForZone('dd3') ? 'matched border-solid' : 'border-dashed'"
                                     @dragover.prevent
                                     @drop="dropAnswer($event, 'dd3')">
                                    <template x-if="getAnswerForZone('dd3')">
                                        <div class="bg-gradient-to-r from-orange-500 to-amber-500 text-white font-fredoka px-4 py-3 rounded-xl shadow cursor-pointer relative group"
                                             @click="removeAnswer('dd3')">
                                            <span x-text="getAnswerForZone('dd3')" class="text-lg"></span>
                                            <div class="text-[10px] text-orange-200 mt-1 font-sans">(Klik untuk hapus)</div>
                                        </div>
                                    </template>
                                    <template x-if="!getAnswerForZone('dd3')">
                                        <div class="text-orange-300 font-bold text-sm py-4 border-2 border-dashed border-orange-200 rounded-xl hover:bg-orange-50/50 cursor-pointer"
                                             @click="selectedAnswer && assignAnswer('dd3', selectedAnswer)">
                                             Taruh di sini 🖐️
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Garis Pemisah (seperti di gambar ke-3) --}}
                    <div class="relative py-4">
                        <div class="absolute inset-0 flex items-center" aria-hidden="true">
                            <div class="w-full border-t-4 border-[#333]"></div>
                        </div>
                        <div class="relative flex justify-center text-sm font-bold text-gray-500">
                            <span class="bg-[#fffdfa] px-3 uppercase tracking-widest text-[#333]">Jawaban Tersedia</span>
                        </div>
                    </div>

                    {{-- Pool Jawaban --}}
                    <div class="bg-white border-3 border-orange-100 rounded-3xl p-6 shadow-inner text-center">
                        <div class="flex flex-wrap justify-center gap-4">
                            <template x-for="ans in getAvailableAnswers()">
                                <button
                                    draggable="true"
                                    @dragstart="dragStart($event, ans)"
                                    @click="selectedAnswer = (selectedAnswer === ans ? '' : ans)"
                                    :class="selectedAnswer === ans ? 'ring-4 ring-pink-500 scale-105 bg-pink-100 text-pink-700 border-pink-400' : 'bg-white border-orange-300 text-gray-800 hover:scale-105 hover:border-orange-500 shadow-md'"
                                    class="font-fredoka text-xl rounded-2xl px-8 py-3.5 border-4 select-none cursor-grab active:cursor-grabbing transition-all flex items-center gap-2"
                                >
                                    <span x-text="ans"></span>
                                </button>
                            </template>
                        </div>
                        <p class="text-xs text-gray-400 mt-4" x-show="getAvailableAnswers().length > 0">
                            *Drag pilihan di atas, atau klik salah satu lalu klik "Taruh di sini".
                        </p>
                        <p class="text-green-600 font-extrabold text-sm mt-3" x-show="getAvailableAnswers().length === 0">
                            🎉 Keren! Semua jawaban sudah diletakkan!
                        </p>
                    </div>

                    {{-- DD Result & Submit --}}
                    <div class="text-center mt-6 flex justify-center gap-3">
                        <button @click="cekDragDrop()"
                                class="bg-orange-500 hover:bg-orange-600 text-white font-extrabold px-8 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5">
                            ✅ Cek Hasil
                        </button>
                        <button @click="resetDragDrop()"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-extrabold px-6 py-3 rounded-full transition-all hover:-translate-y-0.5">
                            🔄 Ulangi
                        </button>
                    </div>
                    <p class="text-orange-600 font-fredoka text-xl text-center mt-4" x-show="ddFeedback !== ''" x-text="ddFeedback"></p>

                </div>
            </div>
        </div>
    </div>

    {{-- Final Submit --}}
    <div class="mt-8 bg-gradient-to-r from-orange-500 to-amber-400 rounded-3xl p-6 text-white text-center shadow-xl">
        <div class="text-4xl mb-3">🏆</div>
        <h3 class="font-fredoka text-2xl mb-2">Selesai Semua Bagian?</h3>
        <p class="text-orange-100 font-semibold mb-4">Lihat nilai akhirmu dan lanjut ke Refleksi!</p>
        <div class="flex flex-wrap gap-3 justify-center">
            <div class="bg-white/20 rounded-2xl px-6 py-3">
                <p class="text-orange-200 text-xs font-bold">SKOR KAMU</p>
                <p class="font-fredoka text-3xl" x-text="totalSkor + '%'">0%</p>
            </div>
            <a href="{{ route('refleksi') }}"
               class="flex items-center gap-2 bg-white text-orange-600 font-extrabold px-6 py-3 rounded-2xl
                      shadow-md hover:shadow-xl transition-all hover:-translate-y-1">
                Lanjut ke Refleksi 💭
            </a>
        </div>
    </div>

    {{-- Nav --}}
    <div class="flex flex-wrap gap-3 justify-between mt-6">
        <a href="{{ route('materi') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-3 rounded-full transition-all">
            ← Materi
        </a>
        <a href="{{ route('refleksi') }}"
           class="bg-gradient-to-r from-orange-500 to-amber-400 text-white font-bold px-6 py-3 rounded-full shadow-md hover:shadow-lg transition-all hover:-translate-y-0.5">
            Refleksi →
        </a>
    </div>

</div>{{-- end x-data --}}
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
function latihanApp() {
    return {
        activeTab: 'isian',
        
        playSound(type) {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                
                if (type === 'correct') {
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(523.25, ctx.currentTime);
                    osc.frequency.setValueAtTime(659.25, ctx.currentTime + 0.1);
                    gain.gain.setValueAtTime(0.1, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.00001, ctx.currentTime + 0.5);
                    osc.start(); osc.stop(ctx.currentTime + 0.5);
                } else if (type === 'wrong') {
                    osc.type = 'sawtooth';
                    osc.frequency.setValueAtTime(150, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(50, ctx.currentTime + 0.3);
                    gain.gain.setValueAtTime(0.1, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.00001, ctx.currentTime + 0.3);
                    osc.start(); osc.stop(ctx.currentTime + 0.3);
                } else if (type === 'drop') {
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(300, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(150, ctx.currentTime + 0.1);
                    gain.gain.setValueAtTime(0.1, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.00001, ctx.currentTime + 0.1);
                    osc.start(); osc.stop(ctx.currentTime + 0.1);
                }
            } catch (e) { console.log('Audio error', e); }
        },
        
        // Section 1: Isian (Visual Isian)
        isian: [
            { id: 2, kelompok: 2, isi: 3, hasil: 6, addInputs: ['', ''], addResult: '', mulA: '', mulB: '', mulResult: '', checked: false, correct: false },
            { id: 3, kelompok: 5, isi: 4, hasil: 20, addInputs: ['', '', '', '', ''], addResult: '', mulA: '', mulB: '', mulResult: '', checked: false, correct: false },
            { id: 4, kelompok: 4, isi: 1, hasil: 4, addInputs: ['', '', '', ''], addResult: '', mulA: '', mulB: '', mulResult: '', checked: false, correct: false },
            { id: 5, kelompok: 3, isi: 6, hasil: 18, addInputs: ['', '', ''], addResult: '', mulA: '', mulB: '', mulResult: '', checked: false, correct: false },
            { id: 6, kelompok: 2, isi: 2, hasil: 4, addInputs: ['', ''], addResult: '', mulA: '', mulB: '', mulResult: '', checked: false, correct: false },
        ],

        // Section 2: Tabel Interaktif
        tabel: [
            { id: 2, penjumlahan: '4+4', notasi: '2x4', kalimat: '2x4=8', banyak: 2, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
            { id: 3, penjumlahan: '1+1+1+1', notasi: '4x1', kalimat: '4x1=4', banyak: 4, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
            { id: 4, penjumlahan: '6+6+6', notasi: '3x6', kalimat: '3x6=18', banyak: 3, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
            { id: 5, penjumlahan: '2+2+2+2', notasi: '4x2', kalimat: '4x2=8', banyak: 4, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
            { id: 6, penjumlahan: '6+6', notasi: '2x6', kalimat: '2x6=12', banyak: 2, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
            { id: 7, penjumlahan: '2+2+2+2+2', notasi: '5x2', kalimat: '5x2=10', banyak: 5, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
            { id: 8, penjumlahan: '1+1', notasi: '2x1', kalimat: '2x1=2', banyak: 2, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
            { id: 9, penjumlahan: '8+8+8', notasi: '3x8', kalimat: '3x8=24', banyak: 3, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
            { id: 10, penjumlahan: '3+3+3+3', notasi: '4x3', kalimat: '4x3=12', banyak: 4, inputBanyak: '', inputNotasi: '', inputKalimat: '', statusBanyak: '', statusNotasi: '', statusKalimat: '' },
        ],

        // Section 3: Drag & Drop
        dragdrop: [
            { id: 'dd1', correct: '4 x 2', value: '' },
            { id: 'dd2', correct: '3 x 3', value: '' },
            { id: 'dd3', correct: '2 x 3', value: '' },
        ],

        selectedAnswer: '', // Click-to-assign support for mobile
        totalSoal: 35, // 5 (Isian) + 27 (Tabel 9 * 3) + 3 (DragDrop)
        jawabBenar: 0,
        totalSkor: 0,
        tabelChecked: false,
        tabelFeedback: '',
        ddFeedback: '',

        init() {
            this.hitungSkor();
        },

        // Isian check
        cekIsian(id) {
            const q = this.isian.find(item => item.id === id);
            if (!q) return;

            // addition check
            let addCorrect = true;
            q.addInputs.forEach(val => {
                if (parseInt(val) !== q.isi) addCorrect = false;
            });
            if (parseInt(q.addResult) !== q.hasil) addCorrect = false;

            // multiplication check
            const mulACorrect = parseInt(q.mulA) === q.kelompok;
            const mulBCorrect = parseInt(q.mulB) === q.isi;
            const mulResCorrect = parseInt(q.mulResult) === q.hasil;

            q.correct = addCorrect && mulACorrect && mulBCorrect && mulResCorrect;
            q.checked = true;

            if (q.correct) {
                this.playSound('correct');
                confetti({ particleCount: 50, spread: 60, origin: { y: 0.6 } });
            } else {
                this.playSound('wrong');
            }

            this.hitungSkor();
        },

        // Table check
        cekTabelSemua() {
            this.tabelChecked = true;
            this.hitungSkor();
            
            let correctCols = 0;
            const totalCols = this.tabel.length * 3;
            
            this.tabel.forEach(r => {
                if (r.inputBanyak.toLowerCase().replace(/\s/g, '') === r.penjumlahan.toLowerCase().replace(/\s/g, '')) correctCols++;
                
                const cleanNotasi = r.inputNotasi.toLowerCase().replace(/\s/g, '').replace('×', 'x');
                const targetNotasi = r.notasi.toLowerCase().replace(/\s/g, '');
                if (cleanNotasi === targetNotasi) correctCols++;
                
                const cleanKalimat = r.inputKalimat.toLowerCase().replace(/\s/g, '').replace('×', 'x');
                const targetKalimat = r.kalimat.toLowerCase().replace(/\s/g, '');
                if (cleanKalimat === targetKalimat) correctCols++;
            });

            if (correctCols === totalCols) {
                this.playSound('correct');
                confetti({ particleCount: 150, spread: 90, origin: { y: 0.5 } });
                this.tabelFeedback = `🎉 Sempurna! Semua ${totalCols} kolom terisi dengan benar!`;
            } else {
                this.playSound('wrong');
                this.tabelFeedback = `✅ ${correctCols} dari ${totalCols} kolom benar. Coba periksa kolom berwarna merah!`;
            }
        },

        // Drag and drop handlers
        dragStart(e, answer) {
            e.dataTransfer.setData('text/plain', answer);
        },
        dropAnswer(e, zoneId) {
            const answer = e.dataTransfer.getData('text/plain');
            this.assignAnswer(zoneId, answer);
        },
        assignAnswer(zoneId, answer) {
            const zone = this.dragdrop.find(z => z.id === zoneId);
            if (!zone) return;
            
            // Set value
            zone.value = answer;
            this.selectedAnswer = '';
            this.playSound('drop');
            this.hitungSkor();
        },
        removeAnswer(zoneId) {
            const zone = this.dragdrop.find(z => z.id === zoneId);
            if (zone) {
                zone.value = '';
                this.hitungSkor();
            }
        },
        getAnswerForZone(zoneId) {
            const zone = this.dragdrop.find(z => z.id === zoneId);
            return zone ? zone.value : '';
        },
        getAvailableAnswers() {
            const allAnswers = ['2 x 3', '4 x 2', '3 x 3'];
            const usedAnswers = this.dragdrop.map(z => z.value).filter(Boolean);
            return allAnswers.filter(ans => !usedAnswers.includes(ans));
        },
        cekDragDrop() {
            let correct = 0;
            this.dragdrop.forEach(z => {
                if (z.value === z.correct) correct++;
            });
            
            if (correct === this.dragdrop.length) {
                this.playSound('correct');
                confetti({ particleCount: 150, spread: 100, origin: { y: 0.5 } });
                this.ddFeedback = '🏆 Sempurna! Semua pasangan gambar benar!';
            } else {
                this.playSound('wrong');
                this.ddFeedback = `👍 Bagus! ${correct} dari ${this.dragdrop.length} benar. Periksa lagi ya!`;
            }
        },
        resetDragDrop() {
            this.dragdrop.forEach(z => z.value = '');
            this.ddFeedback = '';
            this.hitungSkor();
        },

        // Global Score & server sync
        hitungSkor() {
            let benarCount = 0;

            // 1. Isian
            this.isian.forEach(q => {
                if (q.checked) {
                    let allCorrect = true;
                    q.addInputs.forEach(val => {
                        if (parseInt(val) !== q.isi) allCorrect = false;
                    });
                    if (parseInt(q.addResult) !== q.hasil) allCorrect = false;
                    if (parseInt(q.mulA) !== q.kelompok) allCorrect = false;
                    if (parseInt(q.mulB) !== q.isi) allCorrect = false;
                    if (parseInt(q.mulResult) !== q.hasil) allCorrect = false;
                    
                    if (allCorrect) benarCount++;
                }
            });

            // 2. Tabel
            if (this.tabelChecked) {
                this.tabel.forEach(r => {
                    if (r.inputBanyak.toLowerCase().replace(/\s/g, '') === r.penjumlahan.toLowerCase().replace(/\s/g, '')) benarCount++;
                    
                    const cleanNotasi = r.inputNotasi.toLowerCase().replace(/\s/g, '').replace('×', 'x');
                    const targetNotasi = r.notasi.toLowerCase().replace(/\s/g, '');
                    if (cleanNotasi === targetNotasi) benarCount++;
                    
                    const cleanKalimat = r.inputKalimat.toLowerCase().replace(/\s/g, '').replace('×', 'x');
                    const targetKalimat = r.kalimat.toLowerCase().replace(/\s/g, '');
                    if (cleanKalimat === targetKalimat) benarCount++;
                });
            }

            // 3. Drag Drop
            this.dragdrop.forEach(z => {
                if (z.value === z.correct) benarCount++;
            });

            this.jawabBenar = benarCount;
            this.totalSkor = Math.round((benarCount / this.totalSoal) * 100);

            this.syncScoreToServer();
        },

        syncScoreToServer() {
            fetch("{{ route('latihan.nilai') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ nilai: this.totalSkor })
            });
        }
    }
}
</script>
@endpush
