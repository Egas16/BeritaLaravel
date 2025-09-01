@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Edit Kategori</h2>
    <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="category" id="category" class="form-control"
            value="{{ old('category', $category->name) }}" required>
        </div>
         <button type="submit" class="btn btn-add">Update</button>
        <a href="{{ route('categories.index') }}" class="btn btn-back">← Kembali</a>
    </form>
@endsection
