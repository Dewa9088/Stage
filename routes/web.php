<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\OffreController;
use App\Http\Controllers\Admin\StageController;
use App\Http\Controllers\Admin\NiveauController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\DomaineController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\StagiaireController;
use App\Http\Controllers\Internaute\HomeController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Internaute\DocumentController;
use App\Http\Controllers\Admin\EncadreurAdminController;
use App\Http\Controllers\Admin\DonneePersonnelController;
use App\Http\Controllers\Admin\CandidatureAdminController;

use App\Http\Controllers\Internaute\CandidatureController;
use App\Http\Controllers\Internaute\ProfileAdminController;
use App\Http\Controllers\Stagiaire\HomeStagiaireController;
use App\Http\Controllers\Superviseur\RapportsSupController;
use App\Http\Controllers\Stagiaire\ProfileStagiaireController;
use App\Http\Controllers\HomeController as WelcomeHomeController;
use App\Http\Controllers\Superviseur\EncadreurStagiaireController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Internaute\HomeController as InternauteHomeController;
use App\Http\Controllers\Superviseur\HomeController as SuperviseurHomeController;
use App\Http\Controllers\Stagiaire\StagiaireController as StagiaireUserController;
use App\Http\Controllers\Superviseur\OffresSupController;

Route::get('/', [WelcomeHomeController::class, 'index'])->name('home');
Route::post('/subscribe', [SubscriptionController::class, 'store'])
    ->name('subscribe.store');

Route::get('/login', [LoginController::class, 'index'])->name('login'); // Affiche le formulaire de login
Route::post('/login', [LoginController::class, 'login'])->name('login.post'); // Traite le formulaire de login
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); // Traite la déconnexion

Route::get('auth', [LoginController::class, 'index'])->name('auth.index');
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');


// Routes pour l'admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        // ================= USERS / ROLES =================
        Route::resource('user', UserController::class);
        Route::resource('permission', PermissionController::class);
        Route::resource('role', RoleController::class);
        Route::resource('encadreur', EncadreurAdminController::class);

        // ================= DASHBOARD =================
        Route::get('home', [AdminHomeController::class, 'index'])
            ->name('home.index');

        // ================= PARAMÈTRES =================
        Route::resource('niveau', NiveauController::class)->except(['show', 'create', 'edit']);
        Route::resource('domaine', DomaineController::class)->except(['show', 'create', 'edit']);
        Route::resource('type', TypeController::class)->except(['show', 'create', 'edit']);

        // ================= OFFRES =================
        Route::resource('offre', OffreController::class)->except(['create']);

        //====================Stage==================

        Route::resource('stagiaire', StagiaireController::class);
        Route::resource('stage', StageController::class);

        // ================= PROFIL =================
        Route::resource('profile', ProfileAdminController::class)
            ->except(['create', 'show', 'store', 'destroy', 'edit']);

        Route::delete(
            'account/deactivate',
            [ProfileAdminController::class, 'deactivate']
        )->name('account.deactivate');

        // ================= CANDIDATURES =================
        Route::resource('candidature', CandidatureAdminController::class);

        // Changement de statut candidature
        Route::post(
            '/admin/candidature/{candidature}/status',
            [CandidatureAdminController::class, 'status']
        )->name('applications.status');



        // Téléchargements & PDF
        Route::get(
            'candidature/{id}/download',
            [CandidatureAdminController::class, 'download']
        )->name('candidature.download');

        Route::get(
            'candidature/{id}/motivation',
            [CandidatureAdminController::class, 'motivation']
        )->name('candidature.motivation');

        Route::get(
            'candidature/{id}/recommendation',
            [CandidatureAdminController::class, 'recommendation']
        )->name('candidature.recommendation');

        Route::get(
            '/profiles',
            [DonneePersonnelController::class, 'show']
        )->name('donnee_personnel');

        Route::put(
            '/profiles/{profile}',
            [DonneePersonnelController::class, 'update']
        )->name('profile.update');
    });



