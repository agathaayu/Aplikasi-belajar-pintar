<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\DrillController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GuruController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/belajar/pomodoro', [BelajarController::class, 'pomodoro'])
        ->name('belajar.pomodoro');

    Route::get('/belajar/kodomoro', [BelajarController::class, 'kodomoro'])
        ->name('belajar.kodomoro');

    Route::get('/belajar/bebas', [BelajarController::class, 'bebas'])
        ->name('belajar.bebas');

    Route::get('/drill', [DrillController::class, 'index'])->name('drill.index');
    Route::get('/drill/{mapel}', [DrillController::class, 'pilih'])->name('drill.pilih');
    Route::get('/drill/soal/{id}', [DrillController::class, 'soal'])->name('drill.soal');
    Route::post('/drill-submit', [DrillController::class, 'submit'])->name('drill.submit');

    Route::get('/nilai-saya', function (Request $request) {
        $scores = \App\Models\Score::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('nilai.saya', compact('scores'));
    })->name('nilai.saya');
});

/*
|--------------------------------------------------------------------------
| GURU
|--------------------------------------------------------------------------
*/
Route::middleware('auth')
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/dashboard', [GuruController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/upload-soal', [GuruController::class, 'createSoal'])
            ->name('upload.soal');

        Route::post('/upload-soal', [GuruController::class, 'storeSoal']);

        Route::get('/leaderboard', [GuruController::class, 'leaderboard'])
            ->name('leaderboard');
});

/*
|--------------------------------------------------------------------------
| ARTIKEL
|--------------------------------------------------------------------------
*/
Route::resource('articles', ArticleController::class)->only(['index']);
