@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --accent-color: #C1E1C1; /* Mint untuk kesan 'Mulai' */
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .setup-card {
        border: none;
        border-radius: 30px;
        background: white;
        box-shadow: 0 20px 40px rgba(0,0,0,0.03);
        overflow: hidden;
    }

    .setup-header {
        background: linear-gradient(135deg, #C1E1C1 0%, #A7C7E7 100%);
        padding: 40px;
        color: #2D5A2D;
    }

    .mapel-badge {
        background: rgba(255, 255, 255, 0.5);
        padding: 5px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-block;
        margin-bottom: 10px;
    }

    .form-select-custom {
        border-radius: 15px;
        padding: 12px;
        border: 2px solid #F0F2F5;
        font-weight: 600;
        color: var(--text-dark);
        transition: all 0.3s ease;
    }

    .form-select-custom:focus {
        border-color: #A7C7E7;
        box-shadow: none;
    }

    .btn-start-drill {
        background: #2D5A2D;
        color: white;
        border: none;
        border-radius: 15px;
        padding: 15px 40px;
        font-weight: 700;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(45, 90, 45, 0.2);
    }

    .btn-start-drill:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(45, 90, 45, 0.3);
        color: white;
    }

    .info-item {
        background: #F8F9FD;
        padding: 15px;
        border-radius: 20px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card setup-card shadow-sm">
                {{-- Header Briefing --}}
                <div class="setup-header text-center">
                    <div class="mapel-badge text-uppercase">
                        {{ $mapel == 'bindo' ? 'Bahasa Indonesia' : ($mapel == 'inggris' ? 'Bahasa Inggris' : 'Matematika') }}
                    </div>
                    <h3 class="fw-bold mb-0">Persiapan Ujian</h3>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <img src="https://cdn-icons-png.flaticon.com/512/3593/3593461.png" width="100" class="mb-3" alt="Briefing">
                        <p class="text-muted small">Atur waktu pengerjaanmu dan pastikan koneksi internet stabil sebelum menekan tombol mulai.</p>
                    </div>

                    {{-- Info Briefing --}}
                    <div class="mb-4">
                        <div class="info-item">
                            <span class="fs-4">📝</span>
                            <div class="text-start">
                                <div class="fw-bold small">Jumlah Soal</div>
                                <div class="text-muted small">10 Butir Pilihan Ganda</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <span class="fs-4">🎯</span>
                            <div class="text-start">
                                <div class="fw-bold small">Sistem Penilaian</div>
                                <div class="text-muted small">Benar: +10 | Salah: 0</div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Pilihan Waktu --}}
                    <form action="{{ route('drill.soal', $mapel) }}" method="GET">
                        <div class="mb-4 text-center">
                            <label class="form-label fw-bold mb-2">⏱️ Pilih Durasi Pengerjaan</label>
                            <select name="waktu" class="form-select form-select-custom text-center">
                                <option value="10">10 Menit (Cepat)</option>
                                <option value="20" selected>20 Menit (Standar)</option>
                                <option value="30">30 Menit (Santai)</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-start-drill shadow-sm">
                                MULAI MENGERJAKAN <i class="bi bi-rocket-takeoff-fill ms-2"></i>
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="{{ route('drill.index') }}" class="text-muted text-decoration-none small">
                            <i class="bi bi-arrow-left me-1"></i> Ganti Mata Pelajaran
                        </a>
                    </div>
                </div>
            </div>

            <p class="text-center mt-4 text-muted small px-3">
                <i>"Jangan terburu-buru, ketelitian adalah kunci nilai sempurna."</i>
            </p>
        </div>
    </div>
</div>
@endsection