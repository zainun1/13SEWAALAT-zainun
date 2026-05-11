@extends('layouts.appuser')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">Dashboard Petugas</h3>

    <div class="row">

        <!-- ALAT -->
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Data Alat</h5>
                    <h3>{{ $totalAlat ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- PEMESANAN -->
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Pemesanan</h5>
                    <h3>{{ $totalPemesanan ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- PENYEWA -->
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Penyewa</h5>
                    <h3>{{ $totalPenyewa ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection