<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\DepenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\ReunionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de l'application - Gestion des Cotisations
|--------------------------------------------------------------------------
*/

Route::view('/', 'home')->name('home');

// Authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth.admin')
    ->name('logout');

// Espace administrateur protégé
Route::middleware('auth.admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('membres/bureau', [MembreController::class, 'bureau'])->name('membres.bureau');
    Route::get('membres/carte', [MembreController::class, 'carte'])->name('membres.carte');
    Route::get('membres/cartes', [MembreController::class, 'cartes'])->name('membres.cartes');
    Route::get('membres/cartes/historique', [ExportController::class, 'historiqueCartes'])->name('membres.cartes.historique');
    Route::get('membres/cartes/pdf', fn () => redirect()->route('membres.cartes'))->name('membres.cartes.pdf.selection');
    Route::post('membres/cartes/pdf', [ExportController::class, 'cartesMembresPdf'])->name('membres.cartes.pdf');
    Route::get('membres/{membre}/photo', [MembreController::class, 'photo'])->name('membres.photo');
    Route::resource('membres', MembreController::class);

    Route::resource('cotisations', CotisationController::class)->except(['show']);
    Route::get('cotisations/{cotisation}/recu', [CotisationController::class, 'recu'])->name('cotisations.recu');

    Route::resource('depenses', DepenseController::class)->except(['show']);
    Route::get('depenses/{depense}/recu', [DepenseController::class, 'recu'])->name('depenses.recu');

    Route::resource('activites', ActiviteController::class)->except(['show']);
    Route::resource('reunions', ReunionController::class)->except(['show']);

    Route::prefix('exports')->name('exports.')->group(function () {
        Route::get('membres/pdf', [ExportController::class, 'membresPdf'])->name('membres.pdf');
        Route::get('bureau/pdf', [ExportController::class, 'bureauPdf'])->name('bureau.pdf');
        Route::get('cotisations/pdf', [ExportController::class, 'cotisationsPdf'])->name('cotisations.pdf');
    });

    Route::prefix('sauvegarde')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::post('/', [BackupController::class, 'creer'])->name('creer');
        Route::get('/{fichier}/telecharger', [BackupController::class, 'telecharger'])->name('telecharger');
        Route::delete('/{fichier}', [BackupController::class, 'supprimer'])->name('supprimer');
    });
});
