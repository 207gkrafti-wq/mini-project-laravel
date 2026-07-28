@extends('static.main')

@section('title')
    Заявки
@endsection


@section('contant')
@include('include.header')
    @if ($errors->any())
        <div class="flash err">
            <p>
                @foreach ($errors->all() as $error)
                    {{ $error }};
                @endforeach
            </p>
        </div>
    @endif
    @if (session('flashErr'))
        <div class="flash err">
            <p>
                {{ session('flashErr') }};
            </p>
        </div>
    @endif
    @if (session('flashOk'))
        <div class="flash ok">
            <p>
                {{ session('flashOk') }};
            </p>
        </div>
    @endif
    <div class="content-form">
        <form action="{{ route('application.form') }}" method="post">
            @csrf
            <label for="course">Название курса</label>
            <input type="text" name="course" id="course" placeholder="Название курса" value="{{ old('course') }}">
            <label for="date">Дата начала</label>
            <input type="date" name="date" id="date" value="{{ old('date') }}" min="{{ date('Y-m-d', time()) }}">
            <label for="payment">Способ оплаты</label>
            <label for="payment">
                <div>
                    <input type="radio" name="payment" id="payment" value="1" {{ old('payment') == 1 ? 'checked' : ''}}> Наличные
                </div>
                <div>
                    <input type="radio" name="payment" id="payment" value="2" {{ old('payment') == 2 ? 'checked' : ''}}> Перевод по номеру
                </div>
            </label>
            <button type="submit">Отправить</button>
        </form>
    </div>
@endsection