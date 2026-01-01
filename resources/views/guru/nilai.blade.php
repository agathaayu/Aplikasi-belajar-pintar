@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-table: #ffffff;
        --text-muted: #8e91a8;
    }

    body { background-color: #f8fbff; font-family: 'Plus Jakarta Sans', sans-serif; }

    .rekap-card {
        border: none;
        border-radius: 25px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        overflow: hidden;
    }

    .table thead {
        background-color: #f1f3f9;
    }

    .table thead th {
        border: none;
        padding: 18px 20px;
        color: var(--text-muted);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
    }

    .table tbody td {
        padding: 18px 20px;
        vertical-align: middle;
        color: #4A4E69;
        border-color: #f8f9fa;
    }

    /* Penanda Mapel */
    .badge-mapel {
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.8rem;
    }
    .mapel-bindo { background: #E0F4FF; color: #005A8D; }
    .mapel-inggris { background: #EBFAEB; color: #2D5A2D; }
    .mapel-mtk { background: #FFF5EE; color: #8B4513; }

    /* Penanda Nilai */
    .score-high { color: #2ecc71; font-weight: 800; }
    .score-mid { color: #f1c40f; font-weight: 800; }
    .score-low { color: #e74c3c; font-weight: 800; }

    .search-box {
        border-radius: 15px;
        border: 2px solid #f0f2f5;
        padding: 10px 20px;
        transition: all 0.3s ease;
    }

    .search-box:focus {
        border-color: #A7C7E7;
        box-shadow: none;
    }
</style>

<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-extrabold text-dark mb-1">📊 Rekap Nilai Siswa</h3>
            <p class="text-muted mb-0">Laporan lengkap hasil pengerjaan soal seluruh siswa.</p>
        </div>
        
        {{-- Tombol Aksi (Opsional: Export) --}}
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary rounded-pill px-4 shadow-sm bg-white" onclick="window.print()">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="card rekap-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Siswa</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Level</th>
                        <th class="text-center">Statistik (B/S)</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th class="pe-4 text-end">Tanggal Ujian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($scores as $s)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person text-muted"></i>
                                </div>
                                <span class="fw-bold">{{ $s->user->name }}</span>
                            </div>
                        </td>
                        <td>
                            @php
                                $mapelClass = '';
                                if($s->mapel == 'bindo') $mapelClass = 'mapel-bindo';
                                elseif($s->mapel == 'inggris') $mapelClass = 'mapel-inggris';
                                elseif($s->mapel == 'mtk') $mapelClass = 'mapel-mtk';
                            @endphp
                            <span class="badge-mapel {{ $mapelClass }}">
                                {{ strtoupper($s->mapel) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="text-muted small fw-bold">Level {{ $s->level }}</span>
                        </td>
                        <td class="text-center">
                            <span class="text-success fw-bold">{{ $s->benar }}</span>
                            <span class="text-muted mx-1">/</span>
                            <span class="text-danger fw-bold">{{ $s->salah }}</span>
                        </td>
                        <td class="text-center">
                            @php
                                $scoreColor = 'score-mid';
                                if($s->nilai >= 80) $scoreColor = 'score-high';
                                elseif($s->nilai < 60) $scoreColor = 'score-low';
                            @endphp
                            <div class="fs-5 {{ $scoreColor }}">{{ $s->nilai }}</div>
                        </td>
                        <td class="pe-4 text-end text-muted small">
                            {{ $s->created_at->format('d M Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($scores->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-folder-x display-1 text-light"></i>
            <p class="text-muted">Belum ada data nilai yang masuk.</p>
        </div>
        @endif
    </div>
</div>
@endsection