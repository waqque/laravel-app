@extends('layouts.app')

@section('title', 'Статьи')

@section('content')
    <h1>Список статей</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <p>
        <a href="{{ route('posts.create') }}">+ Добавить статью</a> |
        Фильтр:
        <a href="{{ route('posts.index', ['filter' => 'all']) }}">Все</a> |
        <a href="{{ route('posts.index', ['filter' => 'published']) }}">Опубликованные (Scope)</a> |
        <a href="{{ route('posts.index', ['filter' => 'popular']) }}">Популярные (Scope)</a> |
        <a href="{{ route('posts.index', ['filter' => 'trashed']) }}">Корзина (SoftDeletes)</a>
    </p>

    @if($posts->isEmpty())
        <p>Статей нет.</p>
    @else
        <table>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Категория (BelongsTo)</th>
                <th>Теги (BelongsToMany)</th>
                <th>Комментарии (MorphMany)</th>
                <th>Действия</th>
            </tr>
            @foreach($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>
                        <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
                        @if($post->trashed())
                            <span>[Удалено]</span>
                        @elseif(!$post->is_published)
                            <span>[Черновик]</span>
                        @endif
                    </td>
                    <td>{{ $post->category?->name ?? '-' }}</td>
                    <td>
                        @foreach($post->tags as $tag)
                            #{{ $tag->name }}
                        @endforeach
                    </td>
                    <td>{{ $post->comments->count() }}</td>
                    <td>
                        <a href="{{ route('posts.show', $post->id) }}">Просмотр</a> |
                        @if($post->trashed())
                            <form action="{{ route('posts.restore', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit">Восстановить</button>
                            </form>
                        @else
                            <a href="{{ route('posts.edit', $post->id) }}">Редактировать</a> |
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Удалить</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
