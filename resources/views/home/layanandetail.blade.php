@extends('layouts.home')

@section('content')
    <div class="slider-area">
        <div class="single-slider hero-overly slider-height2 d-flex align-items-center"
            data-background="{{ asset('foto/bg.png') }}">
            <div class="container">
                <div class="row">
                    <div class="col-md-11 offset-xl-1 offset-lg-1 offset-md-1">
                        <div class="hero-caption">
                            <span>Layanan</span>
                            <h2>{{ $layanan->nama_layanan }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    @if ($layanan->foto)
                        <img src="{{ asset('storage/layanan/' . $layanan->foto) }}" class="img-fluid rounded mb-3"
                            alt="{{ $layanan->nama_layanan }}">
                    @endif
                    <h3>{{ $layanan->nama_layanan }}</h3>
                    <p>{{ $layanan->deskripsi }}</p>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow">
                        <div class="card-body">
                            @if ($layanan->harga_mulai)
                                <p class="text-muted mb-1">Harga mulai dari</p>
                                <h4 class="text-primary mb-3">{{ rupiah($layanan->harga_mulai) }}</h4>
                            @endif
                            @auth
                                <a href="{{ url('pengajuan/create?layanan_id=' . $layanan->id) }}"
                                    class="btn more-btn1 w-100">Ajukan Permintaan</a>
                            @else
                                <a href="{{ url('login') }}" class="btn more-btn1 w-100">Login untuk Mengajukan</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
