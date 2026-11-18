@extends('layouts.app')

@section('title', 'Редактировать статью')

@section('content')
    <h1>Редактировать статью</h1>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Категория:<br>
                <select name="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>
        </p>

        <p>
            <label>Заголовок:<br>
                <input type="text" name="title" value="{{ old('title', $post->title) }}">
            </label>
        </p>

        <p>
            <label>Текст:<br>
                <textarea name="content" rows="5" cols="40">{{ old('content', $post->content) }}</textarea>
            </label>
        </p>

        <p>
            Теги:<br>
            @php $postTagIds = $post->tags->pluck('id')->toArray(); @endphp
            @foreach($tags as $tag)
                <label>
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, $postTagIds) ? 'checked' : '' }}>
                    {{ $tag->name }}
                </label>
            @endforeach
        </p>

        <p>
            <label>
                <input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }}> Опубликовать
            </label>
        </p>

        <button type="submit">Обновить</button>
    </form>
@endsection
