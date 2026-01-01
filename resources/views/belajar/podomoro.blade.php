@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --rose-pastel: #FFB7B2; 
        --text-dark: #4A4E69;
    }

    body { background-color: var(--bg-pastel); font-family: 'Plus Jakarta Sans', sans-serif; }

    .pomodoro-card {
        border: none;
        border-radius: 30px;
        background: white;
        box-shadow: 0 15px 35px rgba(255, 183, 178, 0.2);
    }

    .timer-display {
        font-size: 5rem;
        font-weight: 800;
        color: var(--text-dark);
        font-family: 'Courier New', monospace;
        margin: 20px 0;
    }

    .btn-timer {
        border-radius: 15px;
        padding: 12px 25px;
        font-weight: 700;
        transition: 0.3s;
        border: none;
    }

    .btn-start { background-color: #B2E2F2; color: #005A8D; }
    .btn-pause { background-color: #FFDAC1; color: #8B4513; }
    .btn-reset { background-color: #E9ECEF; color: #6C757D; }

    .btn-timer:hover { transform: translateY(-3px); opacity: 0.9; }
</style>

<div class="container py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card pomodoro-card p-5">
                <h3 class="fw-bold mb-4">🍅 Sesi Pomodoro</h3>
                
                <img src="https://cdn-icons-png.flaticon.com/512/2907/2907214.png" 
                     class="mx-auto mb-4" width="100">

                <p class="text-muted">
                    ⏰ <b>25 Menit Belajar</b> • ☕ <b>5 Menit Istirahat</b>
                </p>

                <div class="timer-display" id="timer">25:00</div>

                <div class="d-flex justify-content-center gap-2 mt-3">
                    <button id="startBtn" onclick="startTimer()" class="btn btn-timer btn-start">
                        ▶ Mulai
                    </button>
                    <button id="pauseBtn" onclick="pauseTimer()" class="btn btn-timer btn-pause" style="display:none;">
                        ⏸ Jeda
                    </button>
                    <button onclick="resetTimer()" class="btn btn-timer btn-reset">
                        🔄 Reset
                    </button>
                </div>

                <div class="mt-5 pt-3 border-top">
                    <a href="/dashboard" class="text-decoration-none text-muted small">
                        ⬅ Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let timeLeft = 25 * 60;
let timerId = null;
let isPaused = false;

function updateDisplay() {
    let min = Math.floor(timeLeft / 60);
    let sec = timeLeft % 60;
    document.getElementById('timer').innerHTML = 
        (min < 10 ? "0"+min : min) + ":" + (sec < 10 ? "0"+sec : sec);
}

function startTimer() {
    if (timerId !== null) return; // Mencegah multiple timer

    document.getElementById('startBtn').style.display = 'none';
    document.getElementById('pauseBtn').style.display = 'inline-block';

    timerId = setInterval(() => {
        timeLeft--;
        updateDisplay();

        if (timeLeft <= 0) {
            clearInterval(timerId);
            timerId = null;
            alert("Waktunya Istirahat!");
            resetTimer();
        }
    }, 1000);
}

function pauseTimer() {
    clearInterval(timerId);
    timerId = null;
    document.getElementById('startBtn').style.display = 'inline-block';
    document.getElementById('startBtn').innerHTML = '▶ Lanjutkan';
    document.getElementById('pauseBtn').style.display = 'none';
}

function resetTimer() {
    clearInterval(timerId);
    timerId = null;
    timeLeft = 25 * 60;
    updateDisplay();
    document.getElementById('startBtn').style.display = 'inline-block';
    document.getElementById('startBtn').innerHTML = '▶ Mulai';
    document.getElementById('pauseBtn').style.display = 'none';
}
</script>
@endsection