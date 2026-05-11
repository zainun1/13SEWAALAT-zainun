@extends('layouts.apptamu')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4">Daftar Kategori</h3>

    <div class="row">

        @forelse($data as $d)
            <div class="col-md-3 mb-3">
                <div class="card p-3 text-center">
                    <h5>{{ $d->nama_kategori }}</h5>
                </div>
            </div>
        @empty
            <p>Tidak ada data kategori</p>
        @endforelse

    </div>

</div>

@endsection