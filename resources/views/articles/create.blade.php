<h1>Жаңа мақала</h1>

<form action="/articles" method="POST" enctype="multipart/form-data">
    @csrf

    <p>Тақырып:</p>
    <input type="text" name="title">

    <br><br>

    <p>Мәтін:</p>
    <textarea name="body" rows="5" cols="40"></textarea>
    <div>
    <label>Сурет:</label><br>
    <input type="file" name="image">
</div>

<br>

    <br><br>

    <button type="submit">
        Сақтау
    </button>
    @if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
</form>