@extends('layouts.admin')

@section('content')
    <h1 class="admin-title">Dashboard Admin</h1>
    <p>Selamat datang, {{ Auth::user()->name }}!</p>

    <div class="row">
        <div class="col-md-4">
            <div class="admin-card">
                <h5>Post</h5>
                <p>Kelola berita / postingan</p>
                <a href="{{ route('posts.index') }}" class="btn btn-admin">Kelola</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="admin-card">
                <h5>Tag</h5>
                <p>Kelola tag berita</p>
                <a href="{{ route('tags.index') }}" class="btn btn-admin">Kelola</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="admin-card">
                <h5>Kategori</h5>
                <p>Kelola kategori berita</p>
                <a href="{{ route('categories.index') }}" class="btn btn-admin">Kelola</a>
            </div>
        </div>
    </div>
@endsection
