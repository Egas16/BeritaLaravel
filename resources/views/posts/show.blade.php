@extends('layouts.admin')

@section('title', 'Detail Postingan')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header text-white" style="background-color: #3E3F29">
            <h4>{{ $post->title }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Kategori:</strong> {{ $post->category->name }}</p>

            <p><strong>Tags:</strong>
                @forelse($post->tags as $tag)
                    <span class="badge bg-info text-dark">{{ $tag->name }}</span>
                @empty
                    <span class="text-muted">Tidak ada tag</span>
                @endforelse
            </p>

            <div class="mb-3">
                <img src="{{ asset('uploads/posts/' . $post->image) }}" class="img-fluid rounded" style="max-height: 300px;">
            </div>

            <div class="border p-3 rounded">
                {!! $post->content !!}
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('posts.index') }}" class="btn btn-back">Kembali</a>
        </div>
    </div>
</div>
@endsection
