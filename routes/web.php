<?php

use App\Http\Controllers\AtendimentoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\HistoricoVacinaController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ProntuarioController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VacinaController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('home');
    });

    // Gestão / Atendente / Gerente (Funcionário)
    Route::middleware('tipo:funcionario')->group(function () {
        Route::get('/usuario/report', [UserController::class, 'report'])->name('usuario.report');
        Route::get('/usuario/chart', [UserController::class, 'chart'])->name('usuario.chart');
        Route::resource('usuario', UserController::class)->except('show');
        Route::post('/usuario/search', [UserController::class, 'search'])->name('usuario.search');

        Route::resource('funcionario', FuncionarioController::class)->except('show');
        Route::post('/funcionario/search', [FuncionarioController::class, 'search'])->name('funcionario.search');

        Route::resource('veterinario', VeterinarioController::class)->except('show');
        Route::post('/veterinario/search', [VeterinarioController::class, 'search'])->name('veterinario.search');

        Route::resource('produto', ProdutoController::class)->except('show');
        Route::post('/produto/search', [ProdutoController::class, 'search'])->name('produto.search');

        Route::get('/pet/report', [PetController::class, 'report'])->name('pet.report');
        Route::get('/pet/chart', [PetController::class, 'chart'])->name('pet.chart');
    });

    // Área Clínica (Veterinário e Administração)
    Route::middleware('tipo:veterinario,funcionario')->group(function () {
        Route::get('/vacina/chart', [VacinaController::class, 'chart'])->name('vacina.chart');
        Route::resource('vacina', VacinaController::class)->except('show');
        Route::post('/vacina/search', [VacinaController::class, 'search'])->name('vacina.search');

        Route::resource('atendimento', AtendimentoController::class)->except('show');
        Route::post('/atendimento/search', [AtendimentoController::class, 'search'])->name('atendimento.search');

        Route::get('/prontuario/report', [ProntuarioController::class, 'report'])->name('prontuario.report');
        Route::resource('prontuario', ProntuarioController::class)->except('show');
        Route::post('/prontuario/search', [ProntuarioController::class, 'search'])->name('prontuario.search');

        Route::resource('historico-vacinas', HistoricoVacinaController::class)
            ->parameters(['historico-vacinas' => 'historico'])
            ->except('show');
        Route::post('/historico-vacinas/search', [HistoricoVacinaController::class, 'search'])->name('historico-vacinas.search');
    });

    // Pets e Histórico (Cliente vê apenas os seus; Funcionário/Veterinário veem todos)
    Route::resource('pet', PetController::class)->except('show');
    Route::post('/pet/search', [PetController::class, 'search'])->name('pet.search');
    Route::get('/pet/{id}/historico', [PetController::class, 'historico'])->name('pet.historico');
});
