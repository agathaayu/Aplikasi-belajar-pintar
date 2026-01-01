<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Belajar Pintar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body { background-color: #f5f7fa; }
        .menu-card { transition: .3s; cursor: pointer; }
        .menu-card:hover { transform: scale(1.03); }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <span class="navbar-brand fw-bold">📘 Belajar Pintar</span>

        @auth
        <form method="POST" action="/logout">
            @csrf
            <button class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
        @endauth
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
