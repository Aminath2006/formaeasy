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



Route::get('/', [dashboardController::class, 'index'])->name('dash');

// CRUD Module
Route::resource('modules', moduleController::class);

// CRUD formation
Route::resource('formations', formationController::class);

// CRUD Cours
Route::resource('cours', CoursController::class);

// CRUD Enseignant
Route::resource('enseignants', EnseignantController::class);



// CRUD Categorie
Route::get('/categories', [Controller::class, 'categories'])->name('categories');
 
// CRUD Inscription
Route::get('/inscrits', [inscritController::class, 'index'])->name('inscrit');




Route::prefix('')->name('auth')->group(function () {
    Route::get('/login', [loginController::class, 'login'])->name('login');
    Route::post('/login', [loginController::class, 'store'])->name('login.store');
});

