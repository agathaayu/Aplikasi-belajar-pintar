@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --accent-blue: #A7C7E7;
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Agar Timer tetap menempel di atas saat scroll */
    .sticky-timer {
        position: sticky;
        top: 20px;
        z-index: 1000;
    }

    /* Kotak Pilihan Jawaban */
    .option-box {
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid #f0f2f5 !important;
        position: relative;
    }

    .option-box:hover {
        background-color: #f1f7ff;
        border-color: var(--accent-blue) !important;
    }

    /* Styling saat Radio di-cek */
    .form-check-input:checked + .form-check-label {
        font-weight: 700;
        color: #0d6efd;
    }

    .option-box:has(.form-check-input:checked) {
        background-color: #f1f7ff;
        border-color: var(--accent-blue) !important;
        box-shadow: 0 4px 12px rgba(167, 199, 231, 0.2);
    }

    .question-card {
        border: none;
        transition: transform 0.3s ease;
    }

    .badge-soal {
        background-color: var(--accent-blue);
        color: #fff;
        font-weight: 700;
        border-radius: 8px;
        padding: 8px 15px;
    }
</style>

<div class="container py-5">
    <div class="row">
        {{-- Area Soal --}}
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4 p-3 bg-white rounded-4 shadow-sm">
                <div class="bg-primary text-white p-3 rounded-3 me-3">
                    <i class="bi bi-pencil-square fs-3"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">Ujian {{ $mapel == 'mtk' ? 'Matematika' : ($mapel == 'bindo' ? 'B. Indonesia' : 'B. Inggris') }}</h3>
                    <p class="text-muted mb-0 small">Fokus dan teliti, kamu pasti bisa!</p>
                </div>
            </div>

            <form action="{{ route('drill.submit') }}" method="POST" id="formSoal">
                @csrf
                <input type="hidden" name="mapel" value="{{ $mapel }}">

                @foreach ($soals as $index => $soal)
                <div class="card question-card shadow-sm mb-4 rounded-4 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge-soal">Pertanyaan {{ $index + 1 }}</span>
                        </div>
                        <h5 class="lh-base mb-4 fw-bold text-dark">{{ $soal->pertanyaan }}</h5>

                        <div class="options-container">
                            @foreach(['a', 'b', 'c', 'd'] as $opsi)
                            <div class="form-check option-box rounded-3 p-3 mb-2 d-flex align-items-center">
                                <input class="form-check-input ms-0 me-3" type="radio" 
                                       name="jawaban[{{ $soal->id }}]" 
                                       id="soal{{ $soal->id }}{{ $opsi }}" 
                                       value="{{ strtoupper($opsi) }}" required>
                                <label class="form-check-label d-block w-100 mb-0" for="soal{{ $soal->id }}{{ $opsi }}">
                                    <span class="fw-bold me-2">{{ strtoupper($opsi) }}.</span> {{ $soal->{'pilihan_' . $opsi} }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach

                <div class="d-grid gap-2 mb-5">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-lg py-3 fw-bold">
                        <i class="bi bi-send-fill me-2"></i> Selesaikan & Kirim Jawaban
                    </button>
                </div>
            </form>
        </div>

        {{-- Sidebar Timer --}}
        <div class="col-md-4">
            <div class="sticky-timer">
                <div class="card border-0 shadow rounded-4 text-center overflow-hidden">
                    <div class="card-header bg-dark text-white py-3 border-0">
                        <h6 class="text-uppercase fw-bold mb-0" style="letter-spacing: 1px;">Sisa Waktu</h6>
                    </div>
                    <div class="card-body p-4">
                        <div id="timer" class="display-4 fw-bold text-danger mb-3">00:00</div>
                        <div class="progress rounded-pill" style="height: 12px;">
                            <div id="timerBar" class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" style="width: 100%"></div>
                        </div>
                        <hr class="my-4">
                        <div class="text-start">
                            <div class="d-flex align-items-center mb-2 small text-muted">
                                <i class="bi bi-info-circle-fill me-2 text-primary"></i>
                                <span>Jawaban tersimpan otomatis saat waktu habis.</span>
                            </div>
                            <div class="d-flex align-items-center small text-muted">
                                <i class="bi bi-lightbulb-fill me-2 text-warning"></i>
                                <span>Periksa kembali jawaban sebelum mengirim.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Mengambil durasi dari pilihan halaman sebelumnya (default ke 20 jika tidak ada)
    const urlParams = new URLSearchParams(window.location.search);
    let waktuMenit = parseInt(urlParams.get('waktu')) || 20; 
    
    let totalDetik = waktuMenit * 60;
    const durasiAwal = totalDetik;
    const display = document.querySelector('#timer');
    const progressBar = document.querySelector('#timerBar');

    const countdown = setInterval(function() {
        let menit = Math.floor(totalDetik / 60);
        let detik = totalDetik % 60;

        detik = detik < 10 ? '0' + detik : detik;
        menit = menit < 10 ? '0' + menit : menit;
        display.innerHTML = `${menit}:${detik}`;

        // Update progress bar
        let persen = (totalDetik / durasiAwal) * 100;
        progressBar.style.width = persen + "%";

        // Warna bar berubah jadi kuning saat < 30% dan merah saat < 15%
        if (persen < 30) progressBar.classList.replace('bg-danger', 'bg-warning');
        if (persen < 15) progressBar.classList.replace('bg-warning', 'bg-danger');

        if (totalDetik <= 0) {
            clearInterval(countdown);
            alert("Waktu habis! Jawaban Anda akan dikirim secara otomatis.");
            document.getElementById('formSoal').submit();
        }
        totalDetik--;
    }, 1000);
</script>
@endsection