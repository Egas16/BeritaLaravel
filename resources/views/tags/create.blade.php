@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Buat Tag</h2>
    <form action="{{ route('tags.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Tag</label>
            <input type="text" name="tag" 
                pattern="^[a-z0-9#_]+$" 
                title="Hanya huruf kecil dan angka, tanpa spasi" 
            required class="form-control">

            @error('tag')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
         <button type="submit" class="btn btn-add">Simpan</button>
        <a href="{{ route('tags.index') }}" class="btn btn-back">← Kembali</a>
    </form>
@endsection
