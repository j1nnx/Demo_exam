<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Список заявок пользователя (Страница 3)
    public function index() {
        $bookings = Booking::where('user_id', Auth::id())->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    // Форма подачи заявки (Страница 4)
    public function create() {
        return view('bookings.create');
    }

    // Сохранение заявки
    public function store(Request $request) {
        $validated = $request->validate([
            'room_name' => 'required|string',
            'start_date' => 'required|string',
            'payment_method' => 'required|in:при очном посещении,переводом по системе СБП'
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'room_name' => $validated['room_name'],
            'start_date' => $validated['start_date'],
            'payment_method' => $validated['payment_method'],
            'status' => 'Новая'
        ]);

        return redirect()->route('bookings.index')->with('success', 'Заявка успешно отправлена на рассмотрение!');
    }

    // Оставить отзыв
    public function addReview(Request $request, Booking $booking) {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate(['review' => 'required|string']);
        $booking->update(['review' => $request->review]);

        return back()->with('success', 'Спасибо за ваш отзыв!');
    }

    // Панель администратора (Страница 5)
    public function adminIndex() {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещен');
        }

        $bookings = Booking::with('user')->latest()->get();
        return view('admin.index', compact('bookings'));
    }

    // Смена статуса администратором
    public function updateStatus(Request $request, Booking $booking) {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Мероприятие назначено,Завершено'
        ]);

        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Статус заявки обновлен!');
    }
}
