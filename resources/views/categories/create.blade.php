@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Buat Kategori</h2>
    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" name="category" class="form-control">
        </div>
         <button type="submit" class="btn btn-add">Simpan</button>
        <a href="{{ route('categories.index') }}" class="btn btn-back">← Kembali</a>
    </form>
@endsection
