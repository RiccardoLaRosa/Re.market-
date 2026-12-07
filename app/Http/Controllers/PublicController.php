<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PublicController extends Controller
{
    public function home() {
        $articles = Article::take(3)->orderBy('created_at', 'desc')->get();
        return view('welcome', compact('articles'));
    }
}
