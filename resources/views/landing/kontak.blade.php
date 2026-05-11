@extends('layouts.apptamu')

@section('title','Kontak')

@section('content')

<div class="card">
    <div class="card-body">

        <h3>Kontak Kami</h3>

        <form>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control">
            </div>

            <div class="form-group">
                <label>no hp</label>
                <input type="no hp" class="form-control">
            </div>

            <div class="form-group">
                <label>Pesan</label>
                <textarea class="form-control"></textarea>
            </div>

            <button class="btn btn-primary">Kirim</button>
        </form>

    </div>
</div>

@endsection