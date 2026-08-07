@extends('layouts.home')

@section('content')
    <div class="slider-area">
        <div class="single-slider hero-overly slider-height2 d-flex align-items-center"
            data-background="{{ asset('foto/bg.png') }}">
            <div class="container">
                <div class="row">
                    <div class="col-md-11 offset-xl-1 offset-lg-1 offset-md-1">
                        <div class="hero-caption">
                            <span>Pengajuan</span>
                            <h2>Form Pengajuan Jasa</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-4 p-md-5">
                            <form action="{{ url('pengajuan') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Layanan</label>
                                    <select name="layanan_id" class="form-control wide mb-3" required>
                                        <option value="">Pilih Layanan</option>
                                        @foreach ($layanans as $layanan)
                                            <option value="{{ $layanan->id }}"
                                                {{ old('layanan_id', $selectedLayananId) == $layanan->id ? 'selected' : '' }}>
                                                {{ $layanan->nama_layanan }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('layanan_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Deskripsi Kebutuhan</label>
                                    <textarea name="deskripsi_kebutuhan" class="form-control" rows="4" required>{{ old('deskripsi_kebutuhan') }}</textarea>
                                    @error('deskripsi_kebutuhan')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Alamat Lokasi Pekerjaan</label>
                                    <textarea name="alamat_lokasi" class="form-control" rows="2" required>{{ old('alamat_lokasi') }}</textarea>
                                    @error('alamat_lokasi')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Tanggal Pengajuan</label>
                                        <input type="date" name="tanggal_pengajuan" class="form-control"
                                            value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}" required>
                                        @error('tanggal_pengajuan')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">No. HP</label>
                                        <input type="text" name="no_hp" class="form-control"
                                            value="{{ old('no_hp', auth()->user()->nohp) }}" required>
                                        @error('no_hp')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Lampiran Foto (opsional)</label>
                                    <input type="file" name="lampiran" class="form-control" accept="image/*">
                                    @error('lampiran')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                    <i class="bi bi-send"></i> Kirim Pengajuan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
