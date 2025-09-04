<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\PrincipalController;

Route::get('/chef', [PrincipalController::class, 'chef']);
Route::get('/card', [PrincipalController::class, 'card']);
Route::get('/profile', [PrincipalController::class, 'profile']);
Route::get('/sobre', [PrincipalController::class, 'sobre']);
Route::get('/contato', [PrincipalController::class, 'contato']);
Route::post('/enviar-contato', [PrincipalController::class, 'enviarContato']);