@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --podo-color: #FFB7B2; /* Rose Pastel */
        --kodo-color: #FFDAC1; /* Peach Pastel */
        --bebas-color: #B2E2F2; /* Sky Blue Pastel */
        --drill-color: #C1E1C1; /* Mint Pastel */
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-dark);
    }

    /* Welcome Card */
    .welcome-section {
        background: linear-gradient(135deg, #A7C7E7 0%, #E0BBE4 100%);
        border-radius: 30px;
        color: white;
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: 0 15px 30px rgba(167, 199, 231, 0.3);
        position: relative;
        overflow: hidden;
    }

    .welcome-section::after {
        content: "✨";
        position: absolute;
        right: 30px;
        top: 20px;
        font-size: 3rem;
        opacity: 0.3;
    }

    /* Progress Bar */
    .progress-custom {
        height: 14px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 20px;
        overflow: hidden;
        margin-top: 10px;
    }
    .progress-inner {
        background: white;
        height: 100%;
        border-radius: 20px;
        width: var(--pg-width, 0%);
        transition: width 1.5s ease-in-out;
    }

    /* Method Cards */
    .method-card {
        border: none;
        border-radius: 25px;
        background: white;
        transition: all 0.3s ease;
        border-bottom: 6px solid transparent;
    }

    .method-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.05);
    }

    .icon-box {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 20px;
    }

    .method-title {
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .method-explanation {
        font-size: 0.85rem;
        color: #7D7D7D;
        line-height: 1.6;
        margin-bottom: 20px;
        min-height: 80px;
    }

    .btn-action {
        border-radius: 12px;
        font-weight: 700;
        padding: 12px;
        border: none;
        color: white !important;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }
</style>

<div class="container py-4">
    
    {{-- Atas: Sapaan & Progress --}}
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-7 text-center text-md-start">
                <h2 class="fw-bold mb-2">Halo, {{ auth()->user()->name }}! 👋</h2>
                <p id="quote-box" class="lead mb-0 opacity-90" style="font-size: 1.1rem; font-style: italic;">
                    "Memulai adalah bagian tersulit, tapi kamu sudah melakukannya!"
                </p>
            </div>
            <div class="col-md-5 mt-4 mt-md-0">
                <div class="bg-white bg-opacity-10 p-3 rounded-4 border border-white border-opacity-25">
                    <div class="d-flex justify-content-between mb-1 small fw-bold">
                        <span>Progres Belajar</span>
                        <span>{{ (int)$progressWidth }}%</span>
                    </div>
                    <div class="progress-custom">
                        <div class="progress-inner" style="--pg-width: {{ (int)$progressWidth }}%;"></div>
                    </div>
                    <div class="text-center mt-2">
                        <small class="opacity-75">Target: {{ (int)$target }} Menit Hari Ini</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h4 class="fw-bold mb-4 text-center text-md-start">🌈 Pilih Mode Belajarmu</h4>

    <div class="row g-4 mb-5">
        {{-- POMODORO --}}
        <div class="col-md-4">
            <div class="card h-100 method-card p-4 shadow-sm" style="border-color: var(--podo-color);">
                <div class="icon-box" style="background: #FFF0F0; color: #FF8585;">⏱️</div>
                <h5 class="method-title">Metode Pomodoro</h5>
                <p class="method-explanation">
                    <strong>Fokus Kilat:</strong> 25 menit belajar intensif tanpa gangguan, lalu 5 menit istirahat. Teknik ini sangat ampuh untuk menyelesaikan tugas berat tanpa merasa bosan.
                </p>
                <a href="{{ route('belajar.pomodoro') }}" class="btn btn-action w-100 shadow-sm" style="background: var(--podo-color);">
                    Mulai Pomodoro
                </a>
            </div>
        </div>

        {{-- KODOMORO --}}
        <div class="col-md-4">
            <div class="card h-100 method-card p-4 shadow-sm" style="border-color: var(--kodo-color);">
                <div class="icon-box" style="background: #FFF5EE; color: #F4A460;">🔥</div>
                <h5 class="method-title">Metode Kodomoro</h5>
                <p class="method-explanation">
                    <strong>Deep Work:</strong> 45 menit fokus mendalam untuk materi yang butuh pemahaman tinggi, diikuti 10 menit jeda. Cocok untuk belajar konsep yang rumit!
                </p>
                <a href="{{ route('belajar.kodomoro') }}" class="btn btn-action w-100 shadow-sm" style="background: var(--kodo-color); color: #8B4513;">
                    Mulai Kodomoro
                </a>
            </div>
        </div>

        {{-- BEBAS --}}
        <div class="col-md-4">
            <div class="card h-100 method-card p-4 shadow-sm" style="border-color: var(--bebas-color);">
                <div class="icon-box" style="background: #EEF9FF; color: #5CB8E4;">⚙️</div>
                <h5 class="method-title">Mode Bebas</h5>
                <p class="method-explanation">
                    <strong>Fleksibel:</strong> Atur sendiri waktu belajarmu tanpa batasan. Mode ini memberimu kebebasan penuh jika kamu punya jadwal belajar sendiri yang unik.
                </p>
                <a href="{{ route('belajar.bebas') }}" class="btn btn-action w-100 shadow-sm" style="background: var(--bebas-color); color: #005A8D;">
                    Mulai Bebas
                </a>
            </div>
        </div>
    </div>

    {{-- DRILL SECTION --}}
    <div class="card method-card border-0 shadow-sm overflow-hidden mb-5">
        <div class="row g-0 align-items-center">
            <div class="col-md-4 text-center p-5" style="background: var(--drill-color);">
                <span style="font-size: 5rem;">🧠</span>
            </div>
            <div class="col-md-8 p-4 p-md-5 text-center text-md-start">
                <h3 class="fw-bold mb-2">Asah Otakmu!</h3>
                <p class="text-muted mb-4">Uji sejauh mana pemahamanmu dengan latihan soal yang seru. Tantang dirimu sendiri dan kumpulkan nilai tertinggi!</p>
                <a href="{{ route('drill.index') }}" class="btn btn-lg px-5 shadow-sm fw-bold" style="background: var(--drill-color); border-radius: 15px; font-size: 1.1rem; color: #2D5A2D !important;">
                    Mulai Latihan Soal
                </a>
            </div>
        </div>
    </div>

</div>

<script>
    const quotes = [
        "Pendidikan adalah tiket masa depan. Belajarlah sekarang! 🚀",
        "Jangan biarkan apa yang tidak bisa kamu lakukan menghentikanmu. ✨",
        "Kesalahan adalah bukti bahwa kamu sedang mencoba. Teruslah belajar! 💡",
        "Fokuslah pada progres kecil, lama-lama jadi bukit! ⛰️",
        "Hari ini adalah hari yang luar biasa untuk mempelajari hal baru! 🌟",
        "Disiplin akan membawamu ke tempat yang tidak bisa dijangkau oleh motivasi. 💪",
        "Kamu lebih pintar dari yang kamu bayangkan. Buktikan hari ini! 🧠"
    ];

    // Menampilkan quote secara acak
    document.getElementById('quote-box').innerText = `"${quotes[Math.floor(Math.random() * quotes.length)]}"`;
</script>
@endsection