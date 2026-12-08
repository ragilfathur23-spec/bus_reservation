<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/',
    function () {
        return 'Halo dari Laravel';
    }
);

Route::get('/', function () {
    return view('beranda');
});
