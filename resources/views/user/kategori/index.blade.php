@extends('layouts.appuser')

@section('content')

<h3>Data Kategori</h3>

<a href="{{ route('kategori.create') }}" class="btn btn-primary mb-2">Tambah</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama_kategori }}</td>
        <td>
            <a href="{{ route('kategori.edit', $d->id) }}" class="btn btn-warning">Edit</a>

            <form action="{{ route('kategori.destroy', $d->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" onclick="return confirm('Hapus data?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection