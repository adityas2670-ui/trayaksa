
@extends('layouts.app')

@section('title', $judul)

@section('content')

<div class="container py-5">

    <h2 class="section-title">{{ $judul }}</h2>

    <p class="text-muted mt-3">
        Halaman {{ $judul }} sedang dalam tahap pengembangan.
    </p>

</div>

@endsection
