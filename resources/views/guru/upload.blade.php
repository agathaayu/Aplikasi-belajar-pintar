@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --primary-soft: #667eea;
        --text-dark: #2d3436;
    }

    body { background-color: var(--bg-pastel); font-family: 'Plus Jakarta Sans', sans-serif; }

    .form-card {
        border: none;
        border-radius: 25px;
        background: white;
        box-shadow: 0 15px 35px rgba(0,0,0,0.03);
    }

    .form-label {
        font-weight: 700;
        color: var(--text-dark);
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .form-control-custom {
        border: 2px solid #f0f2f5;
        border-radius: 15px;
        padding: 12px 18px;
        transition: all 0.3s ease;
    }

    .form-control-custom:focus {
        border-color: var(--primary-soft);
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .option-group {
        position: relative;
    }

    .option-letter {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-weight: 800;
        color: var(--primary-soft);
    }

    .input-option {
        padding-left: 45px !important;
    }

    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 15px;
        padding: 14px;
        font-weight: 700;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            {{-- Header --}}
            <div class="text-center mb-5">
                <h3 class="fw-extrabold text-dark">✍️ Buat Soal Latihan</h3>
                <p class="text-muted">Isi formulir di bawah ini untuk menambah bank soal baru.</p>
            </div>

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            <div class="card form-card p-4 p-md-5">
                <form action="{{ route('guru.store.soal') }}" method="POST">
                    @csrf

                    {{-- Pilih Mapel --}}
                    <div class="mb-4">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" required class="form-select form-control-custom">
                            <option value="" disabled selected>Pilih Mata Pelajaran...</option>
                            @foreach($mapels as $mapel)
                                <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pertanyaan --}}
                    <div class="mb-4">
                        <label class="form-label">Teks Pertanyaan</label>
                        <textarea name="pertanyaan" class="form-control form-control-custom" rows="4" placeholder="Ketikkan isi soal di sini..." required></textarea>
                    </div>

                    <hr class="my-4 opacity-50">

                    {{-- Pilihan Ganda --}}
                    <div class="mb-4">
                        <label class="form-label mb-3">Pilihan Jawaban</label>
                        <div class="row g-3">
                            @foreach(['A', 'B', 'C', 'D'] as $index => $letter)
                            <div class="col-12">
                                <div class="option-group">
                                    <span class="option-letter">{{ $letter }}</span>
                                    <input type="text" name="pilihan[{{ $index }}]" class="form-control form-control-custom input-option" placeholder="Ketikkan pilihan {{ $letter }}" required>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Jawaban Benar --}}
                    <div class="mb-5">
                        <label class="form-label">🎯 Kunci Jawaban</label>
                        <select name="jawaban" class="form-select form-control-custom" required>
                            <option value="A">Jawaban A</option>
                            <option value="B">Jawaban B</option>
                            <option value="C">Jawaban C</option>
                            <option value="D">Jawaban D</option>
                        </select>
                        <small class="text-muted mt-2 d-block px-1">Pastikan kunci jawaban sudah sesuai dengan pilihan di atas.</small>
                    </div>

                    {{-- Tombol Submit --}}
                    <div class="d-grid">
                        <button type="submit" class="btn btn-save text-white shadow-sm">
                            <i class="bi bi-plus-circle me-2"></i> Simpan ke Bank Soal
                        </button>
                    </div>
                </form>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('guru.dashboard') }}" class="text-muted text-decoration-none small">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard Guru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection