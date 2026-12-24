@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white text-center"><h4>Авторизация</h4></div>
            <div class="card-body p-4">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Логин</label>
                        <input type="text" name="login" class="form-control" value="{{ old('login') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mb-3">Войти</button>
                    <div class="text-center">
                        <a href="{{ route('register') }}" class="text-decoration-none">Еще не зарегистрированы? Регистрация</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
