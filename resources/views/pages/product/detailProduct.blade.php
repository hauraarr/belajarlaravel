@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Detail Produk</h2>

    <p>Nama Produk: {{ $data_product->name_product }}</p>
    <p>Stok Produk: {{ $data_product->stock_product }}</p>
    <p>Harga Produk: {{ $data_product->price_product }}</p>
    <p>Deskripsi Produk: {{ $data_product->desc_product }}</p>

    <a href="/product">Kembali</a>
</div>
@endsection