@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --mint-pastel: #C1E1C1;
        --purple-pastel: #E0BBE4;
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .result-card {
        border: none;
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        overflow: hidden;
        background: white;
    }

    /* Header Berwarna Gradasi Soft */
    .header-gradient {
        background: linear-gradient(135deg, #A7C7E7 0%, #E0BBE4 100%);
        padding: 50px 20px;
        color: white;
        position: relative;
    }

    .header-gradient::after {
        content: "⭐";
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 2rem;
        opacity: 0.4;
    }

    /* Lingkaran Skor Modern */
    .score-circle {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        border: 10px solid var(--bg-pastel);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: -80px auto 20px; /* Menarik lingkaran ke atas agar menumpuk header */
        background: #fff;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        z-index: 10;
        position: relative;
    }

    .stat-box {
        padding: 20px 10px;
        border-radius: 20px;
        background: #ffffff;
        border: 2px solid #F0F2F5;
        transition: all 0.3s ease;
    }

    .stat-box:hover {
        transform: translateY(-5px);
        border-color: var(--purple-pastel);
    }

    .btn-main {
        border-radius: 15px;
        padding: 12px 25px;
        font-weight: 700;
        transition: 0.3s;
        border: none;
    }

    .btn-again { background-color: var(--purple-pastel); color: #6b407a; }
    .btn-home { background-color: #f0f2f5; color: var(--text-dark); }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card result-card">
                {{-- Bagian Atas --}}
                <div class="header-gradient text-center">
                    <h2 class="fw-bold mb-1">Hore! Selesai ✨</h2>
                    <p class="opacity-90">Kamu baru saja menyelesaikan sesi latihanmu.</p>
                </div>

                <div class="card-body p-4 pt-0 text-center">
                    {{-- Lingkaran Nilai --}}
                    <div class="score-circle">
                        <span class="display-4 fw-bold" style="color: #764ba2;">{{ $nilai }}</span>
                        <small class="text-muted fw-bold" style="letter-spacing: 2px;">SKOR</small>
                    </div>

                    <h3 class="fw-bold mt-3 mb-4">
                        @if($nilai >= 75)
                            <span style="color: #5cb85c;">🚀 Luar Biasa!</span>
                        @elseif($nilai >= 50)
                            <span style="color: #f0ad4e;">👍 Bagus, Tingkatkan!</span>
                        @else
                            <span style="color: #d9534f;">📚 Semangat Terus!</span>
                        @endif
                    </h3>

                    <p class="text-muted mb-4 px-4">
                        Jangan berhenti di sini! Setiap soal yang kamu kerjakan membuatmu selangkah lebih dekat dengan impianmu.
                    </p>

                    {{-- Baris Statistik --}}
                    <div class="row g-3 mb-5 px-2">
                        <div class="col-4">
                            <div class="stat-box">
                                <div class="small text-muted mb-1">Total</div>
                                <h4 class="fw-bold mb-0" style="color: #A7C7E7;">{{ $totalSoal }}</h4>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-box">
                                <div class="small text-muted mb-1">Benar</div>
                                <h4 class="fw-bold mb-0 text-success">{{ $jumlahBenar }}</h4>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-box">
                                <div class="small text-muted mb-1">Salah</div>
                                <h4 class="fw-bold mb-0 text-danger">{{ $jumlahSalah }}</h4>
                            </div>
                        </div>
                    </div>

                    {{-- Navigasi --}}
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <a href="{{ route('drill.index') }}" class="btn btn-main btn-again w-100 shadow-sm">
                                🔄 Latihan Lagi
                            </a>
                        </div>
                        <div class="col-12 col-md-6">
                            <a href="{{ route('dashboard') }}" class="btn btn-main btn-home w-100">
                                🏠 Ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <div class="p-3 d-inline-block rounded-pill" style="background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
                    <small class="text-muted">Riwayat belajarmu sudah diperbarui secara otomatis ⏱️</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection