@extends('layouts.appuser')

@section('title', 'Data User')

@section('content')

<a href="{{ route('user.create') }}" class="btn btn-primary mb-3">Tambah User</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->name }}</td>
        <td>{{ $d->email }}</td>
        <td>{{ $d->role }}</td>
        <td>
            <a href="{{ route('user.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('user.destroy', $d->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection