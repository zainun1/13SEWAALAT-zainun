@extends('layouts.apptamu')

@section('title','Register Penyewa')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="card card-warning shadow">
            <div class="card-header text-center">
                <h4>Daftar Penyewa</h4>
            </div>

            <div class="card-body">

                <form method="POST" action="#">
                    @csrf

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama">
                    </div>

                    <div class="form-group">
                        <label>username</label>
                        <input type="username" name="username" class="form-control" placeholder="Masukkan username">
                    </div>

                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="hp" class="form-control" placeholder="Masukkan nomor HP">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-warning btn-block">
                        Daftar
                    </button>

                </form>

            </div>

            <div class="card-footer text-center">
                <small>Sudah punya akun?</small><br>
                <a href="{{ route('login.penyewa') }}">Login disini</a>
            </div>
        </div>

    </div>
</div>

@endsection