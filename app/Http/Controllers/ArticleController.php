<?php

namespace App\Http\Controllers;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(ArticleRequest $request)
{
    $data = $request->validated();

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('articles', 'public');
    }

    Article::create($data);

    return redirect('/articles');
}

    public function show(string $id)
{
    $article = Article::findOrFail($id);

    return view('articles.show', compact('article'));
}

    public function edit(string $id)
{
    $article = Article::findOrFail($id);

    return view('articles.edit', compact('article'));
}

    public function update(ArticleRequest $request, string $id)
{    
    $article = Article::findOrFail($id);
    
    $article->update($request->validated());

    return redirect('/articles');
}   

    public function destroy(string $id)
{
    $article = Article::findOrFail($id);

    $article->delete();

    return redirect('/articles');
}   
}
#http://127.0.0.1:8000/articles/create