<article class="article-card">
    <h2>{{ $article->heading }}</h2>

    <div class="article-meta">
        <span>Категория: {{ $article->category->name }}</span>
        <span>Автор: {{ $article->author->login }}</span>
    </div>

    <p>{{ $article->text }}</p>
</article>