@extends('layouts.home')

@section('content')
    <div class="slider-area">
        <div class="single-slider hero-overly slider-height2 d-flex align-items-center"
            data-background="{{ asset('foto/bg.png') }}">
            <div class="container">
                <div class="row">
                    <div class="col-md-11 offset-xl-1 offset-lg-1 offset-md-1">
                        <div class="hero-caption">
                            <span>Riwayat Pengajuan</span>
                            <h2>Detail Pengajuan #{{ $pengajuan->id }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="container">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tab-pengajuan">Pengajuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-penawaran">Penawaran</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-negosiasi">Negosiasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-invoice">Invoice</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-pembayaran">Pembayaran</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-4">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-pengajuan">
                            @include('partials.pengajuan.tab-pengajuan')
                        </div>
                        <div class="tab-pane fade" id="tab-penawaran">
                            @include('partials.pengajuan.tab-penawaran')
                        </div>
                        <div class="tab-pane fade" id="tab-negosiasi">
                            @include('partials.pengajuan.tab-negosiasi')
                        </div>
                        <div class="tab-pane fade" id="tab-invoice">
                            @include('partials.pengajuan.tab-invoice')
                        </div>
                        <div class="tab-pane fade" id="tab-pembayaran">
                            @include('partials.pengajuan.tab-pembayaran')
                        </div>
                    </div>
                </div>
            </div>

            @include('partials.pengajuan.komentar')
        </div>
    </section>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            const hash = window.location.hash;
            if (hash && hash !== '#komentar') {
                $('a[href="#tab-' + hash.substring(1) + '"]').tab('show');
            }
        });
    </script>
@endsection
