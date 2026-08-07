@extends('layouts.home')
@section('content')
    <!-- slider Area Start-->
    <div class="slider-area ">
        <!-- Mobile Menu -->
        <div class="slider-active dot-style">
            <div class="single-slider hero-overly slider-height d-flex align-items-center"
                data-background="{{ asset('foto/bg.png') }}">
                <div class="container">
                    <div class="row justify-content-center text-center">
                        <div class="col-xl-9">
                            <div class="h1-slider-caption">
                                <h1 data-animation="fadeInUp" data-delay=".4s">
                                    Selamat Datang di <br> PT Cahaya Fitri Mandiri Energi
                                </h1>
                                <h3 data-animation="fadeInDown" data-delay=".4s">
                                    Kontraktor & Supplier Kelistrikan Terpercaya untuk Hunian dan Bisnis Anda
                                </h3>
                                <a href="{{ url('layanan') }}" class="btn more-btn1 mt-3">Lihat Layanan Kami <i
                                        class="ti-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Keunggulan Start -->
    <div class="booking-area">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-12">
                    <div class="container my-5">
                        <div class="row">
                            <!-- Card 1 -->
                            <div class="col-md-4 mb-4">
                                <div class="card shadow h-100 text-center p-4">
                                    <div class="card-icon mb-3">
                                        <i class="fas fa-bolt fa-4x text-warning"></i>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">Instalasi Kelistrikan</h5>
                                        <p class="card-text">
                                            Pemasangan instalasi listrik rumah, ruko, hingga gedung sesuai standar
                                            keselamatan.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2 -->
                            <div class="col-md-4 mb-4">
                                <div class="card shadow h-100 text-center p-4">
                                    <div class="card-icon mb-3">
                                        <i class="fas fa-tools fa-4x text-danger"></i>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">Perawatan & Perbaikan</h5>
                                        <p class="card-text">
                                            Layanan perawatan berkala dan perbaikan panel listrik oleh teknisi
                                            berpengalaman.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 3 -->
                            <div class="col-md-4 mb-4">
                                <div class="card shadow h-100 text-center p-4">
                                    <div class="card-icon mb-3">
                                        <i class="fas fa-shopping-basket fa-4x text-primary"></i>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">Supplier Material</h5>
                                        <p class="card-text">
                                            Penyediaan kabel, panel, dan komponen kelistrikan berkualitas dengan harga
                                            bersaing.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Keunggulan End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Keunggulan End -->

    <!-- Tentang Kami Start -->
    <section class="make-customer-area customar-padding fix">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-xl-5 col-lg-6">
                    <div class="customer-img mb-120">
                        <center>
                            <img src="{{ asset('foto/bg.png') }}" class="customar-img1" alt="">
                            <img src="{{ asset('frontend') }}/assets/img/customer/customar2.png" class="customar-img2"
                                alt="">
                            <div class="service-experience heartbeat">
                                <h3>Solusi Kelistrikan <br> Profesional</h3>
                            </div>
                        </center>
                    </div>
                </div>

                <div class=" col-xl-4 col-lg-4">
                    <div class="customer-caption">
                        <span>Tentang Kami</span>
                        <h2>Mitra Kelistrikan Terpercaya untuk Setiap Kebutuhan</h2>

                        <div class="caption-details">
                            <p class="pera-dtails">
                                PT Cahaya Fitri Mandiri Energi bergerak di bidang kontraktor dan supplier kelistrikan
                                dengan tenaga ahli berpengalaman.
                            </p>
                            <p>
                                Ajukan kebutuhan jasa kelistrikan Anda dan dapatkan penawaran harga yang dapat
                                dinegosiasikan langsung dengan tim kami.
                            </p>
                            <a href="{{ url('tentang') }}" class="btn more-btn1">Pelajari Lebih Lanjut <i
                                    class="ti-angle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Tentang Kami End -->
@endsection
