@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            @if($post->image)
                <img src="{{ asset('uploads/posts/' . $post->image) }}" 
                     class="img-fluid rounded shadow mb-4 w-100" 
                     alt="{{ $post->title }}">
            @endif

            <h1 class="fw-bold mb-3">{{ $post->title }}</h1>

            <div class="d-flex flex-wrap align-items-center mb-3 text-muted" style="gap: 15px;">
                <span><i class="bi bi-person-circle"></i> {{ $post->user->name }}</span>

                <a href="{{ route('public.index', ['kategori' => $post->category->id]) }}" 
                   class="text-decoration-none" style="color : #2d3330ff">
                   <i class="bi bi-folder2"></i> {{ $post->category->name }}
                </a>

                <span><i class="bi bi-calendar-event"></i> {{ $post->created_at->format('d M Y') }}</span>
            </div>

            <div class="content fs-5" style="line-height: 1.8;">
                {!! $post->content !!}
            </div>

            @if($post->tags->count() > 0)
                <div class="mt-4">
                    @foreach($post->tags as $tag)
                        <a href="{{ route('public.index', ['tag' => $tag->id]) }}" 
                           class="badge  text-decoration-none me-1">
                           {{ $tag->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="mt-5">
                <a href="{{ route('public.index') }}" class="btn btn-back">
                    ← Kembali ke Berita
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
