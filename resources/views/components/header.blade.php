<header class="header">
    <div class="container header-inner">
        <h1>ТЕХННовости</h1>

        <nav>
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('categories') }}">Категория</a>

            @auth
                @if(auth()->user()->role->name === 'journalist' ||
                    auth()->user()->role->name === 'admin')
                    <a href="{{ route('journalist') }}">Журналист</a>
                @endif

                @if(auth()->user()->role->name === 'admin')
                    <a href="{{ route('admin') }}">Админ</a>
                @endif

                <span>{{ auth()->user()->login }}</span>

                <form action="{{ route('logout') }}"
                      method="POST"
                      style="display:inline">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Войти</a>
                <a href="{{ route('register.form') }}">Регистрация</a>
            @endauth
        </nav>
    </div>
</header>