@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --base-bg: #f5f7fb;
        --brand-primary: #4f46e5;
        --brand-secondary: #0ea5e9;
        --card-bg: #ffffff;
        --text-heading: #1e293b;
        --text-body: #64748b;
        
        /* Pastel Palette Custom */
        --p-indigo: #eef2ff;
        --p-emerald: #ecfdf5;
        --p-rose: #fff1f2;
        --p-amber: #fffbeb;
    }

    body {
        background-color: var(--base-bg);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-heading);
    }

    /* Header Styling yang Lebih Personal */
    .dashboard-header {
        margin-bottom: 2rem;
        background: var(--card-bg);
        padding: 2rem;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-info h1 {
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 0.25rem;
    }

    /* Grid Statistik dengan Outline Tipis */
    .stat-box {
        background: var(--card-bg);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
        transition: all 0.2s ease-in-out;
    }

    .stat-box:hover {
        border-color: var(--brand-primary);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }

    .icon-wrapper {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }

    /* List Peringkat Tanpa Bullet Point */
    .student-rank-card {
        background: var(--card-bg);
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .list-group-item {
        border: none;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .rank-indicator {
        width: 28px;
        height: 28px;
        background: #f1f5f9;
        color: var(--text-heading);
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Table Modern */
    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    .custom-table thead th {
        color: var(--text-body);
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
        padding: 0 1.5rem 0.5rem;
        border: none;
    }

    .custom-table tbody tr {
        background: var(--card-bg);
        border: 1px solid #e2e8f0;
    }

    .custom-table tbody td {
        padding: 1rem 1.5rem;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .custom-table tbody td:first-child { border-left: 1px solid #f1f5f9; border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
    .custom-table tbody td:last-child { border-right: 1px solid #f1f5f9; border-top-right-radius: 12px; border-bottom-right-radius: 12px; }

    .btn-create {
        background: var(--brand-primary);
        color: white;
        border-radius: 10px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        border: none;
        transition: opacity 0.2s;
    }

    .btn-create:hover {
        color: white;
        opacity: 0.9;
    }

    .text-sm { font-size: 0.875rem; }
</style>

<div class="container py-4">
    
    {{-- Top Navigation Info --}}
    <header class="dashboard-header shadow-sm">
        <div class="header-info">
            <span class="text-primary fw-bold text-sm text-uppercase tracking-wider">Dashboard Guru</span>
            <h1>Halo, {{ Auth::user()->name }}!</h1>
            <p class="text-body mb-0">Laporan ringkasan performa siswa SMK Bina Utama Kendal hari ini.</p>
        </div>
        <div class="header-action">
            <a href="{{ route('guru.upload.soal') }}" class="btn btn-create shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Buat Bank Soal
            </a>
        </div>
    </header>

    {{-- Stats Grid --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-box">
                <div class="icon-wrapper" style="background: var(--p-indigo); color: #4338ca;"><i class="bi bi-people"></i></div>
                <div class="text-body text-sm fw-600">Total Siswa</div>
                <h2 class="fw-800 mb-0">{{ number_format($totalSiswa) }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="icon-wrapper" style="background: var(--p-emerald); color: #065f46;"><i class="bi bi-files"></i></div>
                <div class="text-body text-sm fw-600">Materi Soal</div>
                <h2 class="fw-800 mb-0">{{ number_format($totalSoal) }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="icon-wrapper" style="background: var(--p-rose); color: #9f1239;"><i class="bi bi-check2-circle"></i></div>
                <div class="text-body text-sm fw-600">Selesai Ujian</div>
                <h2 class="fw-800 mb-0">{{ number_format($totalPercobaan) }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="icon-wrapper" style="background: var(--p-amber); color: #92400e;"><i class="bi bi-star"></i></div>
                <div class="text-body text-sm fw-600">Rata-rata Kelas</div>
                <h2 class="fw-800 mb-0">85%</h2>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- High Achievers --}}
        <div class="col-lg-4">
            <div class="student-rank-card shadow-sm">
                <div class="p-4 border-bottom bg-light bg-opacity-50">
                    <h6 class="fw-800 mb-0"><i class="bi bi-trophy me-2 text-warning"></i> 5 Siswa Terbaik</h6>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($scores->sortByDesc('nilai')->unique('user_id')->take(5) as $i => $score)
                        <div class="list-group-item d-flex align-items-center">
                            <div class="rank-indicator me-3">{{ $i + 1 }}</div>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-sm">{{ $score->user->name }}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">Nilai: {{ $score->nilai }} Pts</div>
                            </div>
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-bold" style="font-size: 0.7rem;">
                                {{ $score->nilai }}
                            </span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted text-sm">Belum ada rekaman nilai.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Live Activity Table --}}
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-end mb-3">
                <h6 class="fw-800 mb-0">Aktivitas Terbaru Siswa</h6>
                <a href="{{ route('guru.leaderboard') }}" class="text-primary text-sm fw-bold text-decoration-none">Lihat Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th class="text-center">Skor Akhir</th>
                            <th class="text-end">Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($scores->take(6) as $score)
                            <tr>
                                <td>
                                    <div class="fw-bold text-sm">{{ $score->user->name }}</div>
                                    <div class="text-muted" style="font-size: 0.65rem;">Siswa Aktif</div>
                                </td>
                                <td class="text-center">
                                    <span class="fw-800 {{ $score->nilai >= 75 ? 'text-success' : 'text-danger' }}">
                                        {{ $score->nilai }}
                                    </td>
                                <td class="text-end text-body text-sm">
                                    {{ $score->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 bg-white rounded-4 border">
                                    <i class="bi bi-inbox text-muted d-block fs-2 mb-2"></i>
                                    <span class="text-muted text-sm">Menunggu partisipasi siswa...</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection