@extends('layouts.app')

@section('title', 'Новая статья')

@section('content')
    <h1>Добавить статью</h1>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <p>
            <label>Категория:<br>
                <select name="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
        </p>

        <p>
            <label>Заголовок:<br>
                <input type="text" name="title" value="{{ old('title') }}">
            </label>
        </p>

        <p>
            <label>Текст:<br>
                <textarea name="content" rows="5" cols="40">{{ old('content') }}</textarea>
            </label>
        </p>

        <p>
            Теги:<br>
            @foreach($tags as $tag)
                <label>
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"> {{ $tag->name }}
                </label>
            @endforeach
        </p>

        <p>
            <label>
                <input type="checkbox" name="is_published" value="1" checked> Опубликовать
            </label>
        </p>

        <button type="submit">Сохранить</button>
    </form>
@endsection
