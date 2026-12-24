@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h4>Формирование заявки</h4></div>
            <div class="card-body p-4">
                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Название помещения (аудитория, коворкинг, кинозал и т.д.) *</label>
                        <input type="text" name="room_name" class="form-control" placeholder="Например: Аудитория №1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Желаемая дата и время начала конференции *</label>
                        <input type="text" name="start_date" class="form-control" placeholder="Например: 25.10.2027 10:00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Способ оплаты *</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="при очном посещении">при очном посещении</option>
                            <option value="переводом по системе СБП">переводом по системе СБП</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
