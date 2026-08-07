@extends('layouts.home')

@section('content')
    <div class="slider-area">
        <div class="single-slider hero-overly slider-height2 d-flex align-items-center"
            data-background="{{ asset('foto/bg.png') }}">
            <div class="container">
                <div class="row">
                    <div class="col-md-11 offset-xl-1 offset-lg-1 offset-md-1">
                        <div class="hero-caption">
                            <span>Riwayat</span>
                            <h2>Riwayat Pengajuan</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ url('pengajuan/create') }}" class="btn more-btn1"><i class="fa fa-plus"></i> Ajukan Baru</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered bg-white align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Layanan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuans as $i => $p)
                            @php
                                $color = match ($p->status) {
                                    'Menunggu Konfirmasi' => 'warning',
                                    'Diproses' => 'info',
                                    'Selesai' => 'success',
                                    'Ditolak' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $p->layanan->nama_layanan }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->translatedFormat('d F Y') }}</td>
                                <td><span class="badge bg-{{ $color }}">{{ $p->status }}</span></td>
                                <td>
                                    <a href="{{ url('pengajuan/' . $p->id) }}" class="btn btn-sm btn-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
