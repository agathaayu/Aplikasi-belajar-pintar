<form method="POST" action="/guru/questions">
@csrf

<input name="question" placeholder="Pertanyaan" class="form-control mb-2">
<input name="option_a" placeholder="A" class="form-control mb-2">
<input name="option_b" placeholder="B" class="form-control mb-2">
<input name="option_c" placeholder="C" class="form-control mb-2">
<input name="option_d" placeholder="D" class="form-control mb-2">

<select name="correct_option" class="form-control mb-2">
    <option value="A">A</option>
    <option value="B">B</option>
    <option value="C">C</option>
    <option value="D">D</opt@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --primary-blue: #667eea;
        --success-green: #43e97b;
    }

    body { background-color: var(--bg-pastel); font-family: 'Plus Jakarta Sans', sans-serif; }

    .editor-card {
        border: none;
        border-radius: 25px;
        background: white;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }

    .input-group-text {
        background-color: #f1f3f9;
        border: 2px solid #f0f2f5;
        border-right: none;
        border-radius: 15px 0 0 15px;
        font-weight: 800;
        color: var(--primary-blue);
        width: 45px;
        justify-content: center;
    }

    .form-control-custom {
        border: 2px solid #f0f2f5;
        border-radius: 15px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .form-control-custom:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-control-option {
        border-left: none;
        border-radius: 0 15px 15px 0;
    }

    .label-title {
        font-weight: 700;
        color: #4A4E69;
        margin-bottom: 8px;
        display: block;
        font-size: 0.9rem;
    }

    .btn-save {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        border: none;
        border-radius: 15px;
        padding: 15px;
        color: white;
        font-weight: 800;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(67, 233, 123, 0.3);
        color: white;
    }

    .instruction-box {
        background-color: #e0f4ff;
        border-radius: 15px;
        padding: 15px;
        border-left: 5px solid #005A8D;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            {{-- Header --}}
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('guru.dashboard') }}" class="btn btn-light rounded-circle me-3 shadow-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h3 class="fw-extrabold text-dark mb-0">📝 Buat Soal Baru</h3>
                    <p class="text-muted mb-0">Tambahkan materi latihan untuk siswa Anda.</p>
                </div>
            </div>

            <div class="card editor-card p-4 p-md-5">
                <div class="instruction-box mb-4">
                    <small class="text-primary fw-bold d-block mb-1">Tips Guru:</small>
                    <small class="text-dark">Pastikan pertanyaan jelas dan pilih satu jawaban yang paling tepat sebagai kunci jawaban.</small>
                </div>

                <form method="POST" action="/guru/questions">
                    @csrf

                    {{-- Input Pertanyaan --}}
                    <div class="mb-4">
                        <label class="label-title">Isi Pertanyaan</label>
                        <textarea name="question" placeholder="Ketik soal di sini..." class="form-control form-control-custom" rows="4" required></textarea>
                    </div>

                    <hr class="my-4 opacity-50">

                    {{-- Input Pilihan Jawaban --}}
                    <label class="label-title mb-3">Pilihan Jawaban (Multiple Choice)</label>
                    <div class="row g-3 mb-4">
                        @foreach(['a', 'b', 'c', 'd'] as $opt)
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">{{ strtoupper($opt) }}</span>
                                <input name="option_{{ $opt }}" type="text" placeholder="Opsi {{ strtoupper($opt) }}" class="form-control form-control-custom form-control-option" required>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Pilih Jawaban Benar --}}
                    <div class="row align-items-end mb-5">
                        <div class="col-md-6">
                            <label class="label-title">🎯 Tentukan Kunci Jawaban</label>
                            <select name="correct_option" class="form-select form-control-custom" required>
                                <option value="" disabled selected>Pilih Kunci...</option>
                                <option value="A">Jawaban A</option>
                                <option value="B">Jawaban B</option>
                                <option value="C">Jawaban C</option>
                                <option value="D">Jawaban D</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            {{-- Dropdown Mapel/Level jika diperlukan --}}
                            <label class="label-title">Kategori Mapel</label>
                            <select name="mapel" class="form-select form-control-custom" required>
                                <option value="bindo">Bahasa Indonesia</option>
                                <option value="inggris">Bahasa Inggris</option>
                                <option value="mtk">Matematika</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-save">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> SIMPAN SOAL KE DATABASE
                        </button>
                    </div>
                </form>
            </div>
            
            <p class="text-center mt-4 text-muted small">
                Sistem akan otomatis merandom urutan soal saat siswa mengerjakan.
            </p>
        </div>
    </div>
</div>
@endsectionion>
</select>

<button class="btn btn-success">Simpan Soal</button>
</form>
