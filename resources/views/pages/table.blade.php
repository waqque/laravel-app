@extends('layouts.app')

@section('title', 'Таблица данных')

@section('content')
    <h1>Полученные данные</h1>

    @if(empty($submissions))
        <p>Пока нет сохранённых записей.</p>
    @else
        <table>
            <tr>
                <th>№</th>
                <th>Дата</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Сообщение</th>
                <th>Файл</th>
            </tr>
            @foreach($submissions as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['created_at'] ?? '-' }}</td>
                    <td>{{ $item['name'] ?? '-' }}</td>
                    <td>{{ $item['email'] ?? '-' }}</td>
                    <td>{{ $item['message'] ?? '-' }}</td>
                    <td>{{ $item['filename'] ?? '-' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
