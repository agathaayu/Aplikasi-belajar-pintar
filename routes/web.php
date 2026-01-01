<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\DrillController;
use App\Http\Controllers\GuruController; 
use App\Models\Score;


Route::middleware('guest')->group(function () {
    Route::get('/', function () { return view('welcome'); });
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:siswa'])->group(function () {
    
    Route::get('/dashboard', function () {
        $progressWidth = 35; 
        $target = 60;        
        return view('dashboard', compact('progressWidth', 'target'));
    })->name('dashboard');

    // Fitur Belajar
    Route::prefix('belajar')->name('belajar.')->group(function () {
        Route::get('/pomodoro', [BelajarController::class, 'pomodoro'])->name('pomodoro');
        Route::get('/kodomoro', [BelajarController::class, 'kodomoro'])->name('kodomoro');
        Route::get('/bebas', [BelajarController::class, 'bebas'])->name('bebas');
    });

    // Fitur Latihan Soal (Drill)
    Route::prefix('drill')->name('drill.')->group(function () {
        Route::get('/', [DrillController::class, 'index'])->name('index'); 
        Route::get('/pilih/{mapel}', [DrillController::class, 'pilih'])->name('pilih');
        Route::get('/mulai/{mapel}', [DrillController::class, 'mulai'])->name('mulai');
        Route::post('/submit', [DrillController::class, 'submit'])->name('submit');
    });

    // Nilai Siswa
    Route::get('/nilai-saya', function (Request $request) {
        $scores = Score::where('user_id', $request->user()->id)->latest()->get();
        return view('nilai.saya', compact('scores'));
    })->name('nilai.saya');
});


Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    
    // Dashboard Utama Guru
    Route::get('/dashboard', [GuruController::class, 'index'])->name('dashboard');

    // Manajemen Soal
    Route::get('/tambah-soal', [GuruController::class, 'createSoal'])->name('upload.soal');
    Route::post('/simpan-soal', [GuruController::class, 'storeSoal'])->name('store.soal');

    // Leaderboard
    Route::get('/leaderboard', [GuruController::class, 'index'])->name('leaderboard');
});