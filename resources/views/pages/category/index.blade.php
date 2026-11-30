
@extends('layouts.master')

@section('content')
<h1>Daftar Kategori</h1>
<hr>

<div class="card">
    <div class="card-header">
        Kategori Kami
    </div>

    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data_category as $category)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $category->category_name }}</td>
                        <td>{{ $category->description }}</td>
                        <td>
                            <button type="button" class="btn btn-warning">Edit</button>
                            <button type="button" class="btn btn-danger">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="text-secondary mb-1">Halaman : 1</p>
        <p class="text-secondary mb-1">Jumlah Data : {{ count($data_category) }}</p>
        <p class="text-secondary mb-0">Data Per Halaman : 5</p>
    </div>
</div>
@endsection
