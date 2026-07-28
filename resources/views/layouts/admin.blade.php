@extends('static.main')

@section('title')
    Админ панель
@endsection


@section('contant')
@include('include.header')
    @if (session('flashOk'))
        <div class="flash ok">
            <p>
                {{ session('flashOk') }}
            </p>
        </div>
    @endif
    @foreach ($info as $inf)
        <div class="info-block">
            <div class="block">
                <p>ФИО: {{ $inf->full_name }}</p>
                <p>Номер: {{ $inf->phone }}</p>
                <p>Почта: {{ $inf->email }}</p>
                <p>Курс: {{ $inf->course }}</p>
            </div>
            <div class="block">
                <p>Дата начала: {{ $inf->date }}</p>
                <p>Вид платежа: {{ $inf->payment }}</p>
                <p>Состояние:</p>
                <form action="{{ route('admin.upd') }}" method="post">
                    @csrf
                    <input type="hidden" name="app_id" value="{{ $inf->app_id }}">
                    <select name="type" id="type">
                        <option value="1" {{ $inf->type == 'Новая' ? 'selected' : ''}}>Новая</option>
                        <option value="2" {{ $inf->type == 'Идет обучение' ? 'selected' : ''}}>Идет обучение</option>
                        <option value="3" {{ $inf->type == 'Обучение завершено' ? 'selected' : ''}}>Обучение завершено
                        </option>
                    </select>
                    <button type="submit">Сохранить</button>
                </form>
                
            </div>
        </div>
    @endforeach
    {{ $info->links('pagination::bootstrap-4') }}
@endsection