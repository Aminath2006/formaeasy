<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\loginController;
use App\Http\Controllers\dashboard\coursController;
use App\Http\Controllers\dashboard\moduleController;
use App\Http\Controllers\dashboard\etudiantController;
use App\Http\Controllers\dashboard\dashboardController;
use App\Http\Controllers\dashboard\formationController;
use App\Http\Controllers\dashboard\enseignantController;
use App\Http\Controllers\FormationModuleController;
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

// CRUD Categorie
Route::get('/categories', [Controller::class, 'categories'])->name('categories');






// CRUD Inscription
Route::get('/inscrits', [inscritController::class, 'index'])->name('inscrit');

// CRUD Enseignant
Route::get('/enseignants', [enseignantController::class, 'index'])->name('enseignant');

//modules -formation-cours
Route::resource('modules', moduleController::class);
Route::resource('formations', formationController::class);
Route::resource('cours', CoursController::class);
Route::post('/associer-module',[FormationModuleController::class,'associerModule'])->name('associer-module');
Route::post('/dissocier-module',[FormationModuleController::class,'dissocierModule'])->name('dissocier-module');
Route::get('/formation/{id}/modules',[FormationModuleController::class,'getModules'])->name('get-modules');

Route::prefix('')->name('auth')->group(function () {
    Route::get('/login', [loginController::class, 'login'])->name('login');
    Route::post('/login', [loginController::class, 'store'])->name('login.store');
});

