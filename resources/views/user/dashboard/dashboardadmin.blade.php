@extends('layouts.appuser')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">Dashboard Admin</h3>

    <div class="row">

        <!-- TOTAL USER -->
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total User</h5>
                    <h3>{{ $totalUser ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- TOTAL PENYEWA -->
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Penyewa</h5>
                    <h3>{{ $totalPenyewa ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- TOTAL ALAT -->
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Total Alat</h5>
                    <h3>{{ $totalAlat ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- TOTAL ARTIKEL -->
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Total Artikel</h5>
                    <h3>{{ $totalArtikel ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection