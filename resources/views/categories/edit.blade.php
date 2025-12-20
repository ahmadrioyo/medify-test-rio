@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('/categories')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                <div class="card-header">
                    Edit Kategori
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ url('/categories/update') }}/{{$category->id}}">
                        @csrf
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="{{$category->nama}}" required>
                        </div>
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode Kategori</label>
                            <input type="text" class="form-control" id="kode" name="kode" value="{{$category->kode}}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Kategori</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection