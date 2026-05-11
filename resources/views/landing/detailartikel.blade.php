@extends('layouts.apptamu')

@section('title',$artikel->judul ?? 'Detail')

@section('content')

<div class="card">
    <div class="card-body">

        <h2>{{ $artikel->judul }}</h2>

        <img src="{{ $artikel->gambar ?? '' }}" class="img-fluid mb-3">

        <p>{!! $artikel->isi !!}</p>

    </div>
</div>

@endsection