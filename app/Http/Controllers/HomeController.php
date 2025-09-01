<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
{
    $query = Post::with(['category', 'tags', 'user']);

    if ($request->has('kategori')) {
        $query->where('category_id', $request->kategori);
    }

    if ($request->has('tag')) {
        $query->whereHas('tags', function($q) use ($request) {
            $q->where('tags.id', $request->tag);
        });
    }

    $posts = $query->latest()->get();
    $categories = Category::all();
    $tags = Tag::all();

    return view('public.index', compact('posts', 'categories', 'tags'));
}

    public function show($id)
    {
        $post = Post::with(['category', 'tags'])->findOrFail($id);
        return view('public.show', compact('post'));
    }
}
