<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
        ]);

        $validated['user_id'] = auth()->id();

        Article::create($validated);

        return redirect()->route('dashboard')->with('success', 'Articolo creato!');
    }
}