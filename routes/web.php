<?php

use App\Http\Controllers\Admin\OptionController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\PropertyControler;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Expressions régulières pour valider les paramètres des URL.
$idRegex = '[0-9]+';
$slugRegex = '[0-9a-z\-]+';

// ==========================================
// ROUTES PUBLIQUES : ACCESSIBLES À TOUS
// ==========================================

// Page d'accueil de l'agence immobilière.
Route::get('/', [HomePageController::class, 'index'])->name('home');

// Liste des biens immobiliers.
Route::get('/biens', [PropertyControler::class, 'index'])->name('bien.index');

// Détails d'un bien immobilier.
Route::get('/biens/{slug}-{property}', [PropertyControler::class, 'show'])
    ->name('bien.show')
    ->where([
        'slug' => $slugRegex,
        'property' => $idRegex
    ]);

// Formulaire de contact d'un bien.
Route::post('/biens/{property}/contact', [PropertyControler::class, 'contact'])
    ->name('contact')
    ->where([
        'property' => $idRegex
    ]);

// ==========================================
// TABLEAU DE BORD ADMINISTRATEUR
// ==========================================

// Seul un administrateur connecté peut accéder au dashboard.
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'admin'])->name('dashboard');

// ==========================================
// GESTION DU PROFIL
// ==========================================

// Routes de gestion du profil pour un utilisateur connecté.
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// ==========================================
// ROUTES ADMIN : GESTION DE L'AGENCE
// ==========================================

// Vérifie la connexion puis le rôle administrateur.
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin', 'verified'])
    ->group(function () {

        // Gestion des biens immobiliers.
        Route::resource('property', PropertyController::class)->except(['show']);

        // Gestion des options des biens.
        Route::resource('option', OptionController::class)->except(['show']);

    });



    // Tableau de bord réservé à l'administrateur.
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('dashboard');

// Charge les routes de connexion et de déconnexion de Breeze.
require __DIR__.'/auth.php';