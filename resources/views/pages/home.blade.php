@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <h1>Добро пожаловать!</h1>
    <p>Это учебный проект на фреймворке Laravel.</p>
    <ul>
        <li><a href="{{ route('feedback.create') }}">Заполнить форму (сохранение в JSON)</a></li>
        <li><a href="{{ route('feedback.index') }}">Посмотреть таблицу полученных данных</a></li>
    </ul>
@endsection
