<header>
    <h2>Мой сайт на Laravel (v2.0)</h2>
    <nav>
        <a href="{{ route('home') }}">Главная</a> |
        <a href="{{ route('posts.index') }}">Статьи (БД)</a> |
        <a href="{{ route('posts.create') }}">+ Добавить статью</a> |
        <a href="{{ route('feedback.create') }}">Форма</a> |
        <a href="{{ route('feedback.index') }}">Таблица данных</a> |
        <a href="{{ route('api.posts.index') }}" target="_blank">API (JSON)</a>
    </nav>
</header>
