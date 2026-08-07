@extends('layouts.home')
@section('content')
    <!-- slider Area Start-->
    <div class="slider-area">
        <div class="single-slider hero-overly slider-height2 d-flex align-items-center"
            data-background="{{ asset('foto/bg.png') }}">
            <div class="container">
                <div class="row ">
                    <div class="col-md-11 offset-xl-1 offset-lg-1 offset-md-1">
                        <div class="hero-caption">
                            <span>Tentang Kami</span>
                            <h2>Tentang Kami</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->

    <!-- Make customer Start-->
    <section class="make-customer-area customar-padding fix">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-xl-5 col-lg-6">
                    <div class="customer-img mb-120">
                        <img src="{{ asset('foto/bg.png') }}" class="customar-img1" alt="">
                        <img src="{{ asset('frontend/assets/img/customer/customar2.png') }}" class="customar-img2"
                            alt="">
                        <div class="service-experience heartbeat">
                            <h3>Kontraktor & <br> Supplier Kelistrikan</h3>
                        </div>
                    </div>
                </div>
                <div class=" col-xl-4 col-lg-4">
                    <div class="customer-caption">
                        <span>Tentang Kami</span>
                        <h2>PT Cahaya Fitri Mandiri Energi</h2>
                        <div class="caption-details">
                            <p class="pera-dtails">
                                PT Cahaya Fitri Mandiri Energi adalah perusahaan yang bergerak di bidang kontraktor dan
                                supplier kelistrikan, melayani instalasi, perawatan, dan pengadaan material listrik.
                            </p>
                            <p>
                                Dengan tim teknisi profesional dan berpengalaman, kami siap membantu kebutuhan
                                kelistrikan rumah tinggal, ruko, hingga gedung komersial melalui proses pengajuan dan
                                penawaran harga yang transparan.
                            </p>
                            <a href="{{ url('layanan') }}" class="btn more-btn1">Lihat Layanan Kami <i
                                    class="ti-angle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Make customer End-->
@endsection
