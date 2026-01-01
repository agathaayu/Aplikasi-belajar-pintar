@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --peach-pastel: #FFDAB9;
        --warm-sand: #F4A460;
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .timer-card {
        border: none;
        border-radius: 30px;
        background: #ffffff;
        box-shadow: 0 20px 40px rgba(0,0,0,0.03);
        position: relative;
        overflow: hidden;
    }

    .timer-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 100%; height: 8px;
        background: linear-gradient(90deg, var(--peach-pastel), var(--warm-sand));
    }

    .timer-display {
        font-size: 5rem;
        font-weight: 800;
        color: var(--warm-sand);
        letter-spacing: -2px;
        margin: 20px 0;
        font-family: 'Courier New', Courier, monospace;
    }

    .btn-timer {
        border: none;
        border-radius: 15px;
        padding: 15px 30px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-start {
        background: linear-gradient(135deg, var(--peach-pastel) 0%, #FFCCAC 100%);
        color: var(--text-dark);
        box-shadow: 0 10px 20px rgba(255, 218, 185, 0.4);
    }

    .btn-pause {
        background: #E9ECEF;
        color: #6C757D;
    }

    .btn-reset {
        background: #FFF0F0;
        color: #FF8585;
    }

    .status-badge {
        background-color: #FFF5EE;
        color: #E9967A;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
        margin-bottom: 15px;
    }

    .illustration-timer {
        filter: sepia(0.2) drop-shadow(0 10px 15px rgba(0,0,0,0.05));
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card timer-card p-5 text-center">
                
                <div class="status-badge">
                    <i class="bi bi-fire me-2"></i>Sesi Fokus Kodomoro
                </div>

                <h4 class="fw-bold mb-1">Metode Kodomoro</h4>
                <p class="text-muted small mb-4">45 menit belajar intensif • 10 menit jeda tenang</p>

                <div class="my-3">
                    <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" 
                         alt="Timer Icon" class="illustration-timer" width="100">
                </div>

                <div class="timer-display" id="timer">45:00</div>
                <p id="timerStatus" class="text-muted fw-semibold mb-4">SIAP UNTUK BERGIAT?</p>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    <button class="btn btn-timer btn-start" id="startBtn" onclick="toggleTimer()">
                        <i class="bi bi-play-fill me-1"></i> Mulai
                    </button>
                    <button class="btn btn-timer btn-reset" id="resetBtn" onclick="resetTimer()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>

                <div class="pt-4 border-top">
                    <a href="/dashboard" class="text-muted text-decoration-none small">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>

            <div class="mt-4 text-center">
                <div class="card bg-white border-0 rounded-4 p-3 shadow-sm">
                    <p class="small text-muted mb-0 italic" id="quoteText">
                        "Fokus adalah kunci untuk memahami hal-hal sulit dalam waktu singkat."
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let timeLeft = 45 * 60;
    let timerInterval = null;
    let isRunning = false;

    const timerDisplay = document.getElementById('timer');
    const startBtn = document.getElementById('startBtn');
    const timerStatus = document.getElementById('timerStatus');

    function updateDisplay() {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timerDisplay.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
    }

    function toggleTimer() {
        if (isRunning) {
            // PAUSE LOGIC
            clearInterval(timerInterval);
            isRunning = false;
            startBtn.innerHTML = '<i class="bi bi-play-fill me-1"></i> Lanjutkan';
            startBtn.className = 'btn btn-timer btn-start';
            timerStatus.textContent = 'SESI DIHENTIKAN SEJENAK';
        } else {
            // START/RESUME LOGIC
            isRunning = true;
            startBtn.innerHTML = '<i class="bi bi-pause-fill me-1"></i> Jeda';
            startBtn.className = 'btn btn-timer btn-pause';
            timerStatus.textContent = 'SEDANG BERFOKUS...';
            
            timerInterval = setInterval(() => {
                timeLeft--;
                updateDisplay();

                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    isRunning = false;
                    alert("Waktu belajar selesai! Saatnya istirahat 10 menit.");
                    resetTimer();
                }
            }, 1000);
        }
    }

    function resetTimer() {
        clearInterval(timerInterval);
        isRunning = false;
        timeLeft = 45 * 60;
        updateDisplay();
        startBtn.innerHTML = '<i class="bi bi-play-fill me-1"></i> Mulai Belajar';
        startBtn.className = 'btn btn-timer btn-start';
        timerStatus.textContent = 'SIAP UNTUK BERGIAT?';
    }
</script>
@endsection