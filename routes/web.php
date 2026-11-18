<?php

use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/usuario/report', [UserController::class, 'report'])->name('usuario.report');
Route::get('/usuario/chart', [UserController::class, 'chart'])->name('usuario.chart');
Route::resource('usuario', UserController::class);
Route::post('/usuario/search', [UserController::class, 'search'])->name('usuario.search');

Route::resource('funcionario', FuncionarioController::class);
Route::post('/funcionario/search', [FuncionarioController::class, 'search'])->name('funcionario.search');

Route::resource('veterinario', VeterinarioController::class);
Route::post('/veterinario/search', [VeterinarioController::class, 'search'])->name('veterinario.search');
