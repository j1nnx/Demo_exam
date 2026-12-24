@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Мои заявки</h3>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">Подать новую заявку</a>
</div>

@if($bookings->isEmpty())
    <div class="alert alert-info">Вы пока не оставили ни одной заявки.</div>
@else
    <div class="table-responsive">
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>№</th>
                    <th>Помещение</th>
                    <th>Дата начала</th>
                    <th>Оплата</th>
                    <th>Статус</th>
                    <th>Отзыв о качестве мероприятия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->room_name }}</td>
                    <td>{{ $booking->start_date }}</td>
                    <td>{{ $booking->payment_method }}</td>
                    <td>
                        <span class="badge bg-{{ $booking->status === 'Новая' ? 'secondary' : ($booking->status === 'Мероприятие назначено' ? 'info' : 'success') }}">
                            {{ $booking->status }}
                        </span>
                    </td>
                    <td>
                        @if($booking->review)
                            <div class="text-success fst-italic">«{{ $booking->review }}»</div>
                        @else
                            <form action="{{ route('bookings.review', $booking) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="review" class="form-control form-control-sm" placeholder="Оставить отзыв" required>
                                <button type="submit" class="btn btn-sm btn-outline-success">Отправить</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection

