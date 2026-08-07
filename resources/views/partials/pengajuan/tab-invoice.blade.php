@php
    $invoice = optional($pengajuan->penawaran)->invoice;
    $prefix = $isAdmin ? 'admin/' : '';
@endphp

@if (!$invoice)
    <div class="alert alert-info">Invoice belum diterbitkan. Invoice akan otomatis dibuat setelah harga disepakati
        pada tab Negosiasi.</div>
@else
    <div class="d-flex justify-content-between align-items-start mb-3">
        <h5 class="mb-0">Invoice {{ $invoice->nomor_invoice }}</h5>
        <span class="badge bg-label-{{ $invoice->status === 'Lunas' ? 'success' : 'warning' }} fs-6">{{ $invoice->status }}</span>
    </div>

    <table class="table table-borderless table-static">
        <tr>
            <th style="width: 220px;">Tanggal Invoice</th>
            <td>: {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <th>Total Tagihan</th>
            <td>: <strong>{{ rupiah($invoice->total_tagihan) }}</strong></td>
        </tr>
        <tr>
            <th>Transfer ke</th>
            <td>: BCA 1234567890 a.n. PT Cahaya Fitri Mandiri Energi</td>
        </tr>
    </table>

    <a href="{{ url($prefix . 'invoice/' . $invoice->id . '/cetak') }}" target="_blank" class="btn btn-outline-primary">
        <i class="bx bx-printer"></i> Cetak Invoice
    </a>
@endif
