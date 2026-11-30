
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Категории — ТЕХННовости</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('components.header')

    <main class="container">
        <h1>Категории новостей</h1>

        <div class="categories-grid">
            @foreach($categories as $category)
                <a href="{{ route('category', $category) }}" class="category-card">
                    <h2>{{ $category->name }}</h2>
                    <span>Читать новости →</span>
                </a>
            @endforeach
        </div>
    </main>

    @include('components.footer')

</body>
</html>