@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --accent-color: #A7C7E7;
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .quiz-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        background: white;
        margin-bottom: 25px;
    }

    /* Styling Pilihan Jawaban */
    .option-container {
        display: block;
        position: relative;
        padding: 15px 15px 15px 50px;
        margin-bottom: 12px;
        cursor: pointer;
        font-size: 1rem;
        background: #fdfdfd;
        border: 2px solid #f0f2f5;
        border-radius: 15px;
        transition: all 0.2s ease;
    }

    .option-container:hover {
        background: #f1f7ff;
        border-color: var(--accent-color);
    }

    /* Sembunyikan Radio asli */
    .option-container input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    /* Custom checkmark/lingkaran */
    .checkmark {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        height: 22px;
        width: 22px;
        background-color: #eee;
        border-radius: 50%;
    }

    .option-container:hover input ~ .checkmark {
        background-color: #ccc;
    }

    .option-container input:checked ~ .checkmark {
        background-color: var(--accent-color);
    }

    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    .option-container input:checked ~ .checkmark:after {
        display: block;
    }

    .option-container .checkmark:after {
        left: 8px;
        top: 4px;
        width: 6px;
        height: 10px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    /* Selected state for the whole box */
    .option-container.active {
        border-color: var(--accent-color);
        background-color: #f1f7ff;
    }

    .sticky-timer {
        position: sticky;
        top: 20px;
        z-index: 100;
    }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card quiz-card sticky-timer p-4 text-center">
                <h6 class="text-muted fw-bold">WAKTU TERSISA</h6>
                <div id="countdown" class="display-6 fw-bold text-primary">15:00</div>
                <hr>
                <p class="small text-muted mb-0">Mata Pelajaran:</p>
                <h5 class="fw-bold">{{ ucfirst($mapel) }}</h5>
            </div>
        </div>

        <div class="col-md-9">
            <form action="{{ route('drill.submit') }}" method="POST" id="quizForm">
                @csrf
                <input type="hidden" name="mapel" value="{{ $mapel }}">

                @foreach ($soals as $index => $soal)
                <div class="card quiz-card p-4">
                    <div class="d-flex mb-3">
                        <span class="badge bg-primary me-2 align-self-start p-2 rounded-circle" style="width: 35px; height: 35px;">{{ $index + 1 }}</span>
                        <h5 class="fw-bold mb-0 text-dark" style="line-height: 1.5;">{{ $soal->pertanyaan }}</h5>
                    </div>

                    <div class="options-group">
                        @foreach(['a', 'b', 'c', 'd'] as $opt)
                        <label class="option-container">
                            {{ strtoupper($opt) }}. {{ $soal->{'pilihan_'.$opt} }}
                            <input type="radio" name="jawaban[{{ $soal->id }}]" value="{{ strtoupper($opt) }}" required>
                            <span class="checkmark"></span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <div class="text-end mb-5">
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow rounded-pill fw-bold">
                        Selesaikan Ujian <i class="bi bi-check2-circle ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Timer 15 Menit
    let timeLimit = 15 * 60; 
    const timerElement = document.getElementById('countdown');

    const countdown = setInterval(() => {
        let minutes = Math.floor(timeLimit / 60);
        let seconds = timeLimit % 60;
        
        timerElement.innerHTML = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        
        if (timeLimit <= 0) {
            clearInterval(countdown);
            alert('Waktu habis! Jawaban Anda akan otomatis dikirim.');
            document.getElementById('quizForm').submit();
        }
        timeLimit--;
    }, 1000);

    // Visual effect saat opsi dipilih
    document.querySelectorAll('.option-container input').forEach(input => {
        input.addEventListener('change', function() {
            // Hapus class active dari semua radio di grup yang sama
            const group = this.closest('.options-group');
            group.querySelectorAll('.option-container').forEach(label => label.classList.remove('active'));
            
            // Tambahkan class active ke label yang dipilih
            if (this.checked) {
                this.closest('.option-container').classList.add('active');
            }
        });
    });
</script>
@endsection