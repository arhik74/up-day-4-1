@extends('layouts.app')

@section('title', 'Оформление заявки')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Оформление заявки на курс</div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Курс</label>
                        <select name="course_id" class="form-select" required>
                            <option value="">-- Выберите курс --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }} ({{ $course->type }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Дата начала обучения</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Способ оплаты</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">-- Выберите способ --</option>
                            <option value="Банковская карта">Банковская карта</option>
                            <option value="Онлайн-платёж">Онлайн-платёж</option>
                            <option value="Счёт по реквизитам">Счёт по реквизитам</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить заявку</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Отмена</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection