@extends('layouts.appuser')

@section('title', 'Edit User')

@section('content')

<form action="{{ route('user.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" value="{{ $data->name }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Role</label>
        <select name="role" class="form-control">
            <option value="admin" {{ $data->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="petugas" {{ $data->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>

</form>

@endsection