@extends('layouts.app')

@section('title', 'Home')

@section('content')

<h1 class="text-center">Halo, {{ $nama }}</h1>

<!-- Carousel -->
<div id="carouselExample" class="carousel slide mt-4">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://via.placeholder.com/800x300" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="https://via.placeholder.com/800x300/ff7f7f" class="d-block w-100">
    </div>
  </div>
</div>

@endsection