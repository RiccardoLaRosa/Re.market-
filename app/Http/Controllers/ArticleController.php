<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller implements HasMiddleware
{
    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $article = new Article($validatedData);
        $article->user_id = Auth::id();
        $article->save();

        return redirect()->route('welcome')->with('success', 'Articolo creato con successo!');


    }

    public static function middleware(): array
    {
        return [
            new Middleware('auth', ['only' => ['create', 'store']]),
        ];
    }

        public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(8);
        return view('articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    public function byCategory(Category $category)
    {
        $articles = Article::where('category_id', $category->id)->orderBy('created_at', 'desc')->paginate(8);
        return view('articles.index', compact('articles'));
    }
}
