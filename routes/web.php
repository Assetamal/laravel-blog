<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('articles', ArticleController::class);

Route::get('/admin', function () {
    return "Сіз Admin бетіне кірдіңіз!";
});