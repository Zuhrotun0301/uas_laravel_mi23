@extends('layouts.app')

@section('title','Kelola Kategori')

@section('content')
    <h1 class="mb-4">Daftar Kategori</h1>
    <div class="card p-3 mb-4">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div class="input-group">
                <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori" required>
                <button type="submit" class="btn btn-success">Tambah</button>
            </div>
        </form>
    </div>

    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>
                    <td>{{ $cat->nama_kategori }}</td>
                    <td>
                        <form method="POST" action="{{ route('categories.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection