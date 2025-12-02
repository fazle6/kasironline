@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
<h2>Edit Produk</h2>

<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="price" value="{{ $product->price }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stock" value="{{ $product->stock }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Gambar (biarkan kosong jika tidak diganti)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" width="100" class="mt-2 rounded">
                @endif
            </div>
            <button type="submit" class="btn btn-success">Update Produk</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</form>
@endsection