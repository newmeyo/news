<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование статьи</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('components.header')

    <main class="container">
        <h1>Редактирование статьи</h1>

        @if($errors->any())
            <div class="article-card" style="color:red;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.texts.update', $text) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div>
                <label for="heading">Заголовок</label>
                <input
                    type="text"
                    id="heading"
                    name="heading"
                    value="{{ old('heading', $text->heading) }}"
                    required
                >
            </div>

            <div>
                <label for="text">Текст статьи</label>
                <textarea
                    id="text"
                    name="text"
                    rows="12"
                    required
                >{{ old('text', $text->text) }}</textarea>
            </div>

            <div>
                <label for="category_id">Категория</label>

                <select name="category_id" id="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $text->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit">Сохранить изменения</button>
        </form>

        <p>
            <a href="{{ route('admin') }}">Вернуться в админ-панель</a>
        </p>
    </main>

    @include('components.footer')

</body>
</html>