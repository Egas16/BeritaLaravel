<?php
namespace App\Http\Controllers;

use App\Models\Tag; 
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::latest()->get();
        return view('tags.index', compact('tags'));
    }
    
    public function create()
    {
        return view('tags.create');
    }

    public function store(Request $request)
    {
        $request->validate([
        'tag' => ['required','starts_with:#'],
        ], [
            'tag.starts_with' => 'Tag harus diawali dengan tanda pagar (#).'
        ]);


        Tag::create([
            'name' => $request->tag
        ]);

        return redirect()->route('tags.index')->with('success', 'Postingan berhasil dibuat');
    }

    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        return view('tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $request->validate([
        'tag' => ['required','starts_with:#'],
        ], 
        [
            'tag.starts_with' => 'Tag harus diawali dengan tanda pagar (#).'
        ]);
        
         $tag->update([
                'name'=> $request->tag,
            ]);

        return redirect()->route('tags.index')->with('success', 'Post berhasil diupdate');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('tags.index')->with('success', 'Post berhasil dihapus');
    }
}