@extends('layouts.apptamu')

@section('title','Tag')

@section('content')

<h3>Artikel berdasarkan Tag</h3>

<div class="row">
@foreach($artikels ?? [] as $item)
<div class="col-md-4">
    <div class="card mb-3">
        <div class="card-body">
            <h5>{{ $item->judul }}</h5>
            <p>{{ Str::limit($item->isi,100) }}</p>
            <a href="/artikel/{{ $item->id }}" class="btn btn-info btn-sm">Baca</a>
        </div>
    </div>
</div>
@endforeach
</div>

@endsection