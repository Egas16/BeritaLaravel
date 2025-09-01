@extends('layouts.admin')

@section('content')
    <h1 class="admin-title">Edit Postingan</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Judul</label>
            <input type="text" name="title" id="title" class="form-control"
                   value="{{ old('title', $post->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori</label>
            <select name="category_id" id="category_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>   
        </div>

        <label class="form-label">Tag</label>
        @foreach($tags as $tag)
    <div class="form-check">
        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
               class="form-check-input"
               {{ $post->tags->contains($tag->id) ? 'checked' : '' }}>
        <label class="form-check-label">{{ $tag->name }}</label>
    </div>
@endforeach


        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <br>
            @if ($post->image)
                <img src="{{ asset('uploads/posts/' . $post->image) }}" alt="Gambar" width="200" class="mb-2 rounded">
            @endif
            <input type="file" name="image" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Konten</label>
            <textarea name="konten" id="summernote" class="form-control" rows="5">{{ old('konten', $post->content) }}</textarea>

        </div>
        
        <button type="submit" class="btn btn-add">Update</button>
        <a href="{{ route('posts.index') }}" class="btn btn-back">← Kembali</a>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'konten' );
    </script>
@endsection


