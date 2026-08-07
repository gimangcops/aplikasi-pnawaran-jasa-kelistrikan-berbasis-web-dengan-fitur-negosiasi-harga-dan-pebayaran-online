@extends('layouts.admintemplate')

@section('title', 'Konfirmasi Pengajuan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Konfirmasi Pengajuan #{{ $pengajuan->id }}</h4>
        <a href="{{ url('admin/pengajuan') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-pengajuan"
                        type="button">Pengajuan</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-penawaran"
                        type="button">Penawaran</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-negosiasi"
                        type="button">Negosiasi</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-invoice"
                        type="button">Invoice</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pembayaran"
                        type="button">Pembayaran</button>
                </li>
            </ul>
        </div>
        <div class="card-body">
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
@endsection

@section('script')
    <script>
        // Activate tab based on URL fragment (e.g. #negosiasi)
        document.addEventListener('DOMContentLoaded', function() {
            const hash = window.location.hash;
            if (hash && hash !== '#komentar') {
                const trigger = document.querySelector(`[data-bs-target="#tab-${hash.substring(1)}"]`);
                if (trigger) {
                    new bootstrap.Tab(trigger).show();
                }
            }
        });
    </script>
@endsection
