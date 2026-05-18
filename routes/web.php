<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about',['nama' => "Stevin Evelsen 😎", 'NIM' => "1062557", 'Kelas' => "1 TRPL B", 
    'Alamat' => "Sungailiat", 'Pendidikan' => "Politeknik Manufaktur Negeri Bangka Belitung", 'Hobi' => "Bulutangkis 🏸" ]);
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/galeri', function () {
    return view('galeri');
});