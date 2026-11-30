<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ — ТЕХННовости</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('components.header')

    <main class="container">
        <h1>Административная панель</h1>

        {{-- Сообщения --}}
        @if(session('success'))
            <div class="article-card" style="color:green;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="article-card" style="color:red;">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="article-card" style="color:red;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Пользователи --}}
        <h2>Управление пользователями</h2>

        @forelse($users as $user)
            <article class="article-card">
                <h3>{{ $user->login }}</h3>

                <p>
                    <strong>Имя:</strong>
                    {{ $user->name }}
                </p>

                <p>
                    <strong>Текущая роль:</strong>
                    {{ $user->role->name ?? 'Не назначена' }}
                </p>

                <p>
                    <strong>Статус:</strong>
                    @if($user->is_blocked)
                        <span style="color:red;">Заблокирован</span>
                    @else
                        <span style="color:green;">Активен</span>
                    @endif
                </p>

                {{-- Изменение роли --}}
                @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.role', $user) }}"
                          method="POST"
                          style="margin-bottom:15px;">
                        @csrf
                        @method('PUT')

                        <label for="role-{{ $user->id }}">
                            Изменить роль:
                        </label>

                        <select name="role_id" id="role-{{ $user->id }}">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit">Сохранить роль</button>
                    </form>

                    {{-- Блокировка --}}
                    <form action="{{ route('admin.users.toggleBlock', $user) }}"
                          method="POST">
                        @csrf

                        <button type="submit">
                            {{ $user->is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                        </button>
                    </form>
                @else
                    <p>Это ваш аккаунт администратора.</p>
                @endif
            </article>
        @empty
            <p>Пользователей нет.</p>
        @endforelse
        {{-- Управление категориями --}}
<h2>Управление категориями</h2>

{{-- Добавление категории --}}
<form action="{{ route('admin.categories.store') }}" method="POST">
    @csrf

    <input
        type="text"
        name="name"
        placeholder="Название новой категории"
        required
    >

    <button type="submit">Добавить категорию</button>
</form>

{{-- Список категорий --}}
@forelse($categories as $category)
    <article class="article-card">
        <form action="{{ route('admin.categories.update', $category) }}"
              method="POST">
            @csrf
            @method('PUT')

            <input
                type="text"
                name="name"
                value="{{ $category->name }}"
                required
            >

            <button type="submit">Переименовать</button>
        </form>

        <form action="{{ route('admin.categories.destroy', $category) }}"
              method="POST"
              onsubmit="return confirm('Удалить эту категорию?');">
            @csrf
            @method('DELETE')

            <button type="submit">Удалить категорию</button>
        </form>
    </article>
@empty
    <p>Категорий пока нет.</p>
@endforelse


        {{-- Новости --}}
        <h2>Управление статьями</h2>

        @forelse($texts as $article)
            <article class="article-card">
                <h3>{{ $article->heading }}</h3>

                <p>
                    <strong>Автор:</strong>
                    {{ $article->author->login ?? 'Неизвестен' }}
                </p>

                <p>
                    <strong>Категория:</strong>
                    {{ $article->category->name ?? 'Без категории' }}
                </p>

                <p>{{ $article->text }}</p>

                {{-- Редактирование новости --}}
<a href="{{ route('admin.texts.edit', $article) }}">
    <button type="button">Редактировать</button>
</a>

                {{-- Удаление новости --}}
<form action="{{ route('admin.texts.destroy', $article) }}"
      method="POST"
      onsubmit="return confirm('Вы уверены, что хотите удалить эту статью?');">
    @csrf
    @method('DELETE')

    <button type="submit">Удалить статью</button>
</form>
            </article>
        @empty
            <p>Статей пока нет.</p>
        @endforelse

    </main>

    @include('components.footer')

</body>
</html>