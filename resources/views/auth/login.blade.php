<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | RuangGiat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palet Warna Pastel Elegant */
            --bg-pastel: #F8F9FD;
            --primary-pastel: #A7C7E7; /* Soft Blue */
            --secondary-pastel: #C1E1C1; /* Soft Mint */
            --accent-pastel: #E0BBE4; /* Soft Lavender */
            --text-dark: #4A4E69;
        }

        body {
            min-height: 100vh;
            background-color: var(--bg-pastel);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
        }

        .card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            background: #ffffff;
        }

        /* Sisi Kiri: Ilustrasi dengan Gradasi Pastel */
        .left-side {
            background: linear-gradient(135deg, #A7C7E7 0%, #E0BBE4 100%);
            color: white;
            padding: 60px;
            position: relative;
        }

        .left-side::before {
            content: "";
            position: absolute;
            top: -50px;
            left: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
        }

        .form-control {
            border-radius: 12px;
            padding: 14px;
            border: 1.5px solid #E9ECEF;
            background-color: #FBFCFE;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-pastel);
            box-shadow: 0 0 0 4px rgba(167, 199, 231, 0.2);
            background-color: #fff;
        }

        .btn-primary {
            background: linear-gradient(90deg, #A7C7E7, #9ABBDD);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #9ABBDD, #A7C7E7);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(167, 199, 231, 0.4);
        }

        .brand-name {
            font-size: 1.8rem;
            letter-spacing: -1px;
            margin-top: 20px;
        }

        .login-title {
            color: var(--text-dark);
            font-weight: 700;
        }

        a {
            color: #8E94F2;
            transition: color 0.3s;
        }

        a:hover {
            color: #7278E1;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card shadow-lg">
                <div class="row g-0">

                    <div class="col-md-6 left-side d-none d-md-flex flex-column justify-content-center align-items-center text-center">
                        <div class="bg-white bg-opacity-25 p-4 rounded-circle mb-4 shadow-sm">
                            <img
                                src="https://cdn-icons-png.flaticon.com/512/3429/3429402.png" 
                                alt="RuangGiat Icon"
                                class="img-fluid"
                                style="max-width: 180px; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.1));"
                            >
                        </div>
                        <h2 class="brand-name fw-bold">RuangGiat</h2>
                        <p class="opacity-90 px-4">
                            Satu ruang untuk sejuta giat. Mari mulai perjalanan belajarmu hari ini.
                        </p>
                    </div>

                    <div class="col-md-6 p-5 bg-white">
                        <div class="mb-5">
                            <h3 class="login-title mb-2">Selamat Datang</h3>
                            <p class="text-muted">Masuk ke akun RuangGiat Anda</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-3 small">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-muted">Alamat Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-muted">Kata Sandi</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4 small">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember">
                                    <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                                </div>
                                <a href="#" class="text-decoration-none fw-semibold">Lupa Password?</a>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 shadow-sm mb-4">
                                Masuk ke Dashboard
                            </button>
                        </form>

                        <p class="text-center mt-2 text-muted small">
                            Belum memiliki akun? 
                            <a href="/register" class="fw-bold text-decoration-none ms-1">Daftar Sekarang</a>
                        </p>
                    </div>

                </div>
            </div>
            <p class="text-center mt-4 text-muted small opacity-50">
                &copy; 2026 RuangGiat. All rights reserved.
            </p>
        </div>
    </div>
</div>

</body>
</html>