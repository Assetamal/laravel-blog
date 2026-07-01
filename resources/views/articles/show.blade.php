<h1>{{ $article->title }}</h1>

@if($article->image)
    <img src="{{ asset('storage/' . $article->image) }}" width="400">
@endif

<p>{{ $article->body }}</p>

<a href="/articles">Артқа</a>