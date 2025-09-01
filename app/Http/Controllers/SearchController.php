<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query();

        if ($request->filled('q')) {
            $query->where('title', 'LIKE', '%' . $request->q . '%');
        }

        $posts = $query->latest()->get();

        return view('public.search', compact('posts'));
    }
}
