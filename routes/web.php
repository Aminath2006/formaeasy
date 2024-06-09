<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\loginController;
use App\Http\Controllers\dashboard\coursController;
use App\Http\Controllers\dashboard\moduleController;
use App\Http\Controllers\dashboard\inscritController;
use App\Http\Controllers\dashboard\dashboardController;
use App\Http\Controllers\dashboard\formationController;
use App\Http\Controllers\dashboard\enseignantController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::prefix('')->name('dashboard')->group(function () {
    Route::get('/', [dashboardController::class, 'index'])->name('dash');

    // CRUD formation
    Route::get('/formations', [formationController::class, 'index'])->name('formation');
    Route::post('/formation_store', [formationController::class, 'store'])->name('formation.store');
    Route::get('/formations/{id}/edit', [formationController::class, 'edit'])->name('formation.edit');
    Route::put('/formations/{id}', [formationController::class, 'update'])->name('formation.update');
    Route::delete('/formations/{id}', [formationController::class, 'destroy'])->name('formation.destroy');

    // CRUD Categorie
    Route::get('/categories', [Controller::class, 'categories'])->name('categories');

    // CRUD Cours
    Route::get('/cours', [coursController::class, 'index'])->name('cours');

    // CRUD Module
    Route::get('/modules', [moduleController::class, 'index'])->name('module');

    // CRUD Inscription
    Route::get('/inscrits', [inscritController::class, 'index'])->name('inscrit');

    // CRUD Enseignant
    Route::get('/enseignants', [enseignantController::class, 'index'])->name('enseignant');
});

Route::prefix('')->name('auth')->group(function () {
    Route::get('/login', [loginController::class, 'login'])->name('login');
    Route::post('/login', [loginController::class, 'store'])->name('login.store');
});
