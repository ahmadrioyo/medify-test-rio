@extends('layouts.app')

@section('content')
<div class="container">
    <div class="form-group mb-2">
        <a href="{{ url('/') }}" class="btn btn-secondary">Kembali ke Menu Utama</a>
    </div>
    <div class="card">
        <div class="card-header">
            Daftar Kategori
            <a href="{{ url('categories/create') }}" class="btn btn-sm btn-primary float-end">Tambah Kategori</a>
        </div>
        <div class="card-body">
            
            <form action="{{ url('categories') }}" method="GET" class="mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="nama" class="form-control" placeholder="Cari Nama Kategori..." value="{{ request('nama') }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="kode" class="form-control" placeholder="Cari Kode Kategori..." value="{{ request('kode') }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-secondary">Filter</button>
                        <a href="{{ url('categories') }}" class="btn btn-warning">Reset</a>
                    </div>
                </div>
            </form>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $index => $cat)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $cat->kode }}</td>
                        <td>{{ $cat->nama }}</td>
                        <td>
                            <a href="{{ url('categories/view/'.$cat->id) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ url('categories/edit/'.$cat->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ url('categories/delete/'.$cat->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection