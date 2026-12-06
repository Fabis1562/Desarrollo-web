<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return "Página desde el controller";
    }
    public function create(){
        return "Página para crear posts";
    }
    public function show($post ){
        return "este es el mensaje {$post}";
    }
}
