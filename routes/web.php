<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\ComptabiliterController;
use App\Http\Controllers\CritereValidationController;
use App\Http\Controllers\dashboard\ComptabiliteController;
use App\Http\Controllers\dashboard\coursController;
use App\Http\Controllers\dashboard\dashboardController;
use App\Http\Controllers\dashboard\EpreuveController;
use App\Http\Controllers\dashboard\EtudiantController;
use App\Http\Controllers\dashboard\FichierController;
use App\Http\Controllers\dashboard\FormationController;
use App\Http\Controllers\dashboard\FormationModuleCoursController;
use App\Http\Controllers\dashboard\FormationModuleCoursPersonnelController;
use App\Http\Controllers\dashboard\moduleController;
use App\Http\Controllers\dashboard\Note_Formule_Controller;
use App\Http\Controllers\dashboard\NoteEtudiantController;
use App\Http\Controllers\dashboard\PersonnelController;
use App\Http\Controllers\dashboard\PlannificationController;
use App\Http\Controllers\dashboard\PresenceController;
use App\Http\Controllers\dashboard\ressourceController;
use App\Http\Controllers\dashboard\UEController;
use App\Http\Controllers\EmargementController;
use App\Http\Controllers\FormationModuleController;
use App\Http\Controllers\GestionEmploieDuTemps;
use App\Http\Controllers\NoteEtudiantLMD;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\PaimentController;
use App\Http\Controllers\PdfNoteEtudiant;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalleController;
use Illuminate\Support\Facades\Route;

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
Route::get('/', [dashboardController::class, 'index'])->name('dashboard')->middleware(['auth', 'verified', 'active']);

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    Route::get('/profil/view', [ProfileController::class, 'edit_view'])->name('profile.view');
    Route::patch('/profile/edit', [ProfileController::class, 'update_view_profile'])->name('profile.edit');

    Route::get('/profile/inforamtion/edit', [ProfileController::class, 'information'])->name('profile.information');
    Route::put('/profile/information/edit', [ProfileController::class, 'updateInformation'])->name('information.update');


    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Module
    Route::resource('modules', ModuleController::class);
    Route::get('/modules/{moduleId}/formation', [FormationModuleCoursController::class, 'getFormationByModule'])->name('get-formation-by-module');
    Route::get('formation/modules/cours', [FormationModuleCoursController::class, 'getCoursByModule'])->name('modules.cours');
    Route::post('/add/cours/module/formation', [FormationModuleCoursController::class, 'addCoursByModules'])->name('add-cours-by-modules');
    Route::get('/get-cours-Add-by-module/', [FormationModuleCoursController::class, 'getCoursAddByModules'])->name('get_cours_Add_by_module');
    Route::post('/update-coefficient', [FormationModuleCoursController::class, 'updateCoefficient'])->name('update-coefficient');
    // CRUD formation
    Route::resource('formations', FormationController::class);
    // Cloturer formation

    Route::post('formations/{formation}/cloture', [FormationController::class, 'handleCloture'])->name('formations.cloture');

    Route::post('formations/{formation}/rapport', [FormationController::class, 'rapport'])->name('formations.rapport');

    // CRUD Cours
    Route::resource('cours', coursController::class);
    Route::get('/cours/search/filtre', [coursController::class, 'cours_search'])->name('cours.search');
    Route::get('/cours/export-pdf', [coursController::class, 'Cours_exportPdf'])->name('cours.export.pdf');

    // CRUD Classe
    Route::resource('salle', SalleController::class);

    // CRUD presence
    Route::resource('presence', PresenceController::class);
    Route::get('/cours-By-Module-by-User', [PresenceController::class, 'coursByModulebyUser'])->name('cours-By-Module-by-User');
    Route::get('/get-List-Module-By-Formation', [PresenceController::class, 'getModuleByFormation'])->name('get-List-Module-By-Formation');
    Route::get('/get-List-Etudiant-From-Module', [PresenceController::class, 'getListEtudiantFromModule'])->name('get-List-Etudiant-From-Module');
    Route::post('/presences', [PresenceController::class, 'store'])->name('presences.store');
    Route::get('/get/formation', [PresenceController::class, 'formationGet'])->name('formation-get');
    Route::get('/get/module', [PresenceController::class, 'moduleGet'])->name('module-get');
    Route::get('/presences/list', [PresenceController::class, 'voir_list_presence'])->name('voir-list-presence');
    Route::post('/filter-presences', [PresenceController::class, 'filterPresences'])->name('filter-presences');


    // CRUD ressource
    Route::resource('ressources', ressourceController::class);
    Route::get('/get-ressources-by-type-for-formation', [ressourceController::class, 'get_ressources'])->name('get-ressources-by-type-for-formation');
    Route::get('/ressource/journalier', [ressourceController::class, 'ressourceJournalier'])->name('ressource.create');
    Route::get('/ressource/journalier/get', [ressourceController::class, 'getRessourceJournalier'])->name('get.ressource.journalier');

    // CRUD plannification
    Route::resource('plannification', PlannificationController::class);
    Route::get('plannification/info/{plannification}', [PlannificationController::class, 'info'] )->name('plannification.info');
    Route::put('/plannifications/edit/', [PlannificationController::class, 'edit'])->name('plannifications.edit');
    Route::post('/plannifications/editing', [PlannificationController::class, 'editing'])->name('plannification.editing');
    Route::delete('/plannifications/{id}/destroy', [PlannificationController::class, 'destroy'])->name('plannifications.destroy');
    Route::get('/formations/{formation_id}/info', [PlannificationController::class, 'getFormationInfo'])->name('get-formation-info');
    Route::get('/plannification-by-formation/{formation_id}', [PlannificationController::class, 'getPlannification'])->name('get-plannifications');

    // CRUD Note formule
    Route::resource('notes', Note_Formule_Controller::class);
    Route::get('/getnote', [Note_Formule_Controller::class, 'getNote'])->name('get-note');
    Route::get('/teste/formule', [Note_Formule_Controller::class, 'testeFormule'])->name('teste-formule-note');
    Route::post('/teste/formule/calule', [Note_Formule_Controller::class, 'calculerFormule'])->name('teste-formule-calcule');

    //CRUD Note
    Route::get('/etudiants-notes-save', [NoteEtudiantController::class, 'index'])->name('noteetudiant.index');
    Route::get('etudiants_notes', [NoteEtudiantController::class, 'list'])->name('noteetudiant.list');
    Route::post('get_cours_by_module_notes', [NoteEtudiantController::class, 'getCoursByModuleForNotes'])->name('get_cours_by_module_notes');
    Route::post('/notes/generate-full-table', [NoteEtudiantController::class, 'generateFullTable'])->name('notes.generateFullTable');
    Route::post('/notes/add', [NoteEtudiantController::class, 'saveNotes'])->name('notes-add');
    Route::get('/liste/notes/recap', [NoteEtudiantController::class, 'listNoteEnseignant'])->name('liste-notes-enseignant');
    Route::post('/generer/liste/notes/enseignant', [NoteEtudiantController::class, 'genererNoteEnseignant'])->name('generer-liste-notes-enseignant');
    Route::get('/liste/notes/etudiant', [NoteEtudiantController::class, 'listeNoteEtudiant'])->name('liste-notes-etudiant');
    Route::get('/notes/etudint/{id}', [NoteEtudiantController::class, 'noteEtudiant'])->name('notes-etudiant');
    Route::get('/generer/note/etudint', [NoteEtudiantController::class, 'genererNoteEtudiant'])->name('generer-notes-etudiant');
    Route::post('/calcule/moyenne/cours', [NoteEtudiantController::class, 'calculerMoyenneCours'])->name('calcule-moyenne-cours');
    Route::post('/exporter/note/cours/pdf', [PdfNoteEtudiant::class,'generatePDF'])->name('exporter-note-cours-pdf');

    //note lmd
    Route::get('/liste/notes/recap/lmd', [NoteEtudiantLMD::class, 'listNotePourUnEnseignant'])->name('liste-notes-enseignant-lmd');
    Route::post('/generer/liste/notes/enseignant/lmd', [NoteEtudiantLMD::class, 'tableNotePourUnEnseignant'])->name('generer-liste-notes-enseignant-lmd');
    Route::post('/notes/generate-full-table/lmd', [NoteEtudiantLMD::class, 'recupererNoteEtudiantTable'])->name('recuperer-note-etudiant-table-lmd');
    Route::get('/etudiants-notes-save/lmd', [NoteEtudiantLMD::class, 'index'])->name('save-noteetudiant-lmd');
    Route::post('/notes/add/lmd', [NoteEtudiantLMD::class, 'saveNotes'])->name('notes-add-lmd');
    Route::post('/calcule/moyenne/cours/lmd', [NoteEtudiantLMD::class, 'calculerMoyenneCours'])->name('calcule-moyenne-cours-lmd');
    Route::get('/liste/notes/etudiant/lmd', [NoteEtudiantLMD::class, 'listeNoteEtudiant'])->name('liste-notes-etudiant-lmd');
    Route::post('/calcule/moyenne/generale/lmd', [NoteEtudiantLMD::class, 'calculeMoyenneGenerale'])->name('calcule-moyenne-generale-lmd');
    Route::get('afficher/notes/etudint/lmd', [NoteEtudiantLMD::class, 'affichezNoteEtudiant'])->name('afficher-notes-etudiant-lmd');
    Route::post('/table/notes/etudint/lmd', [NoteEtudiantLMD::class, 'genererNotePourUnEtudiant'])->name('table-notes-etudiant-lmd');
    Route::match(['get', 'post'], '/lancer/calcule/moyenne/lmd', [NoteEtudiantLMD::class, 'lancerCalculeMoyenneGenerale'])
        ->name('lancer-calcule-moyenne-lmd');
    Route::post('/exporter/note/etudiant/lmd/pdf', [PdfNoteEtudiant::class,'genererNotePourUnEtudiantLmdPDF'])->name('exporter-note-etudiant-lmd-pdf');
    Route::post('/exporter/liste/note/etudiant/lmd/pdf', [PdfNoteEtudiant::class,'listeNoteCoursPdf'])->name('exporter-liste-note-etudiant-lmd-pdf');



    //modules -formation
    Route::post('/associer-module', [FormationModuleController::class, 'associerModule'])->name('associer-module');
    Route::post('/dissocier-module', [FormationModuleController::class, 'dissocierModule'])->name('dissocier-module');
    Route::get('/formation/{id}/modules', [FormationModuleController::class, 'getModules'])->name('get-modules');
    Route::get('/formation/{id}/modules', [FormationModuleController::class, 'getModules'])->name('get-modules');

    // CRUD Etudiant
    Route::resource('etudiants', EtudiantController::class);
    Route::post('/add/module/etudiant', [AjaxController::class, 'addEtudiantModule'])->name('add-etudiant-module');
    Route::post('/modules/formation', [AjaxController::class, 'listeModule'])->name('get-modules-formation');
    Route::post('/ajax/modules/formation', [AjaxController::class, 'AjaxgetModuleFormation'])->name('ajax-get-modules-formation');
    Route::get('/etudiant/modules/formation/{id}', [AjaxController::class, 'getEtudiantModule'])->name('get-etudiant-modules-formation');
    Route::get('/comptabiliter/{id}', [AjaxController::class, 'getConptabiliter'])->name('get-comptabiliter');


    // CRUD Personnel
    Route::resource('personnels', PersonnelController::class);
    Route::get('/personnels/{id}/modules', [FormationModuleCoursPersonnelController::class, 'getModulesForPersonnel'])->name('get-modules-for-personnel');
    Route::post('/personnels/cours', [FormationModuleCoursPersonnelController::class, 'getCoursByModulesforPersonnel'])->name('get-cours-by-modules-for-personnel');
    Route::post('/personnels/add/cours', [FormationModuleCoursPersonnelController::class, 'addCoursByModulesforPersonnel'])->name('add-cours-by-modules-for-personnel');
    Route::POST('/personnelmigrationss/get/cours', [FormationModuleCoursPersonnelController::class, 'getCoursAddByModulesforPersonnel'])->name('get-cours-add-by-modules-for-personnel');

    //comptabiliter
    Route::get('/etudiants/{id}/comptabiliter', [ComptabiliterController::class, 'getcomptabiliter'])->name('get-comptabilite-etudiant');
    Route::post('/save/comptabilite/etudiant', [ComptabiliterController::class, 'saveComptabillite'])->name('save-comptabilite-etudiant');
    Route::get('/etudiants/get-comptabiliter/{id}', [AjaxController::class, 'getConptabiliter'])->name('get-comptabiliter');
    Route::get('/details/comptabiliter/{id}', [AjaxController::class, 'getDetailsComptabiliter'])->name('get-details-comptabiliter');
    Route::get('/generer/pdf', [AjaxController::class, 'genererPdf'])->name('generer-pdf');
    Route::get('/comptabilite/{id}/solder', [ComptabiliterController::class, 'solderComptabilite'])->name('solder-comptabilite-etudiants');
    Route::post('/comptabiliter/get-comptabiliter-formation', [ComptabiliterController::class, 'getcomptabiliterformation'])->name('get-comptabiliter-formation');
    Route::post('/comptabiliter/get-comptabiliter-details-formation', [ComptabiliteController::class, 'filterdetail'])->name('get-comptabiliter-details-formation');

    //gestion Emploie du temps
    Route::get('/gestion/emploie-du-temps', [GestionEmploieDuTemps::class, 'addEmploieDuTemps'])->name('gestion-emploie-du-temps');
    Route::get('/ajax/formation/modules/{id}', [AjaxController::class, 'getformationModule'])->name('get-ajax-modules-formation');
    Route::post('/ajax/cours/module/formation', [AjaxController::class, 'coursFormationModule'])->name('get-ajax-cours-modules-formation');
    Route::get('/ajax/get-planification/{id}', [AjaxController::class, 'getPeriode'])->name('get-ajax-planification');
    Route::post('/add/emploie-du-temps', [GestionEmploieDuTemps::class, 'ajoutEmploieDutemps'])->name('add-emploie-du-temps');
    Route::get('/liste/emploie-du-temps', [GestionEmploieDuTemps::class, 'listeProgrammes'])->name('liste-emploie-du-temps');
    Route::get('/pdf/emploie-du-temps/{id}', [GestionEmploieDuTemps::class, 'generatePDF'])->name('pdf-emploie-du-temps');
    Route::post('/filter-emplois-du-temps', [AjaxController::class, 'filterEmploisDuTemps'])->name('filter-emplois-du-temps');
    Route::post('/check-emploi-du-temps', [AjaxController::class, 'checkEmploiDuTemps'])->name('check-emploi-du-temps');

    Route::prefix('/add_account')->name('user.')->controller(RegisteredUserController::class)->group(function () {
        Route::get('/personnel/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/etudiant/create', 'etudiantstore')->name('etudiant.create');
        Route::get('/formedit', 'editform')->name('editform');
        Route::put('/', 'update')->name('update');
        Route::get('/formadd', 'addform')->name('addform');
        Route::get('/search', 'search')->name('search');
        Route::get('personnelData', 'sendPersonnelData')->name('persoData');
        Route::post('/status/compte', 'status')->name('status-compte');
    });

    Route::prefix('/settings/customize')->name('customize.')->controller(dashboardController::class)->group(function () {
        Route::get('/', 'create_customization')->name('create');
        Route::post('/', 'customize')->name('store');
        Route::get('/descriptions', 'create_descriptions_customization')->name('descriptions.create');
        Route::post('/descriptions', 'customize_descriptions')->name('descriptions.store');
        Route::get('/name', 'create_name_customization')->name('name.create');
        Route::post('/name', 'customize_name')->name('name.store');
        Route::post('/prixPH', 'prix_par_heure')->name('prixPH.store');
        Route::post('/signature_cachet', 'customize_s_c')->name('signature_cachet');
    });


    //    Etudiants

    Route::prefix('/etudiants/{etudiant}')->name('etudiant.')->controller(EtudiantController::class)->group(function () {
        Route::get('/show', 'etudiant_show')->name('show');
        Route::post('/modules/formation', 'listeModule')->name('get-modules-formations');
        Route::post('/modules/formation/notes', 'listeModuleForNotes')->name('get-modules-formation-notes');
        Route::post('/modules/formation/cours', 'getcours')->name('get-module-formation-cours');
        Route::get('/notes', 'showNotes')->name('notes');
        Route::get('/compte', 'showComptabilte')->name('comptabilité');
        Route::post('get-notes-cours',  'getNotes')->name('get-notes-cour');
    });

    Route::prefix('comptabilite/etudiants')->name('compte.')->controller(ComptabiliteController::class)->group(function () {

        Route::get('/', 'show')->name('show');
        Route::get('/aujourdhui', 'currentDayComptabilite')->name('current');
    });

    Route::prefix('/certifications')->name('certification.')->controller(CertificationController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'filter')->name('filter');
        Route::post('/generate', 'generate')->name('generate');
        Route::post('/search-etudiant-formation-module', 'search_etudiant')->name('search-etudiant-formation-module');
    });

    Route::resource('/fichiers', FichierController::class);
    Route::get('/epreuves', [EpreuveController::class, 'index'])->name('epreuves.index');
    Route::post('/epreuves', [EpreuveController::class, 'store'])->name('epreuves.store');
    Route::get('/epreuves/edit', [EpreuveController::class, 'edit'])->name('epreuves.edit');
    Route::patch('/epreuves/edit', [EpreuveController::class, 'update']);
    Route::get('/epreuves/listcours', [EpreuveController::class, 'getCours'])->name('epreuve.getcours');

    Route::resource('bulletins', BulletinController::class);
    Route::resource('critere-de-validation-formations', CritereValidationController::class);

    Route::resource('/ue', UEController::class);
    Route::post('/ue/addCours', [UEController::class, 'addOrDeleteCoursUE'])->name('ue.addCoursUE');

    Route::resource('/emargements', EmargementController::class);

    Route::prefix('/emargements')->name('emargements.')->controller(EmargementController::class)->group(function () {
        Route::get('/personnel/non-payer', 'nonPayer')->name('nonPayer');
    });
    Route::resource('/paiements', PaiementController::class);

    Route::prefix('/paiements')->name('paiements.')->controller(PaiementController::class)->group(function () {
        Route::get('/personnel/{personnel}', 'paiementPersonnel')->name('personnel');
        Route::post('/personnel/{personnel}', 'store')->name('personnel.store');
        Route::get('/paiements/en-attente', 'create_comfirme_paiement')->name('comfirmePaiements');
        Route::post('/paiements/en-attente', 'comfirme_paiement')->name('comfirmePaiements');
        Route::post('/paiements/filter', 'filter')->name('filter');
        Route::post('/paiements/filter-by-periode', 'filterByPeriode')->name('filterByPeriode');
    });

});

require __DIR__ . '/auth.php';
