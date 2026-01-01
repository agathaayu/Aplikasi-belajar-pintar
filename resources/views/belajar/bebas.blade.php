@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --primary-pastel: #A7C7E7;
        --secondary-pastel: #C1E1C1;
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .free-mode-card {
        border: none;
        border-radius: 24px;
        background: #ffffff;
        transition: transform 0.3s ease;
    }

    .icon-box {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #C1E1C1 0%, #A7C7E7 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 2rem;
        box-shadow: 0 10px 20px rgba(193, 225, 193, 0.3);
    }

    .form-control-custom {
        border-radius: 15px;
        padding: 15px;
        border: 2px solid #E9ECEF;
        text-align: center;
        font-size: 1.2rem;
        font-weight: bold;
        color: var(--text-dark);
        transition: all 0.3s ease;
    }

    .form-control-custom:focus {
        border-color: var(--secondary-pastel);
        box-shadow: 0 0 0 4px rgba(193, 225, 193, 0.2);
        outline: none;
    }

    .btn-start {
        background: linear-gradient(90deg, #C1E1C1, #A7C7E7);
        border: none;
        border-radius: 15px;
        padding: 12px 40px;
        color: white;
        font-weight: 600;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }

    .btn-start:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(167, 199, 231, 0.4);
        color: white;
    }

    .back-link {
        color: #B0B0B0;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s;
    }

    .back-link:hover {
        color: var(--text-dark);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card free-mode-card shadow-lg p-5 text-center border-top border-5 border-info">
                
                <div class="icon-box">
                    <i class="bi bi-clock-history"></i>
                </div>

                <h3 class="fw-bold mb-2">Mode Bebas</h3>
                <p class="text-muted mb-4 small">
                    Tentukan durasi fokusmu sendiri dan mulailah bergiat!
                </p>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted mb-2">Masukkan Durasi (Menit)</label>
                    <input type="number" 
                           class="form-control form-control-custom mx-auto shadow-sm" 
                           placeholder="00" 
                           min="1" 
                           max="180"
                           style="max-width: 150px;">
                </div>

                <button class="btn btn-start shadow-sm mb-4">
                    <i class="bi bi-play-fill me-2"></i>Mulai Sesi
                </button>

                <div class="pt-3 border-top">
                    <a href="/dashboard" class="back-link">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>

            </div>
            
            <p class="text-center mt-4 text-muted small opacity-75">
                "Kualitas belajar lebih penting daripada kuantitas waktu."
            </p>
        </div>
    </div>
</div>
@endsection