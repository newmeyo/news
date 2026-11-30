<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

@include('components.header')

<main class="container">
    <h1>Регистрация</h1>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Логин</label>
        <input name="login" value="{{ old('login') }}" required>

        <label>Пароль</label>
        <input type="password" name="password" required>

        <label>Повторите пароль</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Зарегистрироваться</button>
    </form>
</main>

@include('components.footer')

</body>
</html>