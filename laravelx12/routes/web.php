<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SumaController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inicio', function () {
    return view('inicio');
});

//Función index
Route::get('/suma', [SumaController::class, 'index']);

//Función suma
Route::post('/suma', [SumaController::class, 'suma']);

//Productos
Route::get('/productos', [ProductoController::class, 'index']);

