<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/',
    function () {
        return 'Halo dari Laravel';
    }
);


Route::get('/beranda', [BerandaController::class, 'index']);
