<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Журналист — TechNews</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('components.header')

    <main class="container">
        <h1>Создание статьи</h1>

        @if(session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <div>
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('journalist.store') }}" method="POST">
            @csrf

            <label>Заголовок</label>
            <input type="text" name="heading"
                   value="{{ old('heading') }}" required>

            <label>Категория</label>
            <select name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label>Текст статьи</label>
            <textarea name="text" rows="12" required>{{ old('text') }}</textarea>

            <button type="submit">Опубликовать</button>
        </form>
    </main>

    @include('components.footer')

</body>
</html>