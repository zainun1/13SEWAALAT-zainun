@extends('layouts.apptamu')

@section('title','Home')

@section('content')

<div class="jumbotron text-center bg-primary text-white">
    <h1>Sewa Alat online</h1>
    <p>temukan berbagi alat disini , Mudah, Cepat, dan Terpercaya</p>
</div>

<h4>Artikel Terbaru</h4>
<div class="row">

@foreach($artikels ?? [] as $item)
<div class="col-md-4">
    <div class="card mb-3">

        <img src="{{ asset('foto/artikel/'.$item['gambar']) ?? 'https://via.placeholder.com/300' }}" 
             class="card-img-top">

        <div class="card-body">
            <h5>{{ $item['judul'] }}</h5>

            <p>{{ \Illuminate\Support\Str::limit($item['isi'],100) }}</p>

            <a href="{{ url('/artikel/'.$item['slug']) }}" 
               class="btn btn-primary btn-sm">
               Baca
            </a>
        </div>

    </div>
</div>
@endforeach

</div>

@endsection