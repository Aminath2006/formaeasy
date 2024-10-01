<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\dashboard\AjaxController;
use App\Http\Controllers\dashboard\BulletinController;
use App\Http\Controllers\dashboard\CertificationController;
use App\Http\Controllers\dashboard\ComptabiliterController;
use App\Http\Controllers\dashboard\CoursController;
use App\Http\Controllers\dashboard\CritereValidationController;
use App\Http\Controllers\dashboard\DashboardController;
use App\Http\Controllers\dashboard\EmargementController;
use App\Http\Controllers\dashboard\EpreuveController;
use App\Http\Controllers\dashboard\EtudiantController;
use App\Http\Controllers\dashboard\FichierController;
use App\Http\Controllers\dashboard\FormationController;
use App\Http\Controllers\dashboard\FormationModuleController;
use App\Http\Controllers\dashboard\FormationModuleCoursController;
use App\Http\Controllers\dashboard\FormationModuleCoursPersonnelController;
use App\Http\Controllers\dashboard\GestionEmploieDuTemps;
use App\Http\Controllers\dashboard\JourController;
use App\Http\Controllers\dashboard\ModuleController;
use App\Http\Controllers\dashboard\Note_Formule_Controller;
use App\Http\Controllers\dashboard\NoteEtudiantController;
use App\Http\Controllers\dashboard\NoteEtudiantLMD;
use App\Http\Controllers\dashboard\PaiementController;
use App\Http\Controllers\dashboard\PdfNoteEtudiant;
use App\Http\Controllers\dashboard\PersonnelController;
use App\Http\Controllers\dashboard\PlannificationController;
use App\Http\Controllers\dashboard\PointDeLaJournerController;
use App\Http\Controllers\dashboard\PresenceController;
use App\Http\Controllers\dashboard\ProfileController;
use App\Http\Controllers\dashboard\ReductionController;
use App\Http\Controllers\dashboard\RessourceController;
use App\Http\Controllers\dashboard\RoleController;
use App\Http\Controllers\dashboard\SalleController;
use App\Http\Controllers\dashboard\UEController;
use App\Http\Controllers\dashboard\UserController;
use Illuminate\Support\Facades\Route;

//use App\Http\Controllers\dashboard\ComptabiliteController;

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

Route::get('/login', function () {
    return view('auth.login');
});
// Route::middleware(['auth', 'active'])->group(function () {
//     Route::get('/home', [dashboardController::class, 'index'])->name('home');
//     // Ajoutez toutes les autres routes protégées ici
// });
Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware(['auth', 'verified', 'active']);
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    Route::get('/profil/view', [ProfileController::class, 'edit_view'])->name('profile.view');
    Route::patch('/profile/edit', [ProfileController::class, 'update_view_profile'])->name('profile.edit');

    Route::get('/profile/inforamtion/edit', [ProfileController::class, 'information'])->name('profile.information');
    Route::put('/profile/information/edit', [ProfileController::class, 'updateInformation'])->name('information.update');


    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Module
    Route::post('/generer/pdf/cours/modules/formation', [FormationModuleCoursController::class, 'genererPdfCoursByModule'])->name('generer-pdf-cours-by-moduless')->middleware(['permission:modifier-module']);
    Route::resource('modules', ModuleController::class)->middleware(['permission:ajouter-module'])->middleware(['permission:modifier-module'])->middleware(['permission:supprimer-module']);
    Route::get('/modules/{moduleId}/formation', [FormationModuleCoursController::class, 'getFormationByModule'])->name('get-formation-by-module')->middleware(['permission:modifier-module']);
    Route::get('formation/modules/cours', [FormationModuleCoursController::class, 'getCoursByModule'])->name('modules.cours')->middleware(['permission:modifier-module']);
    Route::post('/add/cours/module/formation', [FormationModuleCoursController::class, 'addCoursByModules'])->name('add-cours-by-modules')->middleware(['permission:modifier-module']);
    Route::get('/get-cours-Add-by-module/', [FormationModuleCoursController::class, 'getCoursAddByModules'])->name('get_cours_Add_by_module')->middleware(['permission:modifier-module']);
    Route::post('/update-coefficient', [FormationModuleCoursController::class, 'updateCoefficient'])->name('update-coefficient')->middleware(['permission:modifier-module']);
    // CRUD formation
    Route::resource('formations', FormationController::class)->middleware(['permission:ajouter-formation'])->middleware(['permission:modifier-formation'])->middleware(['permission:supprimer-formation']);
    // Cloturer formation

    Route::post('formations/{formation}/cloture', [FormationController::class, 'handleCloture'])->name('formations.cloture')->middleware(['permission:modifier-formation']);
    Route::post('formations/{formation}/rapport', [FormationController::class, 'rapport'])->name('formations.rapport')->middleware(['permission:modifier-formation']);
    Route::get('formations/{formation}/rapportpdf', [FormationController::class, 'rapportpdf'])->name('formations.rapport.pdf')->middleware(['permission:modifier-formation']);

    // CRUD Cours
    Route::resource('cours', CoursController::class)->middleware(['permission:ajouter-cours'])->middleware(['permission:modifier-cours'])->middleware(['permission:supprimer-cours']);
    Route::get('/associe/cours/personnel', [PersonnelController::class, 'cours_personnel'])->name('cours.personnel')->middleware(['permission:ajouter-cours'])->middleware(['permission:modifier-cours'])->middleware(['permission:supprimer-cours']);
    Route::get('/cours/search/filtre', [CoursController::class, 'cours_search'])->name('cours.search')->middleware(['permission:modifier-cours']);
    Route::get('/cours/export-pdf', [CoursController::class, 'Cours_exportPdf'])->name('cours.export.pdf')->middleware(['permission:modifier-cours']);

    // CRUD Classe
    Route::resource('salle', SalleController::class)->middleware(['permission:ajouter-salle'])->middleware(['permission:modifier-salle'])->middleware(['permission:supprimer-salle']);

    // CRUD presence
    Route::resource('presence', PresenceController::class)->middleware(['permission:ajouter-presence']);
    //    ->middleware(['permission:modifier-presence'])->middleware(['permission:supprimer-presence']);
    Route::get('/cours-By-Module-by-User', [PresenceController::class, 'coursByModulebyUser'])->name('cours-By-Module-by-User');
    //        ->middleware(['permission:voir-presence']);
    Route::get('/get-List-Module-By-Formation', [PresenceController::class, 'getModuleByFormation'])->name('get-List-Module-By-Formation');
    //        ->middleware(['permission:voir-presence']);
    Route::get('/get-List-Etudiant-From-Module', [PresenceController::class, 'getListEtudiantFromModule'])->name('get-List-Etudiant-From-Module');
    //        ->middleware(['permission:voir-presence']);
    Route::post('/presences', [PresenceController::class, 'store'])->name('presences.store');
    //        ->middleware(['permission:ajouter-presence']);
    Route::get('/get/formation', [PresenceController::class, 'formationGet'])->name('formation-get');
    //    ->middleware(['permission:voir-presence']);
    Route::get('/get/module', [PresenceController::class, 'moduleGet'])->name('module-get');
    //    ->middleware(['permission:voir-presence']);
    Route::get('/presences/list', [PresenceController::class, 'voir_list_presence'])->name('voir-list-presence');
    //    ->middleware(['permission:voir-presence']);
    Route::post('/filter-presences', [PresenceController::class, 'filterPresences'])->name('filter-presences');
    //        ->middleware(['permission:voir-presence']);

    Route::get('/presences/personnel/list', [PresenceController::class, 'voir_list_presence_personnel'])->name('voir-list-presence-personnel');
    Route::post('/filter-presences/personnel', [PresenceController::class, 'filterPresences_personnel'])->name('filter-presences-personnel');
    Route::get('/get/presence/pdf', [PresenceController::class, 'getPresencePdf'])->name('download.presence.pdf');
    Route::get('/get/presence_personnel/pdf', [PresenceController::class, 'getPresencePdf_personnel'])->name('download.presence_personnel.pdf');

    // CRUD ressource
    Route::resource('ressources', RessourceController::class)->middleware(['permission:ajouter-depense'])->middleware(['permission:modifier-depense'])->middleware(['permission:supprimer-depense']);
    Route::get('/get-ressources-by-type-for-formation', [RessourceController::class, 'get_ressources'])->name('get-ressources-by-type-for-formation')->middleware(['permission:ajouter-depense']);
    Route::get('/ressource/journalier', [RessourceController::class, 'ressourceJournalier'])->name('ressource.create')->middleware(['permission:ajouter-depense']);
    Route::get('/ressource/journalier/get', [ressourceController::class, 'getRessourceJournalier'])->name('get.ressource.journalier')->middleware(['permission:ajouter-depense']);
    Route::get('/ressource/pdf', [RessourceController::class, 'pdfressource'])->name('pdf-ressources')->middleware(['permission:ajouter-depense']);
    Route::get('/ressource/journalier/pdf', [RessourceController::class, 'pdfressourceJournalier'])->name('get-ressource-journalier-dpf')->middleware(['permission:ajouter-depense']);
    Route::get('/get-point-depense-journalier', [RessourceController::class, 'poinJournalierDepense'])->name('get-point-depense-journalier')->middleware(['permission:point-de-la-journeee-depense']);
    Route::get('/pdf/point/journalier/depense', [RessourceController::class, 'pdfPointDepenseJournalier'])->name('pdf-point-journalier-depense')->middleware(['permission:point-de-la-journeee-depense']);

    // CRUD plannification
    Route::resource('plannification', PlannificationController::class)->middleware(['permission:ajouter-plannification'])->middleware(['permission:modifier-plannification'])->middleware(['permission:supprimer-plannification']);
    Route::get('/plannification/sous_plannification/{id}', [PlannificationController::class, 'sous_plannification'])->name('sous_plannification')->middleware(['permission:ajouter-plannification']);
    Route::put('/plannifications/edit/', [PlannificationController::class, 'edit'])->name('plannifications.edit')->middleware(['permission:modifier-plannification']);
    Route::post('/plannifications/editing', [PlannificationController::class, 'editing'])->name('plannification.editing')->middleware(['permission:modifier-plannification']);
    Route::delete('/plannifications/destroy/{id}', [PlannificationController::class, 'destroy'])->name('plannifications.destroy')->middleware(['permission:supprimer-plannification']);
    Route::get('/formations/{formation_id}/info', [PlannificationController::class, 'getFormationInfo'])->name('get-formation-info')->middleware(['permission:ajouter-plannification']);
    Route::get('/plannification-by-formation', [PlannificationController::class, 'getPlannification'])->name('get-plannifications')->middleware(['permission:ajouter-plannification']);
    Route::get('/get/plannification/pdf', [PlannificationController::class, 'getPlannificationPdf'])->name('download.plannification.pdf');

    // CRUD Note formule
    Route::resource('notes', Note_Formule_Controller::class)->middleware(['permission:formule']);
    Route::post('/notes/update', [Note_Formule_Controller::class, 'update'])->name('notes_formule.update')->middleware(['permission:formule']);
    Route::get('/getnote', [Note_Formule_Controller::class, 'getNote'])->name('get-note')->middleware(['permission:formule']);
    Route::get('/teste/formule', [Note_Formule_Controller::class, 'testeFormule'])->name('teste-formule-note')->middleware(['permission:formule']);
    Route::post('/teste/formule/calule', [Note_Formule_Controller::class, 'calculerFormule'])->name('teste-formule-calcule')->middleware(['permission:formule']);

    //CRUD Note
    Route::get('/etudiants-notes-save', [NoteEtudiantController::class, 'index'])->name('noteetudiant.index')->middleware(['permission:ajouter-note']);
    Route::get('etudiants_notes', [NoteEtudiantController::class, 'list'])->name('noteetudiant.list')->middleware(['permission:ajouter-note']);
    Route::post('get_cours_by_module_notes', [NoteEtudiantController::class, 'getCoursByModuleForNotes'])->name('get_cours_by_module_notes')->middleware(['permission:ajouter-note']);
    Route::post('/notes/generate-full-table', [NoteEtudiantController::class, 'generateFullTable'])->name('notes.generateFullTable')->middleware(['permission:ajouter-note']);
    Route::post('/notes/add', [NoteEtudiantController::class, 'saveNotes'])->name('notes-add')->middleware(['permission:ajouter-note']);
    Route::get('/liste/notes/recap', [NoteEtudiantController::class, 'listNoteEnseignant'])->name('liste-notes-enseignant')->middleware(['permission:ajouter-note']);
    Route::post('/generer/liste/notes/enseignant', [NoteEtudiantController::class, 'genererNoteEnseignant'])->name('generer-liste-notes-enseignant')->middleware(['permission:ajouter-note']);
    Route::get('/liste/notes/etudiant', [NoteEtudiantController::class, 'listeNoteEtudiant'])->name('liste-notes-etudiant')->middleware(['permission:ajouter-note']);
    Route::get('/notes/etudint/{id}', [NoteEtudiantController::class, 'noteEtudiant'])->name('notes-etudiant');
    Route::get('/generer/note/etudint', [NoteEtudiantController::class, 'genererNoteEtudiant'])->name('generer-notes-etudiant')->middleware(['permission:ajouter-note']);
    Route::post('/calcule/moyenne/cours', [NoteEtudiantController::class, 'calculerMoyenneCours'])->name('calcule-moyenne-cours')->middleware(['permission:ajouter-note']);
    Route::post('/exporter/note/cours/pdf', [PdfNoteEtudiant::class, 'generatePDF'])->name('exporter-note-cours-pdf')->middleware(['permission:ajouter-note']);

    //note lmd
    Route::get('/liste/notes/recap/lmd', [NoteEtudiantLMD::class, 'listNotePourUnEnseignant'])->name('liste-notes-enseignant-lmd')->middleware(['permission:gestion-note-enseignant']);
    Route::post('/generer/liste/notes/enseignant/lmd', [NoteEtudiantLMD::class, 'tableNotePourUnEnseignant'])->name('generer-liste-notes-enseignant-lmd')->middleware(['permission:gestion-note-enseignant']);
    Route::post('/notes/generate-full-table/lmd', [NoteEtudiantLMD::class, 'recupererNoteEtudiantTable'])->name('recuperer-note-etudiant-table-lmd')->middleware(['permission:gestion-note-enseignant']);
    Route::get('/etudiants-notes-save/lmd', [NoteEtudiantLMD::class, 'index'])->name('save-noteetudiant-lmd')->middleware(['permission:gestion-note-enseignant']);
    Route::post('/notes/add/lmd', [NoteEtudiantLMD::class, 'saveNotes'])->name('notes-add-lmd')->middleware(['permission:gestion-note-enseignant']);
    Route::post('/calcule/moyenne/cours/lmd', [NoteEtudiantLMD::class, 'calculerMoyenneCours'])->name('calcule-moyenne-cours-lmd')->middleware(['permission:gestion-note-enseignant']);
    Route::get('/liste/notes/etudiant/lmd', [NoteEtudiantLMD::class, 'listeNoteEtudiant'])->name('liste-notes-etudiant-lmd')->middleware(['permission:gestion-note']);
    Route::post('/calcule/moyenne/generale/lmd', [NoteEtudiantLMD::class, 'calculeMoyenneGenerale'])->name('calcule-moyenne-generale-lmd')->middleware(['permission:gestion-note']);
    Route::get('/afficher/notes/etudint/lmd', [NoteEtudiantLMD::class, 'affichezNoteEtudiant'])->name('afficher-notes-etudiant-lmd')->middleware(['permission:gestion-note']);
    Route::get('/afficher/notes/etudint/lmd/formation-module', [NoteEtudiantLMD::class, 'affichezNoteEtudiantFormationModule'])->name('afficher-notes-etudiant-lmd-formation-module')->middleware(['permission:etudiant']);
    Route::post('/table/notes/etudint/lmd', [NoteEtudiantLMD::class, 'genererNotePourUnEtudiant'])->name('table-notes-etudiant-lmd');
    Route::match(['get', 'post'], '/lancer/calcule/moyenne/lmd', [NoteEtudiantLMD::class, 'lancerCalculeMoyenneGenerale'])->name('lancer-calcule-moyenne-lmd')->middleware(['permission:gestion-note']);
    Route::post('/exporter/note/etudiant/lmd/pdf', [PdfNoteEtudiant::class, 'genererNotePourUnEtudiantLmdPDF'])->name('exporter-note-etudiant-lmd-pdf');
    Route::post('/exporter/liste/note/etudiant/lmd/pdf', [PdfNoteEtudiant::class, 'listeNoteCoursPdf'])->name('exporter-liste-note-etudiant-lmd-pdf');

    //modules -formation
    Route::post('/associer-module', [FormationModuleController::class, 'associerModule'])->name('associer-module')->middleware(['permission:modifier-formation']);
    Route::post('/dissocier-module', [FormationModuleController::class, 'dissocierModule'])->name('dissocier-module')->middleware(['permission:modifier-formation']);
    Route::get('/formation/{id}/modules', [FormationModuleController::class, 'getModules'])->name('get-modules')->middleware(['permission:modifier-formation']);

    // CRUD Etudiant
    Route::resource('etudiants', EtudiantController::class)->middleware(['permission:modifier-etudiant'])->middleware(['permission:ajouter-etudiant'])->middleware(['permission:supprimer-etudiant']);
    Route::post('filter_by_formation_module', [EtudiantController::class, 'filter_by_fm'])->name('etudiant.filter_by_formation_module');
    //Route::get('create', [EtudiantController::class, 'create'])->name('etudiants.create');
    Route::post('/add/module/etudiant', [AjaxController::class, 'addEtudiantModule'])->name('add-etudiant-module')->middleware(['permission:modifier-etudiant']);
    Route::post('/modules/formation', [AjaxController::class, 'listeModule'])->name('get-modules-formation')->middleware(['permission:modifier-etudiant']);
    Route::post('/ajax/modules/formation', [AjaxController::class, 'AjaxgetModuleFormation'])->name('ajax-get-modules-formation')->middleware(['permission:modifier-etudiant']);
    Route::get('/etudiant/modules/formation/{id}', [AjaxController::class, 'getEtudiantModule'])->name('get-etudiant-modules-formation')->middleware(['permission:modifier-etudiant']);
    Route::get('/comptabiliter/{id}', [AjaxController::class, 'getConptabiliter'])->name('get-comptabiliter')->middleware(['permission:modifier-etudiant']);
    Route::get('/badge/etudiants-{id}', [EtudiantController::class, 'getBadgeEtudiants'])->name('get-badge-etudiants')->middleware(['permission:ajouter-etudiant']);
    Route::post('/status/abandonner/etudiant', [EtudiantController::class, 'statusAbondonner'])->name('status-abondonner');
    Route::get('/mes/modules',[EtudiantController::class, 'mesModules'])->name('mes.modules');

    // CRUD Personnel
    Route::resource('personnels', PersonnelController::class)->middleware(['permission:ajouter-personnel'])->middleware(['permission:modifier-personnel'])->middleware(['permission:supprimer-personnel']);
    Route::get('/personnels/{id}/modules', [FormationModuleCoursPersonnelController::class, 'getModulesForPersonnel'])->name('get-modules-for-personnel')->middleware(['permission:modifier-personnel']);
    Route::post('/personnels/cours', [FormationModuleCoursPersonnelController::class, 'getCoursByModulesforPersonnel'])->name('get-cours-by-modules-for-personnel')->middleware(['permission:modifier-personnel']);
    Route::post('/personnels/add/cours', [FormationModuleCoursPersonnelController::class, 'addCoursByModulesforPersonnel'])->name('add-cours-by-modules-for-personnel')->middleware(['permission:modifier-personnel']);
    Route::post('/personnelmigrationss/get/cours', [FormationModuleCoursPersonnelController::class, 'getCoursAddByModulesforPersonnel'])->name('get-cours-add-by-modules-for-personnel')->middleware(['permission:modifier-personnel']);
    Route::post('/personnels/pdf', [PersonnelController::class, 'pdf'])->name('personnels.pdf');
    Route::get('/mes/cours',[PersonnelController::class, 'mesCours'])->name('mes.cours');

    //comptabiliter

    //    Route::get('/etudiants/{id}/comptabiliter', [ComptabiliterController::class, 'getcomptabiliter'])->name('get-comptabilite-etudiant')->middleware(['permission:comptabiliter']);
    //    Route::post('/save/comptabilite/etudiant', [ComptabiliterController::class, 'saveComptabillite'])->name('save-comptabilite-etudiant')->middleware(['permission:comptabiliter']);
    //    Route::get('/etudiants/get-comptabiliter/{id}', [AjaxController::class, 'getConptabiliter'])->name('get-comptabiliter')->middleware(['permission:comptabiliter']);
    //    Route::get('/details/comptabiliter/{id}', [AjaxController::class, 'getDetailsComptabiliter'])->name('get-details-comptabiliter')->middleware(['permission:comptabiliter']);
    //    Route::get('/generer/pdf', [AjaxController::class, 'genererPdf'])->name('generer-pdf')->middleware(['permission:comptabiliter']);
    //    Route::get('/comptabilite/{id}/solder', [ComptabiliterController::class, 'solderComptabilite'])->name('solder-comptabilite-etudiants')->middleware(['permission:comptabiliter']);
    //    Route::post('/comptabiliter/get-comptabiliter-formation', [ComptabiliterController::class, 'getcomptabiliterformation'])->name('get-comptabiliter-formation')->middleware(['permission:comptabiliter']);
    //    Route::post('/comptabiliter/get-comptabiliter-details-formation', [ComptabiliterController::class, 'filterdetail'])->name('get-comptabiliter-details-formation')->middleware(['permission:comptabiliter']);
    Route::match(['get', 'post'], '/annuler/paiement', [ComptabiliterController::class, 'annulerPaiement'])->name('detailpaiement.destroy')->middleware(['permission:gestion-scolarite']);
    //Route::get('/scolarite/etudiant/liste', [ComptabiliterController::class, 'show'])->name('liste-etudiant-scolarite')->middleware(['permission:comptabiliter']);
    //Route::get('/scolarite/etudiant/journalier', [ComptabiliterController::class, 'currentDayComptabilite'])->name('liste-etudiant-journalier')->middleware(['permission:comptabiliter']);
    Route::get('/pdf/point/scolarite/etudiant/journalier', [ComptabiliterController::class, 'pdfCurentComptabilite'])->name('pdf-point-etudiant-journalier')->middleware(['permission:point-de-la-journee-scolarite']);

    Route::get('/etudiants/{id}/comptabiliter', [ComptabiliterController::class, 'getcomptabiliter'])->name('get-comptabilite-etudiant')->middleware(['permission:gestion-scolarite']);
    Route::post('/save/comptabilite/etudiant', [ComptabiliterController::class, 'saveComptabillite'])->name('save-comptabilite-etudiant')->middleware(['permission:gestion-scolarite']);
    Route::get('/etudiants/get-comptabiliter/{id}', [AjaxController::class, 'getConptabiliter'])->name('get-comptabiliter')->middleware(['permission:gestion-scolarite']);
    Route::get('/details/comptabiliter/{id}', [AjaxController::class, 'getDetailsComptabiliter'])->name('get-details-comptabiliter')->middleware('permission:gestion-scolarite|etudiant');
    Route::get('/generer/pdf', [AjaxController::class, 'genererPdf'])->name('generer-pdf')->middleware(['permission:depense']);
    Route::get('/comptabilite/{id}/solder', [ComptabiliterController::class, 'solderComptabilite'])->name('solder-comptabilite-etudiants')->middleware(['permission:gestion-scolarite']);
    Route::post('/comptabiliter/get-comptabiliter-formation', [ComptabiliterController::class, 'getcomptabiliterformation'])->name('get-comptabiliter-formation')->middleware(['permission:gestion-scolarite']);
    Route::post('/comptabiliter/get-comptabiliter-details-formation', [ComptabiliterController::class, 'filterdetail'])->name('get-comptabiliter-details-formation')->middleware(['permission:gestion-scolarite']);
    //Route::post('/annuler/paiement', [ComptabiliterController::class, 'annulerPaiement'])->name('detailpaiement.destroy')->middleware(['permission:depense']);
    Route::get('/scolarite/etudiant/liste', [ComptabiliterController::class, 'show'])->name('liste-etudiant-scolarite')->middleware(['permission:gestion-scolarite']);
    Route::get('/scolarite/etudiant/journalier', [ComptabiliterController::class, 'currentDayComptabilite'])->name('liste-etudiant-journalier')->middleware(['permission:point-de-la-journee-scolarite']);

    //Pour etudiant
    Route::get('/etudiants/{id}/mesComptabiliter', [ComptabiliterController::class, 'mescomptabiliter'])->name('mes-comptabilite')->middleware(['permission:etudiant']);
    Route::get('/comptabilite/mesSolder', [ComptabiliterController::class, 'mesComptabiliteSolder'])->name('mes-comptabilite-solder-etudiants')->middleware(['permission:etudiant']);

    //    Route::prefix('comptabilite/etudiants')->name('compte.')->controller(ComptabiliteController::class)->group(function () {
    //       // Route::get('/', 'show')->name('show');
    //        Route::get('/aujourdhui', 'currentDayComptabilite')->name('current');
    //    });

    //gestion Emploie du temps
    Route::get('/gestion/emploie-du-temps', [GestionEmploieDuTemps::class, 'addEmploieDuTemps'])->name('gestion-emploie-du-temps')->middleware(['permission:modifier-emploie-du-temps']);
    Route::get('/ajax/formation/modules/{id}', [AjaxController::class, 'getformationModule'])->name('get-ajax-modules-formation');
    Route::post('/ajax/cours/module/formation', [AjaxController::class, 'coursFormationModule'])->name('get-ajax-cours-modules-formation');
    Route::get('/ajax/get-planification/{id}', [AjaxController::class, 'getPeriode'])->name('get-ajax-planification');
    Route::post('/add/emploie-du-temps', [GestionEmploieDuTemps::class, 'ajoutEmploieDutemps'])->name('add-emploie-du-temps')->middleware(['permission:ajouter-emploie-du-temps']);
    Route::get('/liste/emploie-du-temps', [GestionEmploieDuTemps::class, 'listeProgrammes'])->name('liste-emploie-du-temps')->middleware(['permission:modifier-emploie-du-temps']);
    Route::get('/pdf/emploie-du-temps/{id}', [GestionEmploieDuTemps::class, 'generatePDF'])->name('pdf-emploie-du-temps');
    Route::post('/filter-emplois-du-temps', [AjaxController::class, 'filterEmploisDuTemps'])->name('filter-emplois-du-temps')->middleware(['permission:voir-emploie-du-temps']);
    Route::post('/check-emploi-du-temps', [AjaxController::class, 'checkEmploiDuTemps'])->name('check-emploi-du-temps');
    Route::put('/update/emploie-du-temps/{id}', [GestionEmploieDuTemps::class, 'miseAjour'])->name('update-emploie-du-temps')->middleware(['permission:modifier-emploie-du-temps']);
    Route::get('/afficher/emploie-du-temps/{id}', [GestionEmploieDuTemps::class, 'afficher'])->name('afficher-emploie-du-temps')->middleware(['permission:modifier-emploie-du-temps']);

    Route::get('/voir/emploie-du-temps', [GestionEmploieDuTemps::class, 'voirEmploieDuTemps'])->name('voir-emploie-du-temps');

    Route::get('/show/emploie-du-temps/{id}', [GestionEmploieDuTemps::class, 'voir'])->name('show-emploie-du-temps');

    Route::delete('/emploi_du_temps/{id}', [GestionEmploieDuTemps::class, 'destroy'])->name('delete-emploie-du-temps')->middleware(['permission:ajouter-emploie-du-temps']);

    Route::get('/voir/emploie-du-temps/enseignant', [GestionEmploieDuTemps::class, 'listeProgrammesEnseigant'])->name('voir-emploie-du-temps-enseignant');

    Route::post('/filter-emplois-du-temps/etudiant', [GestionEmploieDuTemps::class, 'filterEmploisDuTemps'])->name('filter-emplois-du-temps-etudiant');

    Route::post('/filter-emplois-du-temps/personnel', [GestionEmploieDuTemps::class, 'filterEmploisDuTemps_personnel'])->name('filter-emplois-du-temps-personnel');

    Route::prefix('/add_account')->name('user.')->controller(RegisteredUserController::class)->group(function () {
        Route::get('/personnel/create', 'create')->name('create')->middleware(['permission:ajouter-utilisateur-personnel']);
        Route::post('/store', 'store')->name('store')->middleware(['permission:ajouter-utilisateur-personnel']);
        Route::get('/etudiant/create', 'etudiant_create')->name('etudiant.create')->middleware(['permission:ajouter-utilisateur-etudiant']);
        Route::put('/', 'update')->name('update')->middleware(['permission:modifier-utilisateur']);
        Route::get('/search', 'search')->name('search')->middleware(['permission:ajouter-utilisateur']);
        Route::get('personnelData', 'sendPersonnelData')->name('persoData')->middleware(['permission:ajouter-utilisateur']);
        Route::post('/status/compte', 'status')->name('status-compte')->middleware(['permission:ajouter-utilisateur']);
        Route::get('/personnel/list', 'list')->name('list');
        Route::get('/view_user/{id}', 'show_user')->name('detail');
        //personnel or etudiant user store and update and more common action route
        Route::post('/user/store', 'storeUser')->name('account.store.update');
        Route::put('/user/store', 'updateUser')->name('account.store.update');
        Route::get('/search', 'search')->name('search');
        Route::get('/search/list', 'searchlist')->name('searchlist');
        Route::get('/get/role/{id}', 'getRoles')->name('get-roles');
        Route::get('/listuser/personnel', 'listUserPersonnel')->name('list-personnel');
        Route::post('/listuser/personnel/pdf', 'listUserPersonnelPdf')->name('list-personnel-pdf');
        Route::get('/listuser/etudiant', 'listUserEtudiant')->name('list-etudiant');
        Route::post('/listuser/etudiant/pdf', 'listUserEtudiantPdf')->name('list-etudiant-pdf');
        Route::get('/view_user/{id}/etudiant', 'show_user_etudiant')->name('detail-etudiant');
    });

    Route::prefix('/settings/customize')->name('customize.')->controller(DashboardController::class)->middleware(['permission:customizer'])->group(function () {
        Route::get('/', 'create_customization')->name('create');
        Route::post('/', 'customize')->name('store');
        Route::get('/descriptions', 'create_descriptions_customization')->name('descriptions.create');
        Route::post('/descriptions', 'customize_descriptions')->name('descriptions.store');
        Route::get('/name', 'create_name_customization')->name('name.create');
        Route::post('/name', 'customize_name')->name('name.store');
        Route::post('/prixPH', 'prix_par_heure')->name('prixPH.store');
        Route::post('/signature_cachet', 'signature_cachet')->name('signature_cachet');
    });


    //    Etudiants
    Route::prefix('/etudiants/{etudiant}')->name('etudiant.')->controller(EtudiantController::class)->middleware(['permission:modifier-etudiant'])->group(function () {
        Route::get('/show', 'etudiant_show')->name('show');
        Route::post('/modules/formation', 'listeModule')->name('get-modules-formations');
        Route::post('/modules/formation/notes', 'listeModuleForNotes')->name('get-modules-formation-notes');
        Route::post('/modules/formation/cours', 'getcours')->name('get-module-formation-cours');
        Route::get('/notes', 'showNotes')->name('notes');
        Route::get('/compte', 'showComptabilte')->name('comptabilité');
        Route::post('get-notes-cours', 'getNotes')->name('get-notes-cour');
    });



    Route::prefix('/certifications')->name('certification.')->middleware(['permission:certification'])->controller(CertificationController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'filter')->name('filter');
        Route::post('/generate', 'generate')->name('generate');
        Route::post('/search-etudiant-formation-module', 'search_etudiant')->name('search-etudiant-formation-module');
    });

    Route::post('/epreuves/exporter', [EpreuveController::class, 'export'])->name('epreuves.pdf');

    Route::resource('/fichiers', FichierController::class)->middleware(['permission:fichier']);
    Route::get('/fichiers-pdf/{id}', [FichierController::class, 'fichier_pdfs'])->name('fichier.pdfs')->middleware(['permission:fichier']);
    Route::get('/epreuves-pdf/{id}', [EpreuveController::class, 'epreuve_pdfs'])->name('epreuve.pdfs')->middleware(['permission:fichier']);
    Route::get('/epreuves', [EpreuveController::class, 'index'])->name('epreuves.index');
    Route::post('/epreuves', [EpreuveController::class, 'store'])->name('epreuves.store')->middleware(['permission:create-epreuve']);
    Route::get('/epreuves/personnel', [EpreuveController::class, 'personnel_view'])->name('epreuves.personnel')->middleware(['permission:upload-epreuve']);
    Route::patch('/epreuves/personnel', [EpreuveController::class, 'personnel_store'])->name('epreuves.personnel.store')->middleware(['permission:upload-epreuve']);
    Route::get('/epreuves/edit/{epreuve}', [EpreuveController::class, 'edit'])->name('epreuves.edit')->middleware(['permission:create-epreuve']);
    Route::patch('/epreuves/edit/{epreuve}', [EpreuveController::class, 'update'])->middleware(['permission:create-epreuve']);
    Route::get('/epreuves/listcours', [EpreuveController::class, 'getCours'])->name('epreuve.getcours')->middleware(['permission:create-epreuve']);
    Route::get('/epreuves/listcourspersonnel', [EpreuveController::class, 'getCoursPersonnel'])->name('epreuve.getcourspersonnel')->middleware(['permission:upload-epreuve']);
    Route::post('/epreuves/{epreuve}', [EpreuveController::class, 'destroy'])->name('epreuves.destroy')->middleware(['permission:create-epreuve']);
    Route::resource('bulletins', BulletinController::class)->middleware(['permission:bulletin']);
    Route::get('/ajax/get/bulletins/{id}', [BulletinController::class, 'ajaxBulletin'])->name('get-ajax-bulletins');
    Route::get('/ajax/{id}/get/bulletins', [BulletinController::class, 'ajaxBulletin2'])->name('get-ajax-bulletins2');
    Route::resource('critere-de-validation-formations', CritereValidationController::class)->middleware(['permission:critere']);

    Route::resource('/ue', UEController::class)->middleware(['permission:ajouter-ue']);
    Route::post('/ue/addCours', [UEController::class, 'addOrDeleteCoursUE'])->name('ue.addCoursUE')->middleware(['permission:modifier-ue']);
    Route::post('/ue/filter', [UEController::class, 'filter'])->name('ue.filter');

    //resources
    Route::resource('reductions', ReductionController::class);
    // Route::get('/reductions/active', [ReductionController::class, 'getActiveReductions'])->name('reductions-active');
    Route::get('/liste/reductions', [ReductionController::class, 'listeReduction'])->name('liste-reductions');



    Route::resource('/emargements', EmargementController::class)->middleware(['permission:liste-emargement']);

    Route::prefix('/emargements')->name('emargements.')->controller(EmargementController::class)->group(function () {
        Route::get('/personnel/non-payer', 'nonPayer')->name('nonPayer');
        Route::get('/personnel/view', 'personnel_view')->name('personnel');
    });

    Route::resource('/paiements', PaiementController::class)->middleware(['permission:ajouter-paiement']);
    Route::post('/initier/paiement/personnel/',[PaiementController::class, 'addPaiement'])->name('initier-paiement-personnel');
    //Route::get('/paiements/en-attente-de-validation',[PaiementController::class,'paiementEnAttente'])->name('paiements-en-attente-de validation');
    Route::get('/liste/paiements/',[PaiementController::class,'listePaiement'])->name('liste-paiements');
    Route::match(['get', 'post'],'/liste/paiements/en-attente',[PaiementController::class,'paiementEnAttente'])->name('liste-paiements-en-attente');
    Route::get('/liste/emargement/paiement/{id}',[PaiementController::class,'liste_emargements_paiement'])->name('liste-emargement-paiement');
    Route::post('/tout/payer',[PaiementController::class,'toutPayer'])->name('tout-payer');
    Route::match(['get','post'],'/recap/de-la-journer',[PointDeLaJournerController::class,'index'])->name('recap-de-la-journer');
    Route::match(['get','post'],'/recap/etat-caisse-admin',[PointDeLaJournerController::class,'etatDelaCaisseAdmin'])->name('recap-etat-caisse-admin');

    Route::prefix('/paiements')->name('paiements.')->controller(PaiementController::class)->group(function () {
        Route::get('/personnel/{personnel}', 'paiementPersonnel')->name('personnel');
    });

    Route::prefix('/jours')->name('jours.')->controller(JourController::class)->group(function () {
        Route::get('',  'index')->name('index');
        Route::post('/store',  'store')->name('store');
    });

    // Permissions and  Roles
    Route::resource('/roles', RoleController::class)->middleware(['permission:ajouter-roles']);
    Route::post('/roles/status/', [RoleController::class, 'toggleRoleStatus'])->name('role.status');
    Route::post('/roles/{role}/toggle-permission', [RoleController::class, 'togglePermission'])->name('role-toggle-permission');
    Route::get('/roles/{role}/permissions', [RoleController::class, 'getPermissions'])->name('get-permissions');

    //    Route::post('users/toggle-role', [UserController::class, 'toggleRole'])->name('users.toggle-role');

    //    // Permissions and  Roles
    //    Route::resource('/roles', RoleController::class);
    //    Route::post('/roles/status/', [RoleController::class, 'toggleRoleStatus'])->name('role.status');
    //    Route::post('/roles/{role}/toggle-permission', [RoleController::class, 'togglePermission']);
    //    Route::get('/roles/{role}/permissions', [RoleController::class, 'getPermissions'])->name('get-permissions');
    //    Route::post('users/toggle-role', [UserController::class, 'toggleRole'])->name('users.toggle-role');

    Route::post('users/toggle-role', [UserController::class, 'toggleRole'])->name('users.toggle-role')->middleware(['permission:affecter-roles']);
});

require __DIR__ . '/auth.php';
