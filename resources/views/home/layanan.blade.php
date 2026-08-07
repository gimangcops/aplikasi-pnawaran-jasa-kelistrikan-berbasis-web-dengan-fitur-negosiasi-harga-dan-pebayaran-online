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
                            <h2>Layanan Kami</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <form method="GET" action="{{ url('layanan') }}" class="mb-4">
                <div class="input-group" style="max-width: 400px;">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Cari layanan..."
                        value="{{ $search }}">
                    <button class="btn btn-search-layanan" type="submit"><i class="fa fa-search"></i></button>
                </div>
            </form>

            <style>
                .btn-search-layanan {
                    padding: 0.375rem 0.9rem;
                    line-height: 1.5;
                    background: #446eaa;
                    color: #fff;
                }

                .btn-search-layanan:hover {
                    background: #35578a;
                    color: #fff;
                }
            </style>

            <div class="row">
                @forelse ($layanans as $layanan)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="card-icon mb-3 text-center">
                                    <i class="fas fa-bolt fa-3x text-warning"></i>
                                </div>
                                <h5 class="card-title">{{ $layanan->nama_layanan }}</h5>
                                <p class="card-text flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($layanan->deskripsi, 100) }}
                                </p>
                                @if ($layanan->harga_mulai)
                                    <p class="fw-bold text-primary mb-2">Mulai dari {{ rupiah($layanan->harga_mulai) }}
                                    </p>
                                @endif
                                <a href="{{ url('layanan/' . $layanan->id) }}" class="btn more-btn1">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">Belum ada layanan tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
