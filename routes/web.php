<?php

use App\Http\Controllers\ComptabiliterController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\loginController;
use App\Http\Controllers\dashboard\coursController;
use App\Http\Controllers\dashboard\moduleController;
use App\Http\Controllers\dashboard\EtudiantController;
use App\Http\Controllers\dashboard\dashboardController;
use App\Http\Controllers\dashboard\formationController;
use App\Http\Controllers\dashboard\enseignantController;
use App\Http\Controllers\FormationModuleController;
use App\Http\Controllers\AjaxController;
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
Route::post('/associer-module',[FormationModuleController::class,'associerModule'])->name('associer-module');
Route::post('/dissocier-module',[FormationModuleController::class,'dissocierModule'])->name('dissocier-module');
Route::get('/formation/{id}/modules',[FormationModuleController::class,'getModules'])->name('get-modules');


// CRUD Etudiant
Route::resource('etudiants', EtudiantController::class);
Route::post('/add/module/etudiant', [AjaxController::class,'addEtudiantModule'])->name('add-etudiant-module');
Route::post('/modules/formation',[AjaxController::class,'listeModule'])->name('get-modules-formation');
Route::post('/ajax/modules/formation',[AjaxController::class,'AjaxgetModuleFormation'])->name('ajax-get-modules-formation');
Route::get('/etudiant/modules/formation/{id}',[AjaxController::class,'getEtudiantModule'])->name('get-etudiant-modules-formation');
Route::get('/comptabiliter/{id}',[AjaxController::class,'getConptabiliter'])->name('get-comptabiliter');


// CRUD Enseignant
Route::resource('enseignants', enseignantController::class);

//comptabiliter
Route::get('/etudiant/comptabiliter/{id}',[ComptabiliterController::class,'getcomptabiliter'])->name('get-comptabilite-etudiant');
Route::post('/save/comptabilite/etudiant', [ComptabiliterController::class,'saveComptabillite'])->name('save-comptabilite-etudiant');
Route::get('/details/comptabiliter/{id}',[AjaxController::class,'getDetailsComptabiliter'])->name('get-details-comptabiliter');

Route::prefix('')->name('auth')->group(function () {
    Route::get('/login', [loginController::class, 'login'])->name('login');
    Route::post('/login', [loginController::class, 'store'])->name('login.store');
});
