@extends('layouts.appuser')

@section('content')

<a href="{{ route('merk.create') }}" class="btn btn-primary mb-3">Tambah Merk</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Merk</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama_merk }}</td>
        <td>
            <a href="{{ route('merk.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('merk.destroy', $d->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection