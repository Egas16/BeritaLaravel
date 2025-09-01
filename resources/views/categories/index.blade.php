@extends('layouts.admin')

@section('content')
    <h1 class="admin-title">Data Kategori</h1>

    <div class="mb-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-back">← Kembali</a>
        <a href="{{ route('categories.create') }}" class="btn btn-add ">+ Tambah Kategori</a>
    </div>

    <div class="table-responsive">
        <table class="table table-admin table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $category->name }}</td> 
                        <td>
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td> 
                    </tr>
                    
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data Kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
