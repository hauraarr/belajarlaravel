<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// Routing Sapa
Route::get('/sapa', [SapaController::class, 'index']);

// Halaman About
Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Sendy Prayogo',
        'kelas' => 'TSM-00',
        'nim'   => '0123456789',
    ]);
});

// Halaman Contact
Route::view('/contact', 'pages.contact');

// Halaman Welcome
Route::get('/w', function () {
    return view('welcome');
});

// Halaman Beranda
Route::get('/', function () {
    return view('pages.beranda');
});

// Halaman Latihan
Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];

    return view('pages.latihan', [
        'matakuliah' => $matakuliah
    ]);
});

// Routing Product
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product', [ProductController::class, 'store']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// Routing Category
Route::resource('/category', CategoryController::class);
