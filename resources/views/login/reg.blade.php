@extends('static.main')

@section('title')
    Регистрация
@endsection

@section('contant')
    @if ($errors->any())
        <div class="flash err">
            <p>
                @foreach ($errors->all() as $error)
                    {{ $error }};
                @endforeach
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
        <form action="{{ route('reg.form') }}" method="post">
            @csrf
            <label for="full_name">ФИО</label>
            <input type="text" name="full_name" id="full_name" placeholder="ФИО" value="{{ old('full_name') }}">
            <label for="login">Логин</label>
            <input type="text" name="login" id="login" placeholder="Логин" value="{{ old('login') }}">
            <label for="email">Email</label>
            <input type="text" name="email" id="email" placeholder="email" value="{{ old('email') }}">
            <label for="phone">Телефон</label>
            <input type="tel" name="phone" id="phone" placeholder="Телефон" value="{{ old('phone') }}">
            <label for="password">Пароль</label>
            <input type="password" name="password" id="password" placeholder="Пароль">
            <label for="password_confirmation">Повтор пароля</label>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Повтор пароля">
            <p>Уже зарегистрированы? <a href="{{ route('log') }}">Вход</a></p>
            <button type="submit">Зарегистрироваться</button>
        </form>
    </div>
    <script src="{{ asset('js/jquery-4.0.0.js') }}"></script>
    <script src="{{ asset('js/jquery.mask.min.js') }}"></script>
    <script>
        $('#phone').mask('8(000)000-00-00')
    </script>
@endsection