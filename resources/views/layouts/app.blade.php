<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Портал «Конференции.РФ»</title>
    <!-- Подключение Bootstrap (можно использовать лежащий в доступных файлах) -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Конференции.РФ</a>
            <div class="navbar-nav ms-auto align-items-center">
                @auth
                    <span class="nav-link text-white me-3">{{ Auth::user()->fullname }} ({{ Auth::user()->login }})</span>
                    @if(Auth::user()->role === 'admin')
                        <a class="nav-link text-warning fw-bold" href="{{ route('admin.index') }}">Панель админа</a>
                    @else
                        <a class="nav-link text-white" href="{{ route('bookings.index') }}">Мои заявки</a>
                        <a class="nav-link text-white" href="{{ route('bookings.create') }}">Подать заявку</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline ms-2">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Выход</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>