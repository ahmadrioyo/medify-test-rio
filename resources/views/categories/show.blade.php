@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('/categories')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                <div class="card-header">Detail Kategori</div>

                <div class="card-body">
                    <table>
                        <tr>
                            <th>Kategori</th>
                            <td>:</td>
                            <td>{{$category->nama}}</td>
                        </tr>
                        <tr>
                            <th>Kode Kategori</th>
                            <td>:</td>
                            <td>{{$category->kode}}</td>
                        </tr>
                    </table>
                    <a class="btn btn-info" href="{{url('categories/edit')}}/{{$category->id}}">Edit</a>
                    <a class="btn btn-danger" href="{{url('categories/delete')}}/{{$category->id}}" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection