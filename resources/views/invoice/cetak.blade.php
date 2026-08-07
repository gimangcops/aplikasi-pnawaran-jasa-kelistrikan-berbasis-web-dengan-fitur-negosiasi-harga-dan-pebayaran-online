<!DOCTYPE html>
<html>

<head>
    <title>Invoice {{ $invoice->nomor_invoice }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            border-bottom: 2px solid #2c5aa0;
            padding-bottom: 10px;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
        }

        .header h1 {
            color: #2c5aa0;
            font-size: 18px;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 10px;
            color: #666;
            margin: 2px 0;
        }

        .invoice-info {
            text-align: right;
        }

        .invoice-info h2 {
            font-size: 16px;
            color: #2c5aa0;
            text-transform: uppercase;
        }

        .box {
            margin-bottom: 16px;
        }

        table.info-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            font-size: 10px;
        }

        table.data-table th {
            background: #f1f5fa;
            color: #2c5aa0;
        }

        tfoot td {
            font-weight: bold;
            background: #f8fbff;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            color: #fff;
            background: {{ $invoice->status === 'Lunas' ? '#28a745' : '#ffc107' }};
        }

        .footer {
            margin-top: 30px;
            font-size: 9px;
            color: #888;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 6px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div>
            <h1>PT Cahaya Fitri Mandiri Energi</h1>
            <p>Bengkong Nusantara, Kav. Harapan Jaya, Gg. Mandiri Blok A3 No. 23/25, Batam</p>
            <p>Telp: 0812-3456-7890 | Email: info@cahayafitrimandiri.co.id</p>
        </div>
        <div class="invoice-info">
            <h2>Invoice</h2>
            <p>{{ $invoice->nomor_invoice }}</p>
            <p>{{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->translatedFormat('d F Y') }}</p>
            <p><span class="status">{{ $invoice->status }}</span></p>
        </div>
    </div>

    <div class="box">
        <table class="info-table">
            <tr>
                <td style="width: 100px;">Ditagihkan kepada</td>
                <td>: <strong>{{ $invoice->penawaran->pengajuan->user->name }}</strong></td>
            </tr>
            <tr>
                <td>No. Penawaran</td>
                <td>: {{ $invoice->penawaran->nomor_penawaran }}</td>
            </tr>
            <tr>
                <td>Layanan</td>
                <td>: {{ $invoice->penawaran->pengajuan->layanan->nama_layanan }}</td>
            </tr>
            <tr>
                <td>Alamat Lokasi</td>
                <td>: {{ $invoice->penawaran->pengajuan->alamat_lokasi }}</td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pekerjaan/Jasa</th>
                <th>Deskripsi</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->penawaran->detailPenawarans as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->nama_pekerjaan }}</td>
                    <td>{{ $d->deskripsi }}</td>
                    <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>Rp {{ number_format($d->total_harga, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align: right;">Total Tagihan</td>
                <td>Rp {{ number_format($invoice->total_tagihan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="box" style="margin-top: 16px;">
        <table class="info-table">
            <tr>
                <td colspan="2"><strong>Pembayaran ditransfer ke:</strong></td>
            </tr>
            <tr>
                <td style="width: 100px;">Bank</td>
                <td>: BCA</td>
            </tr>
            <tr>
                <td>No. Rekening</td>
                <td>: 1234567890</td>
            </tr>
            <tr>
                <td>Atas Nama</td>
                <td>: PT Cahaya Fitri Mandiri Energi</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Invoice ini sah dan diterbitkan oleh sistem PT Cahaya Fitri Mandiri Energi.
    </div>
</body>

</html>
