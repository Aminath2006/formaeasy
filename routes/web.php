<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\loginController;
use App\Http\Controllers\ModuleCoursController;
use App\Http\Controllers\dashboard\coursController;
use App\Http\Controllers\FormationModuleController;
use App\Http\Controllers\dashboard\moduleController;
use App\Http\Controllers\dashboard\etudiantController;
use App\Http\Controllers\dashboard\dashboardController;
use App\Http\Controllers\dashboard\formationController;
use App\Http\Controllers\dashboard\enseignantController;
use App\Http\Controllers\FormationModuleCoursController;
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
// Route index dashboard
Route::get('/', [dashboardController::class, 'index'])->name('dash');

// CRUD Module
Route::resource('modules', moduleController::class);

// CRUD formation
Route::resource('formations', formationController::class);

// CRUD Cours
Route::resource('cours', CoursController::class);

//modules -formation
Route::post('/associer-module', [FormationModuleController::class, 'associerModule'])->name('associer-module');
Route::post('/dissocier-module', [FormationModuleController::class, 'dissocierModule'])->name('dissocier-module');
Route::get('/formation/{id}/modules', [FormationModuleController::class, 'getModules'])->name('get-modules');


Route::post('/dissocierCours', [FormationModuleCoursController::class, 'dissocierCours']);
Route::post('/associerCours', [FormationModuleCoursController::class, 'associerCours']);
Route::get('/formations/{formation_id}/modules/{module_id}/cours', [FormationModuleCoursController::class, 'getCours']);


// CRUD Enseignant
Route::resource('enseignants', enseignantController::class);
Route::post('/dissocierCours', [FormationModuleCoursController::class, 'dissocierCours']);
Route::post('/associerCours', [FormationModuleCoursController::class, 'associerCours']);
Route::get('/formations/{formation_id}/modules/{module_id}/cours', [FormationModuleCoursController::class, 'getCours']);

Route::prefix('')->name('auth')->group(function () {
    Route::get('/login', [loginController::class, 'login'])->name('login');
    Route::post('/login', [loginController::class, 'store'])->name('login.store');
});
