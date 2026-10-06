<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello Laravel dari nim 1234567890';
});

Route::get('/', function () {
    return view('pages.beranda');
});


Route::get('/profil', function () {
    return view('pages.profile' , [
        'nama' => 'prabowo',
        'nim' => '789654',
        'kelas' => '1',
        'status' => 'aktif', 
    ]);
});


