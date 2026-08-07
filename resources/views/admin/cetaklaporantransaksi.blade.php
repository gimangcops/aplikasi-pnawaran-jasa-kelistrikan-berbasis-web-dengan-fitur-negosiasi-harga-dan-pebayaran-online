<!DOCTYPE html>
<html>

<head>
    <title>Laporan Transaksi - PT Cahaya Fitri Mandiri Energi</title>
    <style>
        @page {
            size: A4;
            margin: 10mm 10mm 10mm 10mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #333;
            background: #fff;
        }

        .report-container {
            max-width: 210mm;
            margin: 0 auto;
        }

        .report-header {
            border-bottom: 2px solid #2c5aa0;
            padding-bottom: 8px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .company-details h1 {
            color: #2c5aa0;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .company-details p {
            font-size: 9px;
            color: #666;
            margin: 2px 0;
        }

        .report-info {
            text-align: right;
            font-size: 9px;
            color: #666;
        }

        .report-title {
            margin-bottom: 10px;
            text-align: center;
        }

        .report-title h2 {
            font-size: 14px;
            text-transform: uppercase;
            color: #2c5aa0;
            margin-bottom: 4px;
        }

        .report-subtitle {
            font-size: 9px;
            color: #777;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-top: 5px;
            table-layout: fixed;
            word-wrap: break-word;
        }

        .data-table th,
        .data-table td {
            padding: 5px 6px;
            border: 1px solid #dee2e6;
            text-align: left;
            vertical-align: top;
            font-size: 8px;
        }

        .data-table th {
            font-weight: 600;
            text-transform: uppercase;
            background-color: #f1f5fa;
            color: #2c5aa0;
        }

        .data-table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .data-table tbody td:first-child {
            text-align: center;
            color: #2c5aa0;
            font-weight: 600;
            width: 30px;
        }

        tfoot td {
            font-weight: bold;
            color: #2c5aa0;
            padding: 6px;
            background: #f8fbff;
        }

        .report-footer {
            margin-top: 18px;
            border-top: 1px solid #ddd;
            padding-top: 4px;
            font-size: 8px;
            text-align: center;
            color: #888;
        }
    </style>
</head>

<body>
    <div class="report-container">
        <header class="report-header">
            <div class="company-details">
                <h1>PT Cahaya Fitri Mandiri Energi</h1>
                <p>Bengkong Nusantara, Kav. Harapan Jaya, Gg. Mandiri Blok A3 No. 23/25, Batam</p>
                <p>Telp: 0812-3456-7890 | Email: info@cahayafitrimandiri.co.id</p>
            </div>
            <div class="report-info">
                <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
                <p><strong>Waktu:</strong> {{ date('H:i:s') }}</p>
            </div>
        </header>

        <div class="report-title">
            <h2>Laporan Transaksi</h2>
            <p class="report-subtitle">Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d F Y') }} -
                {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}</p>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Customer</th>
                    <th>Layanan</th>
                    <th>Tgl Pengajuan</th>
                    <th>No. Penawaran</th>
                    <th>No. Invoice</th>
                    <th>Status</th>
                    <th>Total Tagihan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengajuans as $key => $p)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->layanan->nama_layanan }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->format('d-m-Y') }}</td>
                        <td>{{ optional($p->penawaran)->nomor_penawaran }}</td>
                        <td>{{ optional(optional($p->penawaran)->invoice)->nomor_invoice }}</td>
                        <td>{{ $p->status }}</td>
                        <td>Rp {{ number_format(optional(optional($p->penawaran)->invoice)->total_tagihan, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="7" style="text-align:right; color:#d43f3a;">Grand Total:</td>
                    <td style="color:#d43f3a;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <footer class="report-footer">
            © {{ date('Y') }} PT Cahaya Fitri Mandiri Energi
        </footer>
    </div>
</body>

</html>
