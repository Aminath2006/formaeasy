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











// CRUD Categorie
Route::get('/categories', [Controller::class, 'categories'])->name('categories');

// CRUD Cours
Route::get('/cours', [coursController::class, 'index'])->name('cours');




// CRUD Inscription
Route::get('/inscrits', [inscritController::class, 'index'])->name('inscrit');

// CRUD Enseignant
Route::get('/enseignants', [enseignantController::class, 'index'])->name('enseignant');


Route::prefix('')->name('auth')->group(function () {
    Route::get('/login', [loginController::class, 'login'])->name('login');
    Route::post('/login', [loginController::class, 'store'])->name('login.store');
});

