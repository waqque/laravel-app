@extends('layouts.app')

@section('title', 'Форма обратной связи')

@section('content')
    <h1>Форма обратной связи</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('feedback.store') }}" method="POST">
        @csrf

        <p>
            <label>Имя:<br>
                <input type="text" name="name" value="{{ old('name') }}">
            </label>
        </p>

        <p>
            <label>Email:<br>
                <input type="text" name="email" value="{{ old('email') }}">
            </label>
        </p>

        <p>
            <label>Сообщение:<br>
                <textarea name="message" rows="4" cols="40">{{ old('message') }}</textarea>
            </label>
        </p>

        <button type="submit">Отправить</button>
    </form>
@endsection
