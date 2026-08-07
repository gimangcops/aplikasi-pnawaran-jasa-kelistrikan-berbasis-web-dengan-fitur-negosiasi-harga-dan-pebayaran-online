@extends('layouts.admintemplate')

@section('title', 'Edit Layanan')

@section('content')
    <h4 class="mb-4">Edit Layanan</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ url('admin/layananupdate/' . $layanan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Nama Layanan</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="nama_layanan"
                            value="{{ old('nama_layanan', $layanan->nama_layanan) }}">
                        @error('nama_layanan')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Deskripsi</label>
                    <div class="col-sm-10">
                        <textarea class="form-control" name="deskripsi" rows="4">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Harga Mulai</label>
                    <div class="col-sm-10">
                        <input type="number" class="form-control" name="harga_mulai"
                            value="{{ old('harga_mulai', $layanan->harga_mulai) }}">
                        @error('harga_mulai')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Foto</label>
                    <div class="col-sm-10">
                        @if ($layanan->foto)
                            <img src="{{ asset('storage/layanan/' . $layanan->foto) }}" width="100" class="d-block mb-2 rounded">
                        @endif
                        <input type="file" class="form-control" name="foto" accept="image/*">
                        @error('foto')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary float-end">Simpan</button>
            </form>
        </div>
    </div>
@endsection
