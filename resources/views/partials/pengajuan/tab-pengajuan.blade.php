@php
    $statusColor = match ($pengajuan->status) {
        'Menunggu Konfirmasi' => 'warning',
        'Diproses' => 'info',
        'Selesai' => 'success',
        'Ditolak' => 'danger',
        default => 'secondary',
    };
@endphp

<div class="d-flex justify-content-between align-items-start mb-3">
    <h5 class="mb-0">Detail Pengajuan</h5>
    <span class="badge bg-label-{{ $statusColor }} fs-6">{{ $pengajuan->status }}</span>
</div>

<table class="table table-borderless table-static">
    <tr>
        <th style="width: 220px;">Nama Customer</th>
        <td>: {{ $pengajuan->user->name }}</td>
    </tr>
    <tr>
        <th>Layanan</th>
        <td>: {{ $pengajuan->layanan->nama_layanan }}</td>
    </tr>
    <tr>
        <th>Deskripsi Kebutuhan</th>
        <td>: {{ $pengajuan->deskripsi_kebutuhan }}</td>
    </tr>
    <tr>
        <th>Alamat Lokasi</th>
        <td>: {{ $pengajuan->alamat_lokasi }}</td>
    </tr>
    <tr>
        <th>Tanggal Pengajuan</th>
        <td>: {{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d F Y') }}</td>
    </tr>
    <tr>
        <th>No. HP</th>
        <td>: {{ $pengajuan->no_hp }}</td>
    </tr>
    @if ($pengajuan->lampiran)
        <tr>
            <th>Lampiran</th>
            <td>:
                <a href="{{ asset('storage/pengajuan/' . $pengajuan->lampiran) }}" target="_blank">Lihat Lampiran</a>
            </td>
        </tr>
    @endif
</table>

@if ($isAdmin && $pengajuan->status === 'Menunggu Konfirmasi')
    <form action="{{ url('admin/pengajuan/' . $pengajuan->id . '/tolak') }}" method="POST"
        onsubmit="return confirm('Tolak pengajuan ini?')">
        @csrf
        @method('PUT')
        <button type="submit" class="btn btn-outline-danger">
            <i class="bx bx-x"></i> Tolak Pengajuan
        </button>
    </form>
    <small class="text-muted d-block mt-2">Untuk menerima, buat penawaran pada tab <strong>Penawaran</strong>.</small>
@endif
