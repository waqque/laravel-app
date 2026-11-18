@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <p>
        <a href="{{ route('posts.index') }}">&larr; Назад к списку</a> |
        <a href="{{ route('api.posts.show', $post->id) }}" target="_blank">JSON (API Resource)</a>
    </p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($post->trashed())
        <div class="error">
            Статья удалена (Soft Delete).
            <form action="{{ route('posts.restore', $post->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Восстановить</button>
            </form>
        </div>
    @endif

    <h1>{{ $post->title }}</h1>
    <p>
        Категория (BelongsTo): <b>{{ $post->category?->name ?? '-' }}</b> |
        Автор (BelongsTo): <b>{{ $post->user?->name ?? '-' }}</b> |
        Просмотры: {{ $post->views }}
    </p>

    <p>{{ $post->content }}</p>

    <p>
        <b>Теги (BelongsToMany):</b>
        @forelse($post->tags as $tag)
            #{{ $tag->name }}
        @empty
            нет
        @endforelse
    </p>

    @if(!$post->trashed())
        <p>
            <a href="{{ route('posts.edit', $post->id) }}">Редактировать</a> |
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        </p>
    @endif

    <hr>

    <h3>Комментарии (MorphMany)</h3>
    @forelse($post->comments as $comment)
        <p><b>{{ $comment->author_name }}:</b> {{ $comment->body }}</p>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse

    <form action="{{ route('posts.comments.store', $post->id) }}" method="POST">
        @csrf
        <p>
            <label>Имя:<br>
                <input type="text" name="author_name">
            </label>
        </p>
        <p>
            <label>Комментарий:<br>
                <textarea name="body" rows="3" cols="40"></textarea>
            </label>
        </p>
        <button type="submit">Добавить комментарий</button>
    </form>
@endsection
