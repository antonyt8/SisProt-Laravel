<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SetorController;
use App\Http\Controllers\ProcessoController;
use App\Http\Controllers\PublicConsultaController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicConsultaController::class, 'index'])->name('consulta.form');
Route::post('/consulta-publica', [PublicConsultaController::class, 'consultar'])->name('consulta.buscar');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/recuperar-senha', [AuthController::class, 'showRecuperarSenha'])->name('senha.request.form');
    Route::post('/recuperar-senha', [AuthController::class, 'solicitarRecuperacaoSenha'])->name('senha.request.send');
    Route::get('/redefinir-senha/{token}', [AuthController::class, 'showRedefinirSenha'])->name('senha.reset.form');
    Route::post('/redefinir-senha', [AuthController::class, 'redefinirSenha'])->name('senha.reset.process');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/processos', [ProcessoController::class, 'index'])->name('processos.index');
    Route::get('/processos/criar', [ProcessoController::class, 'create'])->name('processos.create');
    Route::post('/processos', [ProcessoController::class, 'store'])->name('processos.store');
    Route::get('/processos/{processo}/editar', [ProcessoController::class, 'edit'])->name('processos.edit');
    Route::put('/processos/{processo}', [ProcessoController::class, 'update'])->name('processos.update');
    Route::get('/processos/{processo}/historico', [ProcessoController::class, 'historico'])->name('processos.historico');
    Route::post('/processos/{processo}/finalizar', [ProcessoController::class, 'finalizar'])->name('processos.finalizar');
    Route::delete('/processos/{processo}', [ProcessoController::class, 'destroy'])->name('processos.destroy');
    Route::get('/relatorios/processos.csv', [ProcessoController::class, 'exportCsv'])->name('relatorios.processos.csv');
    Route::get('/relatorios/processos.pdf', [ProcessoController::class, 'exportPdf'])->name('relatorios.processos.pdf');

    Route::get('/dashboard/historico', [DashboardController::class, 'historico'])->name('dashboard.historico');

    Route::get('/admin', [DashboardController::class, 'admin'])
        ->middleware('can:admin-access')
        ->name('admin.panel');

    Route::middleware('can:admin-access')->group(function (): void {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/criar', [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::post('/usuarios/{usuario}/ativar', [UsuarioController::class, 'ativar'])->name('usuarios.ativar');
        Route::post('/usuarios/{usuario}/inativar', [UsuarioController::class, 'inativar'])->name('usuarios.inativar');

        Route::get('/setores', [SetorController::class, 'index'])->name('setores.index');
        Route::get('/setores/criar', [SetorController::class, 'create'])->name('setores.create');
        Route::post('/setores', [SetorController::class, 'store'])->name('setores.store');
        Route::get('/setores/{setor}/editar', [SetorController::class, 'edit'])->name('setores.edit');
        Route::put('/setores/{setor}', [SetorController::class, 'update'])->name('setores.update');
        Route::post('/setores/{setor}/ativar', [SetorController::class, 'ativar'])->name('setores.ativar');
        Route::post('/setores/{setor}/inativar', [SetorController::class, 'inativar'])->name('setores.inativar');
    });
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'app' => 'SisProt Laravel',
    ]);
});
