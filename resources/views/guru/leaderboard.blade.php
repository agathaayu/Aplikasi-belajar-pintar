@extends('layouts.app')

@section('content')
<style>
    :root {
        --gold: #FFD700;
        --silver: #C0C0C0;
        --bronze: #CD7F32;
        --bg-pastel: #F8F9FD;
    }

    body { background-color: var(--bg-pastel); font-family: 'Plus Jakarta Sans', sans-serif; }

    /* Desain Podium */
    .podium-container {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 15px;
        margin-bottom: 50px;
        padding-top: 40px;
    }

    .podium-card {
        background: white;
        border-radius: 20px;
        text-align: center;
        padding: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        position: relative;
        transition: transform 0.3s ease;
        flex: 1;
        max-width: 180px;
    }

    .podium-card:hover { transform: translateY(-10px); }

    .podium-card.first { height: 220px; border: 3px solid var(--gold); }
    .podium-card.second { height: 180px; border: 3px solid var(--silver); }
    .podium-card.third { height: 160px; border: 3px solid var(--bronze); }

    .rank-icon {
        font-size: 2.5rem;
        position: absolute;
        top: -30px;
        left: 50%;
        transform: translateX(-50%);
    }

    .podium-name { font-weight: 800; font-size: 0.9rem; margin-top: 15px; color: #2d3436; }
    .podium-score { color: #667eea; font-weight: 700; font-size: 1.2rem; }

    /* Leaderboard Table */
    .leaderboard-table-card {
        border-radius: 25px;
        border: none;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    .table thead {
        background-color: #f1f3f9;
        color: #8e91a8;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .table td { vertical-align: middle; padding: 15px 20px; border-color: #f8f9fa; }

    .avatar-sm {
        width: 35px;
        height: 35px;
        background: #e9ecef;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #adb5bd;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-extrabold text-dark">🏆 Papan Peringkat</h2>
        <p class="text-muted">Siapa yang paling giat belajar minggu ini?</p>
    </div>

    {{-- Podium Section (Top 3) --}}
    @if($leaders->count() >= 1)
    <div class="podium-container d-none d-md-flex">
        {{-- Juara 2 --}}
        @if($leaders->count() >= 2)
        <div class="podium-card second shadow-sm">
            <span class="rank-icon">🥈</span>
            <div class="avatar-sm mx-auto mb-2">S2</div>
            <div class="podium-name text-truncate">{{ $leaders[1]->user->name }}</div>
            <div class="podium-score">{{ $leaders[1]->nilai }}</div>
            <small class="text-muted">POIN</small>
        </div>
        @endif

        {{-- Juara 1 --}}
        <div class="podium-card first shadow">
            <span class="rank-icon">🥇</span>
            <div class="avatar-sm mx-auto mb-2 bg-warning text-white" style="width: 50px; height: 50px;">S1</div>
            <div class="podium-name text-truncate">{{ $leaders[0]->user->name }}</div>
            <div class="podium-score text-primary">{{ $leaders[0]->nilai }}</div>
            <small class="text-muted fw-bold">SKOR TERTINGGI</small>
        </div>

        {{-- Juara 3 --}}
        @if($leaders->count() >= 3)
        <div class="podium-card third shadow-sm">
            <span class="rank-icon">🥉</span>
            <div class="avatar-sm mx-auto mb-2">S3</div>
            <div class="podium-name text-truncate">{{ $leaders[2]->user->name }}</div>
            <div class="podium-score">{{ $leaders[2]->nilai }}</div>
            <small class="text-muted">POIN</small>
        </div>
        @endif
    </div>
    @endif

    {{-- Leaderboard Full List --}}
    <div class="card leaderboard-table-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Peringkat</th>
                        <th>Nama Siswa</th>
                        <th class="text-center">Nilai</th>
                        <th class="text-end pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaders as $i => $l)
                    <tr @if(auth()->id() == $l->user_id) class="table-primary" @endif>
                        <td class="ps-4">
                            @if($i == 0) <span class="badge bg-warning text-dark rounded-pill">Juara 1</span>
                            @elseif($i == 1) <span class="badge bg-secondary rounded-pill text-white">Juara 2</span>
                            @elseif($i == 2) <span class="badge rounded-pill text-white" style="background-color: var(--bronze)">Juara 3</span>
                            @else <span class="ms-2 fw-bold text-muted">#{{ $i+1 }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3 bg-light text-primary">
                                    {{ strtoupper(substr($l->user->name, 0, 1)) }}
                                </div>
                                <span class="fw-bold">{{ $l->user->name }}</span>
                                @if(auth()->id() == $l->user_id)
                                    <span class="ms-2 badge bg-primary" style="font-size: 10px;">KAMU</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="fw-extrabold fs-5 text-dark">{{ $l->nilai }}</span>
                        </td>
                        <td class="text-end pe-4">
                            @if($l->nilai >= 90)
                                <span class="text-success small fw-bold">Luar Biasa ✨</span>
                            @elseif($l->nilai >= 75)
                                <span class="text-info small">Hebat!</span>
                            @else
                                <span class="text-muted small">Terus Belajar</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection