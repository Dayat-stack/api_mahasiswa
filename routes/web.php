<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/mahasiswa');
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa.index');
});
