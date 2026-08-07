@extends('layouts.admintemplate')

@section('title', 'Laporan Transaksi')

@section('content')
    <h4 class="mb-4">Laporan Transaksi</h4>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Pengajuan yang Sudah Selesai</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ url('admin/cetaklaporantransaksi') }}" target="_blank" class="row g-2">
                <div class="col-md-4">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="form-control"
                        required>
                </div>
                <div class="col-md-4">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                        class="form-control" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-printer"></i> Cetak Laporan
                    </button>
                </div>
            </form>
            <p class="text-muted mt-3 mb-0">Laporan mencakup seluruh pengajuan dengan status <strong>Selesai</strong>
                (invoice sudah dikonfirmasi lunas) pada rentang tanggal pengajuan yang dipilih.</p>
        </div>
    </div>
@endsection
