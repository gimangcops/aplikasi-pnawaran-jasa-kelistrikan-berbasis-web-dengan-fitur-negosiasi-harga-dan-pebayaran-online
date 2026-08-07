@php
    $penawaran = $pengajuan->penawaran;
    $prefix = $isAdmin ? 'admin/' : '';
@endphp

@if ($penawaran)
    <div class="d-flex justify-content-between align-items-start mb-3">
        <h5 class="mb-0">Surat Penawaran {{ $penawaran->nomor_penawaran }}</h5>
        <span class="badge bg-label-primary fs-6">{{ $penawaran->status }}</span>
    </div>
    <p class="text-muted">Tanggal Penawaran: {{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->translatedFormat('d F Y') }}</p>

    <a href="{{ url($prefix . 'penawaran/' . $penawaran->id . '/cetak') }}" target="_blank" class="btn btn-outline-primary mb-3">
        <i class="bx bx-printer"></i> Cetak Surat Penawaran
    </a>

    @if ($penawaran->catatan)
        <div class="alert alert-secondary">{{ $penawaran->catatan }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle table-static">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pekerjaan/Jasa</th>
                    <th>Deskripsi</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-end">Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penawaran->detailPenawarans as $i => $detail)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $detail->nama_pekerjaan }}</td>
                        <td>{{ $detail->deskripsi }}</td>
                        <td class="text-end">{{ rupiah($detail->harga_satuan) }}</td>
                        <td class="text-center">{{ $detail->jumlah }}</td>
                        <td class="text-end">{{ rupiah($detail->total_harga) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="5" class="text-end">Total Penawaran</td>
                    <td class="text-end">{{ rupiah($penawaran->total_harga) }}</td>
                </tr>
                @if ($penawaran->total_disepakati !== null)
                    <tr class="fw-bold text-success">
                        <td colspan="5" class="text-end">Total Disepakati</td>
                        <td class="text-end">{{ rupiah($penawaran->total_disepakati) }}</td>
                    </tr>
                @endif
            </tfoot>
        </table>
    </div>
@elseif ($isAdmin && $pengajuan->status !== 'Ditolak')
    <h5 class="mb-3">Buat Surat Penawaran</h5>
    <form action="{{ url('admin/pengajuan/' . $pengajuan->id . '/penawaran') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Catatan Penawaran (opsional)</label>
            <textarea name="catatan" class="form-control" rows="2"></textarea>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle table-static" id="tabel-detail-penawaran">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Pekerjaan/Jasa</th>
                        <th>Deskripsi Pekerjaan/Jasa</th>
                        <th style="width: 150px;">Harga Satuan</th>
                        <th style="width: 90px;">Jumlah</th>
                        <th style="width: 150px;">Total Harga</th>
                        <th style="width: 40px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center nomor-baris">1</td>
                        <td><input type="text" name="nama_pekerjaan[]" class="form-control" required></td>
                        <td><textarea name="deskripsi[]" class="form-control" rows="1"></textarea></td>
                        <td><input type="number" name="harga_satuan[]" class="form-control harga-satuan" min="0"
                                step="1" required></td>
                        <td><input type="number" name="jumlah[]" class="form-control jumlah" min="1" step="1"
                                value="1" required></td>
                        <td><input type="text" class="form-control total-harga" value="Rp 0" readonly></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris">&times;</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center my-3">
            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-tambah-baris">
                <i class="bx bx-plus"></i> Tambah Baris
            </button>
            <div class="fw-bold">Total Penawaran: <span id="grand-total">Rp 0</span></div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bx bx-send"></i> Kirim Penawaran
        </button>
    </form>

    <script>
        (function() {
            const tbody = document.querySelector('#tabel-detail-penawaran tbody');
            const btnTambah = document.getElementById('btn-tambah-baris');
            const grandTotalEl = document.getElementById('grand-total');

            function formatRupiah(angka) {
                return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
            }

            function hitungBaris(row) {
                const harga = parseFloat(row.querySelector('.harga-satuan').value) || 0;
                const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
                row.querySelector('.total-harga').value = formatRupiah(harga * jumlah);
            }

            function hitungGrandTotal() {
                let total = 0;
                tbody.querySelectorAll('tr').forEach(row => {
                    const harga = parseFloat(row.querySelector('.harga-satuan').value) || 0;
                    const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
                    total += harga * jumlah;
                });
                grandTotalEl.textContent = formatRupiah(total);
            }

            function nomorUlang() {
                tbody.querySelectorAll('tr').forEach((row, idx) => {
                    row.querySelector('.nomor-baris').textContent = idx + 1;
                });
            }

            tbody.addEventListener('input', function(e) {
                if (e.target.classList.contains('harga-satuan') || e.target.classList.contains('jumlah')) {
                    hitungBaris(e.target.closest('tr'));
                    hitungGrandTotal();
                }
            });

            tbody.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-hapus-baris')) {
                    if (tbody.querySelectorAll('tr').length > 1) {
                        e.target.closest('tr').remove();
                        nomorUlang();
                        hitungGrandTotal();
                    }
                }
            });

            btnTambah.addEventListener('click', function() {
                const row = tbody.querySelector('tr').cloneNode(true);
                row.querySelectorAll('input, textarea').forEach(input => {
                    if (input.classList.contains('jumlah')) {
                        input.value = 1;
                    } else if (input.classList.contains('total-harga')) {
                        input.value = 'Rp 0';
                    } else {
                        input.value = '';
                    }
                });
                tbody.appendChild(row);
                nomorUlang();
            });
        })();
    </script>
@else
    <div class="alert alert-info">Menunggu penawaran dari admin.</div>
@endif
