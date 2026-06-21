<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hotel', [ConsultasController::class, 'verHotel']);
Route::get('/agencias', [ConsultasController::class, 'verAgencias']);
Route::get('/particulares', [ConsultasController::class, 'verParticulares']);
Route::get('/habitaciones', [ConsultasController::class, 'verHabitaciones']);
Route::get('/consulta', [ConsultasController::class, 'consultaAnidada']);