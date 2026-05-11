@extends('layouts.apptamu')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-4">

        <div class="card">
            <div class="card-header text-center">
                <h4>Login</h4>
            </div>

            <div class="card-body">
<form method="POST" action="{{ route('login.user.post') }}">
    @csrf

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <button class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

                {{-- ERROR --}}
                @if(session('error'))
                    <div class="alert alert-danger mt-2">
                        {{ session('error') }}
                    </div>
                @endif

            </div>
        </div>

    </div>
</div>

@endsection