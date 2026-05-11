@extends('layouts.appuser')

@section('content')

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('merk.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Nama Merk</label>
        <input type="text" name="nama_merk" class="form-control">
    </div>

    <button class="btn btn-success mt-2">Simpan</button>
</form>

@endsection