@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-md-4 mb-2">
        <a href="{{ url('/') }}" class="btn btn-sm btn-secondary">Kembali ke dashboard</a>
    </div>
    <div class="card">
        <div class="card-header">
            Daftar Kategori
            <a href="{{ url('categories/create') }}" class="btn btn-sm btn-primary float-end">Tambah Kategori</a>
        </div>
        <div class="card-body">
            <table class="table table-borderes">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $index => $cat)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $cat->kode }}</td>
                        <td>{{ $cat->nama }}</td>
                        <td>
                            <a href="{{ url('categories/view/'.$cat->id) }}" class="btn btn-info btn-sm">Lihat</a>
                        </td>
                    </tr>
                    @endforeach
            </table>
        </div>
    </div>
</div>
@endsection
