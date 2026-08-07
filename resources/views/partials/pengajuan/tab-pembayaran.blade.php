@php
    $invoice = optional($pengajuan->penawaran)->invoice;
    $pembayaran = optional($invoice)->pembayaran;
@endphp

@if (!$invoice)
    <div class="alert alert-info">Belum ada invoice, pembayaran belum dapat dilakukan.</div>
@else
    @if ($pembayaran)
        @php
            $pbColor = match ($pembayaran->status) {
                'Dikonfirmasi' => 'success',
                'Ditolak' => 'danger',
                default => 'warning',
            };
        @endphp
        <div class="d-flex justify-content-between align-items-start mb-3">
            <h5 class="mb-0">Bukti Pembayaran</h5>
            <span class="badge bg-label-{{ $pbColor }} fs-6">{{ $pembayaran->status }}</span>
        </div>
        <table class="table table-borderless table-static">
            <tr>
                <th style="width: 220px;">Nama Pengirim</th>
                <td>: {{ $pembayaran->nama_pengirim }}</td>
            </tr>
            <tr>
                <th>Bank Pengirim</th>
                <td>: {{ $pembayaran->bank_pengirim }}</td>
            </tr>
            <tr>
                <th>Tanggal Bayar</th>
                <td>: {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <th>Jumlah Dibayar</th>
                <td>: {{ rupiah($pembayaran->jumlah_bayar) }}</td>
            </tr>
            <tr>
                <th>Bukti Transfer</th>
                <td>: <a href="{{ asset('storage/buktibayar/' . $pembayaran->bukti_transfer) }}" target="_blank">Lihat
                        Bukti</a></td>
            </tr>
            @if ($pembayaran->catatan_admin)
                <tr>
                    <th>Catatan Admin</th>
                    <td>: {{ $pembayaran->catatan_admin }}</td>
                </tr>
            @endif
        </table>

        @if ($isAdmin && $pembayaran->status === 'Menunggu Konfirmasi')
            <form action="{{ url('admin/pembayaran/' . $pembayaran->id . '/konfirmasi') }}" method="POST" class="row g-2">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <textarea name="catatan_admin" class="form-control" rows="2" placeholder="Catatan (opsional)"></textarea>
                </div>
                <div class="col-md-6 d-flex align-items-start gap-2">
                    <button type="submit" name="status" value="Dikonfirmasi" class="btn btn-success">
                        <i class="bx bx-check"></i> Konfirmasi Lunas
                    </button>
                    <button type="submit" name="status" value="Ditolak" class="btn btn-outline-danger">
                        <i class="bx bx-x"></i> Tolak
                    </button>
                </div>
            </form>
        @endif

        @if (!$isAdmin && $pembayaran->status === 'Ditolak')
            <p class="text-danger">Bukti pembayaran ditolak, silakan unggah ulang bukti pembayaran yang valid.</p>
        @endif
    @endif

    @if (!$isAdmin && (!$pembayaran || $pembayaran->status === 'Ditolak'))
        <h5 class="mb-3 mt-4">Unggah Bukti Pembayaran</h5>
        <form action="{{ url('invoice/' . $invoice->id . '/pembayaran') }}" method="POST" enctype="multipart/form-data"
            class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label">Nama Pengirim</label>
                <input type="text" name="nama_pengirim" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Bank Pengirim</label>
                <input type="text" name="bank_pengirim" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Bayar</label>
                <input type="date" name="tanggal_bayar" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jumlah Dibayar (Rp)</label>
                <input type="number" name="jumlah_bayar" class="form-control" min="0" step="1"
                    value="{{ $invoice->total_tagihan }}" required>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Bukti Transfer (JPG/PNG)</label>
                <input type="file" name="bukti_transfer" class="form-control" accept="image/*" required>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-upload"></i> Kirim Bukti Pembayaran
                </button>
            </div>
        </form>
    @endif
@endif
