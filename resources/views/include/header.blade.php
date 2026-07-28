<header class="header">
    <img src="{{ asset('img/icon-light.svg') }}" alt="logo">
    <nav class="header-nav">
        <a href="{{ route('home') }}">Главная</a>
        <a href="{{ route('application') }}">Заявки</a>
        <a href="{{ route('view') }}">Просмотр</a>
        @if (session('admin') == 1)
            <a href="{{ route('admin') }}">Админ</a>
        @endif
        <a href="{{ route('loguot') }}" class="exit">Выход</a>
    </nav>
</header>