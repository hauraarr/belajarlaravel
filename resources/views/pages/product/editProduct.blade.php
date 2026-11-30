
@extends('layouts.master')

@section('content')
<div class="container">
    <h1>Edit Produk</h1>
    <hr>

    <div class="card">
        <div class="card-header">
            Form Edit Produk
        </div>

        <div class="card-body">
            <form action="/product/{{ $data_product->id_product }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name_product" class="form-control"
                        value="{{ old('name_product', $data_product->name_product) }}">
                    @error('name_product')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok Produk</label>
                    <input type="number" name="stock_product" class="form-control"
                        value="{{ old('stock_product', $data_product->stock_product) }}">
                    @error('stock_product')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Produk</label>
                    <input type="number" name="price_product" class="form-control"
                        value="{{ old('price_product', $data_product->price_product) }}">
                    @error('price_product')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="desc_product" class="form-control">{{ old('desc_product', $data_product->desc_product) }}</textarea>
                    @error('desc_product')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <a href="/product" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update Data</button>

            </form>
        </div>
    </div>
</div>
@endsection
