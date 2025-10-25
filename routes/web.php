<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoWebController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/home', [ProdutoWebController::class, 'index'])->name('produto.index');
Route::get('/create', [ProdutoWebController::class, 'create'])->name('produto.create');
Route::post('/store', [ProdutoWebController::class, 'store'])->name('produto.store');
Route::get('/edit/{id}', [ProdutoWebController::class, 'edit'])->name('produto.edit');
Route::post('/update/{id}', [ProdutoWebController::class, 'update'])->name('produto.update');
Route::get('/delete/{id}', [ProdutoWebController::class, 'destroy'])->name('produto.destroy');