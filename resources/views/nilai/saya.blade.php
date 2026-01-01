@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">📊 Nilai Saya</h3>

    @if($scores->isEmpty())
        <div class="alert alert-info">Belum ada nilai.</div>
    @else
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Mapel</th>
                <th>Level</th>
                <th>Benar</th>
                <th>Salah</th>
                <th>Nilai</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scores as $i => $s)
            @php
                $nilai = is_numeric($s->nilai) ? intval($s->nilai) : 0;

                if($nilai < 50) $warna = 'bg-danger';
                elseif($nilai < 75) $warna = 'bg-warning';
                else $warna = 'bg-success';
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $s->mapel }}</td>
                <td>{{ $s->level }}</td>
                <td>{{ $s->benar }}</td>
                <td>{{ $s->salah }}</td>
                <td><span class="badge {{ $warna }}">{{ $nilai }}</span></td>
                <td>
                    {{-- Versi progress bar tanpa style inline --}}
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar {{ $warna }}" role="progressbar" 
                             style="--bs-width: {{ $nilai }}%">
                             {{ $nilai }}%
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection