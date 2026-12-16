<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->take(5)->get();

        return view('dashboard', [
            'user' => auth()->user(),
            'articles' => $articles
        ]);
    }
}