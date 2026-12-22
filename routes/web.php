<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrilhasController;
use App\Http\Controllers\ConteudosController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrilhaAssociadoController;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('home.index')
        : redirect()->route('login');
});



Route::get('/login', [AuthController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'store'])->name('login.store')->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'tipo:gestor'])->group(function () {

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/trilhas/create', [TrilhasController::class, 'create'])->name('trilhas.create');
    Route::post('/trilhas', [TrilhasController::class, 'store'])->name('trilhas.store');
    Route::get('/trilhas/{trilha}/edit', [TrilhasController::class, 'edit'])->name('trilhas.edit');
    Route::put('/trilhas/{trilha}', [TrilhasController::class, 'update'])->name('trilhas.update');
    Route::delete('/trilhas/{trilha}', [TrilhasController::class, 'destroy'])->name('trilhas.destroy');
    Route::get('/conteudos', [ConteudosController::class, 'index'])->name('conteudos.index');
    Route::get('/conteudos/create', [ConteudosController::class, 'create'])->name('conteudos.create');
    Route::get('/conteudos/{conteudo}/edit', [ConteudosController::class, 'edit'])->name('conteudos.edit');
    Route::post('/conteudos', [ConteudosController::class, 'store'])->name('conteudos.store');
    Route::put('/conteudos/{conteudo}', [ConteudosController::class, 'update'])->name('conteudos.update');
    Route::delete('/conteudos/{conteudo}', [ConteudosController::class, 'destroy'])->name('conteudos.destroy');

    Route::get('/trilhas/{trilha}/associados', [TrilhaAssociadoController::class, 'index'])->name('trilhas.associados.index');
    Route::post('/trilhas/{trilha}/associados', [TrilhaAssociadoController::class, 'store'])->name('trilhas.associados.store');
    Route::delete('/trilhas/{trilha}/associados/{associado}', [TrilhaAssociadoController::class, 'destroy'])->name('trilhas.associados.destroy');

});


Route::middleware(['auth', 'tipo:gestor,associado'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home.index');
    Route::get('/conteudos/{conteudo}', [ConteudosController::class, 'show'])->name('conteudos.show');
    Route::get('/trilhas', [TrilhasController::class, 'index'])->name('trilhas.index');
    Route::get('/trilhas/{trilha}', [TrilhasController::class, 'show'])->name('trilhas.show');
});

