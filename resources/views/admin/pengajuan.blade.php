@extends('layouts.admintemplate')

@section('title', 'Data Pengajuan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Data Pengajuan</h4>
        <form method="GET" action="{{ url('admin/pengajuan') }}" class="d-flex gap-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach (['Menunggu Konfirmasi', 'Diproses', 'Selesai', 'Ditolak'] as $s)
                    <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table" id="tabel-pengajuan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuans as $i => $p)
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
                            <td>{{ $p->user->name }}</td>
                            <td>{{ $p->layanan->nama_layanan }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td><span class="badge bg-{{ $color }}">{{ $p->status }}</span></td>
                            <td>
                                <a href="{{ url('admin/pengajuan/' . $p->id) }}" class="btn btn-sm btn-primary">
                                    Konfirmasi / Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
