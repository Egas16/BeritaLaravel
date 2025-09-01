<?php
namespace App\Http\Controllers;

use App\Models\Category; 
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('categories.index', compact('categories'));
    }
    
    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
        'category' => 'required'
        ]);

        Category::create([
            'name' => $request->category
        ]);

        return redirect()->route('categories.index')->with('success', 'Postingan berhasil dibuat');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
        'category' => 'required'
        ]);
        
         $category->update([
                'name'=> $request->category,
            ]);

        return redirect()->route('categories.index')->with('success', 'Post berhasil diupdate');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Post berhasil dihapus');
    }
}