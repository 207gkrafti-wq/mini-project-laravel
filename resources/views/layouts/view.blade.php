@extends('static.main')

@section('title')
    Просмотр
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

    @if (session('flashOk'))
        <div class="flash ok">
            <p>
                {{ session('flashOk') }};
            </p>
        </div>
    @endif

    <div class="content-form">
        <form action="{{ route('comment.form') }}" method="post">
            @csrf
            <label for="comment">Одзыв</label>
            <textarea name="comment" id="comment" placeholder="Оставьте отзыв"
                maxlength="255">{{ old('comment') }}</textarea>
            <button type="submit">Отправить</button>
        </form>
    </div>
    @foreach ($info as $inf)
        <div class="info-block">
            <div class="block">
                <p>Название курса: {{ $inf->course }}</p>
                <p>Дата начала: {{ $inf->date }}</p>
            </div>
            <div class="block">
                <p>Способ оплаты: {{ $inf->payment }}</p>
                <p>Тип: {{ $inf->type }}</p>
            </div>
        </div>
    @endforeach
    {{ $info->links('pagination::bootstrap-4') }}
@endsection