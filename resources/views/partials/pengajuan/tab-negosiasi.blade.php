@php
    $penawaran = $pengajuan->penawaran;
    $prefix = $isAdmin ? 'admin/' : '';
    $hargaBerjalan = $penawaran && $penawaran->negosiasis->isNotEmpty()
        ? $penawaran->negosiasis->last()->harga_usulan
        : optional($penawaran)->total_harga;
@endphp

@if (!$penawaran)
    <div class="alert alert-info">Penawaran belum dibuat, negosiasi belum dapat dilakukan.</div>
@else
    <h5 class="mb-3">Riwayat Negosiasi Harga</h5>

    @forelse ($penawaran->negosiasis as $n)
        <div class="d-flex mb-3">
            <div class="flex-grow-1 p-3 rounded {{ $n->user_id === $pengajuan->user_id ? 'bg-label-info' : 'bg-label-warning' }}">
                <div class="d-flex justify-content-between">
                    <strong>{{ $n->user->name }}
                        <span class="badge bg-label-secondary">{{ $n->user_id === $pengajuan->user_id ? 'Customer' : 'Admin' }}</span>
                    </strong>
                    <small class="text-muted">{{ $n->created_at->translatedFormat('d M Y H:i') }}</small>
                </div>
                <div class="fw-bold fs-5 mt-1">{{ rupiah($n->harga_usulan) }}</div>
                @if ($n->catatan)
                    <div class="text-muted">{{ $n->catatan }}</div>
                @endif
                @if ($n->is_kesepakatan)
                    <span class="badge bg-success mt-1">Harga Disepakati</span>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada riwayat negosiasi. Harga penawaran awal: <strong>{{ rupiah($penawaran->total_harga) }}</strong></p>
    @endforelse

    @php
        $lastNegosiasi = $penawaran->negosiasis->last();
        $menungguAdmin = $lastNegosiasi && $lastNegosiasi->user_id === $pengajuan->user_id;
        $customerSudahSetuju = !$isAdmin && $menungguAdmin && $lastNegosiasi->is_kesepakatan;
    @endphp

    @if (!in_array($penawaran->status, ['Disepakati', 'Ditolak']))
        <hr>
        <div class="row g-3">
            @unless ($customerSudahSetuju)
                <div class="col-md-6">
                    <h6>Ajukan Usulan Harga</h6>
                    <form action="{{ url($prefix . 'penawaran/' . $penawaran->id . '/negosiasi') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Usulan Harga (Rp)</label>
                            <input type="number" name="harga_usulan" class="form-control" min="0" step="1"
                                value="{{ $hargaBerjalan }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bx bx-message-alt-dots"></i> Kirim Usulan
                        </button>
                    </form>
                </div>
            @endunless
            <div class="{{ $customerSudahSetuju ? 'col-md-12' : 'col-md-6' }}">
                @if ($isAdmin)
                    <h6>Setujui Harga Saat Ini</h6>
                    <p>Harga berjalan: <strong>{{ rupiah($hargaBerjalan) }}</strong></p>
                    <form action="{{ url($prefix . 'penawaran/' . $penawaran->id . '/setuju') }}" method="POST"
                        onsubmit="return confirm('Setujui harga {{ rupiah($hargaBerjalan) }} dan terbitkan invoice?')">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bx bx-check"></i> Setuju & Buat Invoice
                        </button>
                    </form>
                    <form action="{{ url('admin/penawaran/' . $penawaran->id . '/tolak') }}" method="POST"
                        class="mt-2" onsubmit="return confirm('Tolak penawaran ini?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bx bx-x"></i> Tolak Penawaran
                        </button>
                    </form>
                @else
                    <h6>Harga Berjalan</h6>
                    <p>Harga berjalan: <strong>{{ rupiah($hargaBerjalan) }}</strong></p>
                    @if ($menungguAdmin)
                        @if ($lastNegosiasi->is_kesepakatan)
                            <p class="text-success small">Anda telah menyetujui harga ini. Menunggu admin menerbitkan invoice.</p>
                        @else
                            <p class="text-muted small">Usulan Anda telah dikirim, menunggu respon admin.</p>
                        @endif
                    @else
                        <p class="text-muted small">Setujui harga ini atau ajukan usulan harga baru di sebelah kiri.</p>
                        <form action="{{ url('penawaran/' . $penawaran->id . '/setuju') }}" method="POST"
                            onsubmit="return confirm('Setujui harga {{ rupiah($hargaBerjalan) }}?')">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="bx bx-check"></i> Setuju
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    @endif
@endif
