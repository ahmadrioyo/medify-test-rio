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
                    <table class="table table-borderless">
                        <tr>
                            <th width="20%">Kategori</th>
                            <td width="5%">:</td>
                            <td>{{$category->nama}}</td>
                        </tr>
                        <tr>
                            <th>Kode Kategori</th>
                            <td>:</td>
                            <td>{{$category->kode}}</td>
                        </tr>
                    </table>

                    <div class="mb-4">
                        <a class="btn btn-info" href="{{url('categories/edit')}}/{{$category->id}}">Edit</a>
                        
                        <a class="btn btn-danger" href="{{url('categories/delete')}}/{{$category->id}}" 
                           onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                        
                        <a href="{{ url('categories/print/' . $category->id) }}" class="btn btn-warning" target="_blank">
                            Export PDF
                        </a>
                    </div>

                    <hr>

                    <h5>List Item dalam Kategori Ini:</h5>
                    <table class="table table-striped table-bordered mt-2">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Item</th>
                                <th>Harga Beli</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($category->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td>{{ $item->stok ?? 0 }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada item dalam kategori ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection