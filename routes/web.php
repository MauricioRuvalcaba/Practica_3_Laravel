\<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;

Route::get('/', function () {
    return view('welcome');
})->name('index');

// GET /register : Muestra el formulario de registro.
// El método en el controlador debería llamarse 'create'.
Route::get('Registrar', [ImageController::class, 'show'])->name('registrar');

// POST /register : Recibe los datos del formulario y los guarda.
// El método en el controlador debería llamarse 'store'.
Route::post('Registrar', [ImageController::class, 'create'])->name('registrar');

// Ruta para mostrar el formulario de login
Route::get('acceso', [ImageController::class, 'showLogin'])->name('acceso.form');

// Ruta para procesar el login
Route::post('acceso', [ImageController::class, 'validar'])->name('validar');