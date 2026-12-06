<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;

Route::get('/posts',[PostController::class, 'index']);
//Route::get('/',[HomeController::class, 'index']);

/*
Route::get('/posts/{post}', function ($post) {
  return "aqui se muestra el post";
});

Route::get('/posts/{post}/{category?}', function ($post, $category) {
  return "aqui se muestra los comentarios del post {$post} y la categoria {$category}";
});
Route::get('/posts/{post}/{category?}/{comment?}', function ($post, $category, $comment) {
if (category == null && comment == null){
  return "aqui se muestra los comentarios del post {$post}";
} else if (category != null && comment == null){
  return "aqui se muestra los comentarios del post {$post} y la categoria {$category}";
} else {
  return "aqui se muestra los comentarios del post {$post} y la categoria {$category} y el comentario {$comment}";
}
});
*/

