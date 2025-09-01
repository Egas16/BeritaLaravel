<?php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
{
    $categories = Category::all();
    $tags = Tag::all();
    return view('posts.create', compact('categories', 'tags'));
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'category_id' => 'required',
        'tags' => 'required|array',
        'image' => 'required|image|mimes:jpg,jpeg,png',
        'konten' => 'required'
    ]);

    $imageName = time().'.'.$request->image->extension();
    $request->image->move(public_path('uploads/posts'), $imageName);

    $post = Post::create([
        'title' => $request->title,
        'category_id' => $request->category_id,
        'image' => $imageName,
        'content' => $request->konten,
        'user_id' => auth()->id()
    ]);

    $post->tags()->attach($request->tags);

    return redirect()->route('posts.index')->with('success', 'Postingan berhasil dibuat');
}


    public function edit($id)
    {
        $post = Post::with('tags')->findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();
        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post)
{
    $request->validate([
        'title' => 'required',
        'category_id' => 'required',
        'konten' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png',
        'tags' => 'nullable|array'
    ]);

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('uploads/posts'), $imageName);
        $post->image = $imageName;
    }

    $post->title = $request->title;
    $post->category_id = $request->category_id;
    $post->content = $request->konten;
    $post->save();

    $post->tags()->sync($request->tags ?? []);

    return redirect()->route('posts.index')->with('success', 'Post berhasil diupdate');
}


    public function show($id)
    {
        $post = Post::with(['category', 'tags', 'user'])->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post berhasil dihapus');
    }
}
