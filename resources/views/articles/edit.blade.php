<h1>Мақаланы өңдеу</h1>

<form action="/articles/{{ $article->id }}" method="POST">
    @csrf
    @method('PUT')

    <p>Тақырып</p>
    <input type="text" name="title" value="{{ $article->title }}">

    <br><br>

    <p>Мәтін</p>
    <textarea name="body">{{ $article->body }}</textarea>

    <br><br>

    <button type="submit">Жаңарту</button>
</form>