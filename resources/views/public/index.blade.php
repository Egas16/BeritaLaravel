@extends('layouts.app')

@section('content')
<div class="category-container mb-3">

    <div class="mb-4">
    <div class="d-flex no-scrollbar pb-2" style="gap:8px; white-space:nowrap;">
            <a href="{{ route('public.index') }}" 
            class="category-link {{ request('kategori') ? '' : 'active' }}">
            Semua
            </a>
            @foreach($categories as $category)
                <a href="{{ route('public.index', ['kategori' => $category->id]) }}" 
                class="category-link {{ request('kategori') == $category->id ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>
 <div class="mb-4">
        <div class="d-flex no-scrollbar pb-2" style="gap:8px; white-space:nowrap;">
            @foreach($tags as $tag)
                <a href="{{ route('public.index', ['tag' => $tag->id]) }}" 
                   class="category-link {{ request('tag') == $tag->id ? 'active' : '' }}">
                    {{ $tag->name }}
                </a>
            @endforeach
        </div>
    </div>

</div>


    <div class="row g-4">
        @foreach ($posts as $post)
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
                            <span class="badge">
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
                            @forelse($post->tags as $tag)
                                <strong>{{ $tag->name }}</strong>
                            @empty
                                <span class="text-muted">Tidak ada tag</span>
                            @endforelse
                        </h6>

                        <h6 style="line-height:1.3;">
                            Ditulis oleh : {{ $post->user->name ?? '-' }}
                        </h6>
                        
                        <a href="{{ route('public.show', $post->id) }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
