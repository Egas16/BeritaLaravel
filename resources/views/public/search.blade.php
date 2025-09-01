@extends('layouts.app')

@section('content')
<div class="container">

    <form action="{{ route('public.search') }}" method="GET" class="mb-4 d-flex">
        <input type="text" name="q" value="{{ request('q') }}" 
               class="form-control me-2" placeholder="Cari berita...">
        <button type="submit" class="btn btn-back">Search</button>
    </form> 

    <div class="row g-4">
        @forelse ($posts as $post)
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100 position-relative">
                    @if($post->image)
                        <img src="{{ asset('uploads/posts/'.$post->image) }}" 
                             class="card-img-top" 
                             alt="{{ $post->title }}" 
                             style="height:200px; object-fit:cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200" 
                             class="card-img-top" 
                             alt="No Image" 
                             style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge" >
                                {{ $post->category->name }}
                            </span>
                            <small class="text-muted">
                                {{ $post->created_at->diffForHumans() }}
                            </small>
                        </div>

                        <h6 style="line-height:1.3;">
                            {{ Str::limit($post->title, 60) }}
                        </h6>

                        <h6 style="line-height:1.3;">
                            Ditulis oleh : {{ $post->user->name ?? '-' }}
                        </h6>
                        
                        <a href="{{ route('public.show', $post->id) }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        @empty
            <p>Tidak ada berita ditemukan.</p>
        @endforelse
    </div>
</div>
@endsection
