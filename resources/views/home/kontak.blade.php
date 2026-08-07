@extends('layouts.home')
@section('content')
    <div class="slider-area">
        <div class="single-slider hero-overly slider-height2 d-flex align-items-center"
            data-background="{{ asset('foto/bg.png') }}">
            <div class="container">
                <div class="row">
                    <div class="col-md-11 offset-xl-1 offset-lg-1 offset-md-1">
                        <div class="hero-caption">
                            <span>Kontak</span>
                            <h2>Kontak</h2>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>
    <!-- slider Area End-->

    <!-- Contact Section Start -->
    <section class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-12 mb-4">
                    <h2 class="contact-title">Maps</h2>
                </div>

                <!-- Map -->
                <div class="col-lg-8 mb-4">
                    <div class="shadow-sm rounded overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7978.048858602632!2d104.03523034554637!3d1.1430065587089027!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d989bb5f4ee38f%3A0xb4d2055e85c45aa1!2sBengkong%20Nusantara%2C%20kavling%20harapan%20jaya!5e0!3m2!1sid!2sid!4v1783151017674!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 offset-lg-1">
                    <div class="media contact-info mb-4">
                        <span class="contact-info__icon"><i class="ti-tablet"></i></span>
                        <div class="media-body">
                            <h3>0812-3456-7890</h3>
                        </div>
                    </div>
                    <div class="media contact-info mb-4">
                        <span class="contact-info__icon"><i class="ti-email"></i></span>
                        <div class="media-body">
                            <h3>info@cahayafitrimandiri.co.id</h3>
                        </div>
                    </div>
                    <div class="media contact-info">
                        <span class="contact-info__icon"><i class="ti-home"></i></span>
                        <div class="media-body">
                            <h3>Bengkong Nusantara, Kav. Harapan Jaya, Gg. Mandiri Blok A3 No. 23/25, Batam</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
