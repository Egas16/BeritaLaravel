@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Buat Postingan</h2>
    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control">
                <option value="">--Pilih Kategori--</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tag</label><br>
            @foreach($tags as $tag)
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"> {{ $tag->name }} <br>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label>Isi Artikel</label>
            <textarea class="form-control" name="konten" rows="5"></textarea>
        </div>

        <button type="submit" class="btn btn-add">Simpan</button>
        <a href="{{ route('posts.index') }}" class="btn btn-back">← Kembali</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'konten' );
    </script>
@endsection
