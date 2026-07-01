<h1>Мақалалар тізімі</h1>

@foreach($articles as $article)

<h3>{{ $article->title }}</h3>

@if($article->image)
    <img src="{{ asset('storage/' . $article->image) }}"
         width="250"
         alt="{{ $article->title }}">
@endif

<p>{{ $article->body }}</p>

<a href="/articles/{{ $article->id }}">
    Толық оқу
</a>

<br><br>

<a href="/articles/{{ $article->id }}/edit">
    Өңдеу
</a>
<form action="/articles/{{ $article->id }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit">
        
    Өшіру
    </button>
</form>

<hr>
#http://127.0.0.1:8000/articles
@endforeach