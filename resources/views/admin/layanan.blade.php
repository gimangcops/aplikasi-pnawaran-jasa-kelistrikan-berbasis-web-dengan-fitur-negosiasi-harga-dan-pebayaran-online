@extends('layouts.admintemplate')

@section('title', 'Daftar Layanan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Daftar Layanan</h4>
        <a href="{{ url('admin/layanantambah') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Tambah Layanan
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table" id="tabel-layanan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Deskripsi</th>
                        <th>Harga Mulai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($layanans as $i => $layanan)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $layanan->nama_layanan }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 60) }}</td>
                            <td>{{ $layanan->harga_mulai ? rupiah($layanan->harga_mulai) : '-' }}</td>
                            <td>
                                <a href="{{ url('admin/layananedit/' . $layanan->id) }}"
                                    class="btn btn-sm btn-success">Edit</a>
                                <form action="{{ url('admin/layananhapus/' . $layanan->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus layanan ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
