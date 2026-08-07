@extends('layouts.admintemplate')

@section('title', 'Daftar Customer')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Daftar Customer</h4>
        <a href="{{ url('admin/customertambah') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Tambah Customer
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table" id="tabel-customer">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $i => $c)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $c->name }}</td>
                            <td>{{ $c->username }}</td>
                            <td>{{ $c->email }}</td>
                            <td>{{ $c->nohp }}</td>
                            <td>
                                <a href="{{ url('admin/customeredit/' . $c->id) }}" class="btn btn-sm btn-success">Edit</a>
                                <form action="{{ url('admin/customerhapus/' . $c->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus customer ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
