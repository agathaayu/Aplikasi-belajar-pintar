@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-pastel: #F8F9FD;
        --primary-pastel: #A7C7E7;
        --accent-pastel: #E0BBE4;
        --text-dark: #4A4E69;
    }

    body {
        background-color: var(--bg-pastel);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .main-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .card-register {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        background: #ffffff;
        max-width: 950px;
        width: 100%;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }

    .left-side {
        background: linear-gradient(135deg, #E0BBE4 0%, #A7C7E7 100%);
        color: white;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px;
        border: 1.5px solid #E9ECEF;
        background-color: #FBFCFE;
    }

    .btn-register {
        background: linear-gradient(90deg, #A7C7E7, #9ABBDD);
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 600;
        color: white;
    }
</style>

<div class="main-container">
    <div class="card card-register">
        <div class="row g-0">
            
            <div class="col-md-5 left-side d-none d-md-flex">
                <div class="mb-4 bg-white bg-opacity-25 p-4 rounded-circle">
                    <img src="https://cdn-icons-png.flaticon.com/512/3429/3429402.png" 
                         alt="Icon" class="img-fluid" style="max-width: 120px;">
                </div>
                <h2 class="fw-bold">RuangGiat</h2>
                <p class="opacity-90">Mulai giat belajarmu sekarang dengan bergabung bersama kami.</p>
            </div>

            <div class="col-md-7 p-4 p-lg-5">
                <h3 class="fw-bold mb-1">Daftar Akun</h3>
                <p class="text-muted mb-4 small">Lengkapi data untuk akses dashboard.</p>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 small py-2">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Daftar Sebagai</label>
                        <select name="role" class="form-select" required>
                            <option value="" selected disabled>Pilih Peran...</option>
                            <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label small fw-bold">Konfirmasi</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-register w-100 shadow-sm mb-3">
                        Buat Akun RuangGiat
                    </button>
                </form>

                <p class="text-center mb-0 small text-muted">
                    Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: #A7C7E7;">Login</a>
                </p>
            </div>

        </div>
    </div>
</div>
@endsection