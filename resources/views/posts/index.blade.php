@extends('layouts.admin')

@section('content')
    <h1 class="admin-title">Data Postingan</h1>

    <div class="mb-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-back">← Kembali</a>
        <a href="{{ route('posts.create') }}" class="btn btn-add">+ Tambah Postingan</a>
    </div>

    <div class="table-responsive">
        <table class="table table-admin table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $index => $post)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->category->name ?? '-' }}</td>
                        <td>{{ $post->user->name ?? '-' }}</td>
                        <td>{{ $post->created_at->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data postingan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
