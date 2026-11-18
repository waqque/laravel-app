@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <h1>Добро пожаловать!</h1>
    <p>Это учебный проект на фреймворке Laravel (v2.0).</p>
    <ul>
        <li><a href="{{ route('posts.index') }}">Статьи (работа с БД, связями, Scopes и SoftDeletes)</a></li>
        <li><a href="{{ route('feedback.create') }}">Заполнить форму (сохранение в JSON)</a></li>
        <li><a href="{{ route('feedback.index') }}">Посмотреть таблицу полученных данных</a></li>
        <li><a href="{{ route('api.posts.index') }}" target="_blank">API ответ в JSON (API Resource)</a></li>
    </ul>
@endsection
