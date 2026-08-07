@extends('layouts.admintemplate')

@section('title', 'Dashboard - PT Cahaya Fitri Mandiri Energi')

@section('content')
    <h4 class="mb-4">Dashboard</h4>

    <div class="row">
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-2">
                        <i class="bx bxs-file-blank text-warning" style="font-size: 2.2rem;"></i>
                    </div>
                    <span class="fw-semibold d-block mb-1">Pengajuan Baru</span>
                    <h3 class="card-title mb-0">{{ $jumlahPengajuanBaru }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-2">
                        <i class="bx bxs-message-square-dots text-info" style="font-size: 2.2rem;"></i>
                    </div>
                    <span class="fw-semibold d-block mb-1">Penawaran Berjalan</span>
                    <h3 class="card-title mb-0">{{ $jumlahPenawaranBerjalan }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-2">
                        <i class="bx bxs-receipt text-danger" style="font-size: 2.2rem;"></i>
                    </div>
                    <span class="fw-semibold d-block mb-1">Invoice Belum Lunas</span>
                    <h3 class="card-title mb-0">{{ $jumlahInvoiceBelumLunas }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-2">
                        <i class="bx bxs-group text-success" style="font-size: 2.2rem;"></i>
                    </div>
                    <span class="fw-semibold d-block mb-1">Customer</span>
                    <h3 class="card-title mb-0">{{ $jumlahCustomer }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Pendapatan Bulan Ini</span>
                    <h3 class="card-title text-success">{{ rupiah($pendapatanBulanIni) }}</h3>
                    <small class="text-muted">Dari invoice yang sudah lunas</small>
                </div>
            </div>
        </div>
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statistik Pengajuan 6 Bulan Terakhir</h5>
                </div>
                <div class="card-body">
                    <canvas id="pengajuanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Pengajuan Terbaru</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-static">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanTerbaru as $p)
                        <tr>
                            <td>{{ $p->user->name }}</td>
                            <td>{{ $p->layanan->nama_layanan }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td>{{ $p->status }}</td>
                            <td><a href="{{ url('admin/pengajuan/' . $p->id) }}" class="btn btn-sm btn-primary">Detail</a></td>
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
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('pengajuanChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($bulanLabels),
                        datasets: [{
                            label: 'Jumlah Pengajuan',
                            data: @json($bulanCounts),
                            backgroundColor: 'rgba(54, 162, 235, 0.6)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1,
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
