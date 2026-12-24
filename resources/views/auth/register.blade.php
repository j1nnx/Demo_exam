@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white text-center"><h4>Регистрация</h4></div>
            <div class="card-body p-4">
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Логин (латиница и цифры, от 6 симв.) *</label>
                        <input type="text" name="login" class="form-control" value="{{ old('login') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ФИО (кириллица и пробелы) *</label>
                        <input type="text" name="fullname" class="form-control" value="{{ old('fullname') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Телефон: 8(XXX)XXX-XX-XX *</label>
                        <input type="text" name="phone" placeholder="8(999)123-45-67" class="form-control" value="{{ old('phone') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Электронная почта *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль (минимум 8 символов) *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Подтверждение пароля *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mb-3">Создать пользователя</button>
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-decoration-none">Уже зарегистрированы? Войти</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
