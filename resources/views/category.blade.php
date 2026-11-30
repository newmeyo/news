<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }} — ТЕХННовости</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('components.header')

    <main class="container">
        <h1>Категория: {{ $category->name }}</h1>

        @forelse($texts as $article)
            <x-article-card :article="$article" />
        @empty
            <p>В этой категории пока нет новостей.</p>
        @endforelse

        {{ $texts->links() }}
    </main>

    @include('components.footer')

</body>
</html>