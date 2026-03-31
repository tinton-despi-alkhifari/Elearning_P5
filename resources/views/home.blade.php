@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- HERO -->
<div class="text-center py-5">
    <h1 class="fw-bold">Halo, {{ $nama }}</h1>
    <p class="text-muted">Selamat datang di Dunia Padel</p>
</div>

<!-- CARAOUSEL -->
<div id="carouselExample" class="carousel slide mb-5 shadow rounded overflow-hidden" data-bs-ride="carousel">
  <div class="carousel-inner">

    <div class="carousel-item active position-relative">
      <img src="https://akcdn.detik.net.id/visual/2025/06/17/ilustrasi-olahraga-padel-1750122785189_169.jpeg?w=1200"
           class="d-block w-100 img-carousel">

      <!-- TEXT OVERLAY -->
      <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
          <h2 class="fw-bold">The Padel's Club</h2>
          <p>Main. Kompetisi. Menang.</p>
          <a href="#" class="btn btn-success">Booking Sekarang</a>
      </div>
    </div>

    <div class="carousel-item position-relative">
      <img src="https://cdn.pixabay.com/photo/2021/09/10/06/47/paddle-tennis-6612340_1280.jpg"
           class="d-block w-100 img-carousel">

      <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
          <h2 class="fw-bold">Join Tournament</h2>
          <p>Menangkan hadiah menarik</p>
      </div>
    </div>

  </div>

  <button class="carousel-control-prev" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- FEATURES -->
<div class="row text-center g-4 section mt-4">

    <div class="col-md-4">
        <div class="card p-4 shadow-sm bg-white">
            <h5 class="fw-bold">Booking Lapangan</h5>
            <p class="text-muted">Pesan lapangan padel dengan mudah</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm bg-white">
            <h5 class="fw-bold">Turnamen</h5>
            <p class="text-muted">Ikuti kompetisi & menangkan hadiah menarik</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm bg-white">
            <h5 class="fw-bold">Membership</h5>
            <p class="text-muted">Dapatkan benefit eksklusif</p>
        </div>
    </div>

</div>

@endsection