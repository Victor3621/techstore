<?php

declare(strict_types=1);

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

// Redirecionamento da Raiz para os Pedidos
Route::redirect('/', '/pedidos');

// Rotas de Pedidos B2B
Route::prefix('pedidos')->name('pedidos.')->group(function () {
    Route::get('/', [PedidoController::class, 'index'])->name('index');
    Route::get('/{numero}', [PedidoController::class, 'show'])->name('show');
});

// Rotas de Clientes e Perfis Financeiros
Route::prefix('clientes')->name('clientes.')->group(function () {
    Route::get('/', [ClienteController::class, 'index'])->name('index');
});

// CRUD de Produtos Industriais (sem show e destroy)
Route::resource('produtos', ProdutoController::class)->except(['show', 'destroy']);
