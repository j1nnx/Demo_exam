<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.index');
            }
            return redirect()->route('bookings.index');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль']);
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $validated = $request->validate([
            // Латиница и цифры, не менее 6 символов
            'login' => ['required', 'string', 'min:6', 'unique:users,login', 'regex:/^[a-zA-Z0-9]+$/'],
            // Минимум 8 символов
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // Кириллица и пробелы
            'fullname' => ['required', 'string', 'regex:/^[а-яА-ЯёЁ\s]+$/u'],
            // Формат 8(XXX)XXX-XX-XX
            'phone' => ['required', 'regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/'],
            // Формат email
            'email' => ['required', 'email', 'unique:users,email'],
        ], [
            'login.regex' => 'Логин должен состоять только из латиницы и цифр (не менее 6 символов).',
            'fullname.regex' => 'ФИО должно содержать только символы кириллицы и пробелы.',
            'phone.regex' => 'Телефон должен быть в формате 8(XXX)XXX-XX-XX.',
            'password.min' => 'Пароль должен быть минимум 8 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'email.email' => 'Введите корректный адрес электронной почты.',
        ]);

        $user = User::create([
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'fullname' => $validated['fullname'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'role' => 'user'
        ]);

        Auth::login($user);
        return redirect()->route('bookings.index');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
