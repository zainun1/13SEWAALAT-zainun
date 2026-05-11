@extends('layouts.apptamu')

@section('title','Login Penyewa')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-4">

        <div class="card card-success shadow">
            <div class="card-header text-center">
                <h4>Login Penyewa</h4>
            </div>

            <div class="card-body">

                <form method="POST" action="#">
                    @csrf

                    <div class="form-group">
                        <label>username</label>
                        <input type="username" name="username" class="form-control" placeholder="Masukkan username">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password">
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        Login
                    </button>

                </form>

            </div>

            <div class="card-footer text-center">
                <small>Belum punya akun?</small><br>
                <a href="{{ route('register.penyewa') }}">Daftar disini</a>
            </div>
        </div>

    </div>
</div>

@endsection