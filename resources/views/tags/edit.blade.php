@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Edit Tag</h2>
    <form action="{{ route('tags.update', $tag->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tag</label>
            <input type="text" name="tag" id="tag" class="form-control"
            value="{{ old('tag', $tag->name) }}" required>
            @error('tag')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
         <button type="submit" class="btn btn-add">Update</button>
        <a href="{{ route('tags.index') }}" class="btn btn-back">← Kembali</a>
    </form>
@endsection
