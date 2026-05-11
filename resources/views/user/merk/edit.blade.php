@extends('layouts.appuser')

@section('content')

<form action="{{ route('merk.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama Merk</label>
        <input type="text" name="nama_merk" value="{{ $data->nama_merk }}" class="form-control">
    </div>

    <button class="btn btn-primary mt-2">Update</button>
</form>

@endsection