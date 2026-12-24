@extends('layouts.app')

@section('content')
<h3 class="mb-3">Панель администратора</h3>

<div class="table-responsive">
    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Пользователь (ФИО / Тел)</th>
                <th>Помещение</th>
                <th>Дата начала</th>
                <th>Способ оплаты</th>
                <th>Текущий статус</th>
                <th>Действие (сменить статус)</th>
                <th>Отзыв</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>
                    <strong>{{ $booking->user->fullname }}</strong><br>
                    <small class="text-muted">{{ $booking->user->phone }} | {{ $booking->user->email }}</small>
                </td>
                <td>{{ $booking->room_name }}</td>
                <td>{{ $booking->start_date }}</td>
                <td>{{ $booking->payment_method }}</td>
                <td>
                    <span class="badge bg-{{ $booking->status === 'Новая' ? 'secondary' : ($booking->status === 'Мероприятие назначено' ? 'info' : 'success') }}">
                        {{ $booking->status }}
                    </span>
                </td>
                <td>
                    <form action="{{ route('admin.status', $booking) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <select name="status" class="form-select form-select-sm">
                            <option value="Мероприятие назначено" {{ $booking->status === 'Мероприятие назначено' ? 'selected' : '' }}>Мероприятие назначено</option>
                            <option value="Завершено" {{ $booking->status === 'Завершено' ? 'selected' : '' }}>Завершено</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">ОК</button>
                    </form>
                </td>
                <td>{{ $booking->review ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
