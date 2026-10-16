<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Мой сайт на Laravel')</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 0 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        .success { background: #d4edda; padding: 10px; border: 1px solid #c3e6cb; margin-bottom: 10px; }
        .error { background: #f8d7da; padding: 10px; border: 1px solid #f5c6cb; margin-bottom: 10px; }
    </style>
</head>
<body>

    @include('partials.header')

    <hr>

    <main>
        @yield('content')
    </main>

    <hr>

    @include('partials.footer')

</body>
</html>