Route::prefix('internaute')
    ->name('internaute.')
    ->middleware('auth')
    ->group(function () {

        /* ================= DASHBOARD ================= */
        Route::get('home-user', [InternauteHomeController::class, 'index'])
            ->name('home-user.index');
        Route::get('offres/{offre}', [HomeController::class, 'show'])
            ->name('offres.show');

        /* ================= PROFIL – IDENTITÉ ================= */
        Route::get('profil', [ProfileAdminController::class, 'index'])
            ->name('profile.index');


        Route::put('profil/identite', [ProfileAdminController::class, 'updateIdentite'])
            ->name('profile.identite.update');

        /* ================= PROFIL – FAMILLE ================= */
        Route::get('famille', [ProfileAdminController::class, 'famille'])
            ->name('famille.index');

        Route::put('famille/update', [ProfileAdminController::class, 'updateFamille'])
            ->name('famille.update');

        /* ================= PROFIL – CONTACTS ================= */
        Route::get('contacts', [ProfileAdminController::class, 'contacts'])
            ->name('contacts.index');

        Route::put('contacts/update', [ProfileAdminController::class, 'updateContacts'])
            ->name('contacts.update');

        /* ================= DOCUMENTS ================= */
        Route::get('documents', [DocumentController::class, 'index'])
            ->name('documents.index');

        Route::post('documents', [DocumentController::class, 'store'])
            ->name('documents.store');

        /* ================= CANDIDATURE ================= */
        Route::get('candidatures', [CandidatureController::class, 'index'])
            ->name('candidature.index');

        Route::get('donnee_personnel', [ProfileAdminController::class, 'indexProfile'])
            ->name('donnee_personnel.indexProfile');

        Route::post('internaute/candidatures', [HomeController::class, 'store'])
            ->name('candidature.store');

        Route::post(
            '/candidature/{candidature}/valider',
            [\App\Http\Controllers\Internaute\CandidatureController::class, 'validateCandidature']
        )->name('candidature.validate');
    });

Route::prefix('responsable')
    ->name('responsable.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('home-responsable', [SuperviseurHomeController::class, 'index'])
            ->name('home-responsable.index');

        Route::get('stagiaires', [EncadreurStagiaireController::class, 'index'])
            ->name('stagiaires.index');

        Route::get('stagiaires/{stagiaire}', [EncadreurStagiaireController::class, 'show'])
            ->name('stagiaires.show');

        Route::get('rapports', [RapportsSupController::class, 'index'])
            ->name('rapports.index');

        Route::post('rapports/{rapport}/corriger', [RapportsSupController::class, 'corriger'])
            ->name('rapports.corriger');

        // CRUD offres
        Route::resource('responsable-offres', OffresSupController::class);

        // Publication / Dépublication
        Route::patch(
            'responsable-offres/{offre}/publier',
            [OffresSupController::class, 'publier']
        )->name('responsable-offres.publier');

        Route::patch(
            'responsable-offres/{offre}/depublier',
            [OffresSupController::class, 'depublier']
        )->name('responsable-offres.depublier');
    });



Route::get('liste/{id}', [ContactController::class, 'show'])
    ->name('internaute.liste.show');
Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'send'])
    ->name('contact.send');

Route::get('/list-offre', [ContactController::class, 'offre'])
    ->name('offres.list');
Route::get('/offres', [ContactController::class, 'offre'])
    ->name('offres.filtre');


Route::view('/conditions-utilisation', 'legal.conditions')->name('conditions');
Route::view('/politique-confidentialite', 'legal.privacy')->name('privacy');


Route::middleware(['auth'/* , 'role:stagiaire' */])
    ->prefix('stagiaire')
    ->name('stagiaire.')
    ->group(function () {

        Route::resource('profil', ProfileStagiaireController::class)->except('create', 'show', 'store', 'destroy', 'edit');
        Route::resource('stagiaire-user', StagiaireUserController::class);
        Route::get('/stag/download/{id}', [StagiaireUserController::class, 'download'])->name('stag.download');
        Route::get('homeStagiaire', [HomeStagiaireController::class, 'index'])->name('stag.home');
    });
