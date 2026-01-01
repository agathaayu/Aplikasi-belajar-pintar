@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --bindo-color: #B2E2F2; /* Biru Pastel */
        --inggris-color: #C1E1C1; /* Mint Pastel */
        --mtk-color: #FFDAC1; /* Peach Pastel */
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .page-title {
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -1px;
    }

    .subject-card {
        border: none;
        border-radius: 25px;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: white;
        position: relative;
        overflow: hidden;
    }

    .subject-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.05) !important;
    }

    .icon-circle {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin: 0 auto 20px;
        transition: transform 0.3s ease;
    }

    .subject-card:hover .icon-circle {
        transform: scale(1.1) rotate(5deg);
    }

    .subject-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .subject-desc {
        font-size: 0.85rem;
        color: #8E91A8;
    }

    .btn-choose {
        border-radius: 12px;
        padding: 8px 20px;
        font-size: 0.85rem;
        font-weight: 700;
        border: none;
        margin-top: 15px;
        transition: 0.3s;
    }
</style>

<div class="container py-5">
    
    {{-- Header --}}
    <div class="text-center mb-5">
        <h1 class="page-title mb-2">🧠 Drill Soal</h1>
        <p class="text-muted">Pilih mata pelajaran untuk mulai menguji kemampuanmu hari ini.</p>
    </div>

    {{-- Grid Mata Pelajaran --}}
    <div class="row g-4 justify-content-center">

        {{-- Bahasa Indonesia --}}
        <div class="col-md-4 col-sm-6">
            <a href="{{ route('drill.soal', 'bindo') }}" class="card subject-card p-4 text-center text-decoration-none shadow-sm h-100">
                <div class="icon-circle shadow-sm" style="background: #E0F4FF; color: #5CB8E4;">📘</div>
                <div class="subject-name">Bahasa Indonesia</div>
                <p class="subject-desc mb-0">Literasi, ejaan, dan pemahaman teks.</p>
                <button class="btn btn-choose" style="background: var(--bindo-color); color: #005A8D;">Pilih Mapel</button>
            </a>
        </div>

        {{-- Bahasa Inggris --}}
        <div class="col-md-4 col-sm-6">
            <a href="{{ route('drill.soal', 'inggris') }}" class="card subject-card p-4 text-center text-decoration-none shadow-sm h-100">
                <div class="icon-circle shadow-sm" style="background: #EBFAEB; color: #7BC67B;">📗</div>
                <div class="subject-name">Bahasa Inggris</div>
                <p class="subject-desc mb-0">Grammar, vocabulary, and reading.</p>
                <button class="btn btn-choose" style="background: var(--inggris-color); color: #2D5A2D;">Choose Subject</button>
            </a>
        </div>

        {{-- Matematika --}}
        <div class="col-md-4 col-sm-6">
            <a href="{{ route('drill.soal', 'mtk') }}" class="card subject-card p-4 text-center text-decoration-none shadow-sm h-100">
                <div class="icon-circle shadow-sm" style="background: #FFF5EE; color: #F4A460;">📐</div>
                <div class="subject-name">Matematika</div>
                <p class="subject-desc mb-0">Logika angka dan penyelesaian masalah.</p>
                <button class="btn btn-choose" style="background: var(--mtk-color); color: #8B4513;">Mulai Hitung</button>
            </a>
        </div>

    </div>

    {{-- Link Kembali --}}
    <div class="text-center mt-5">
        <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

</div>
@endsection