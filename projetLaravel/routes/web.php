<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\GestionLivreController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes web de BiblioTech
|--------------------------------------------------------------------------
| Chaque ligne associe une URL (et un verbe HTTP) à une action.
| ->name('…') donne un nom à la route : dans les vues on écrit
| route('livres.index') plutôt que '/livres' — si l'URL change, rien ne casse.
*/

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');

// Page statique : pas besoin de contrôleur
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategorieController::class, 'show'])->name('categories.show');
Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');

// Catalogue public
Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
Route::get('/livre/{id}', [LivreController::class, 'show'])->whereNumber('id')->name('livres.show');
Route::get('/recherche', [LivreController::class, 'search'])->name('livres.search');

// Démonstration : paramètre optionnel dans l'URL (séance 1)
Route::get('/demo/hello/{nom?}', function (string $nom = 'Étudiant') {
    return view('demo.hello', ['nom' => $nom]);
})->name('demo.hello');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::post('/livres/{livre}/emprunter', [EmpruntController::class, 'emprunter'])->name('livres.emprunter');
    Route::get('/mes-emprunts', [EmpruntController::class, 'mes'])->name('emprunts.mes');
});
Route::prefix('gestion')->name('gestion.')->middleware(['auth', 'role:bibliothecaire,admin'])->group(function () {
    Route::resource('livres', GestionLivreController::class);
    Route::get('categories', [CategorieController::class, 'gestion'])->name('categories.index');
    Route::post('categories', [CategorieController::class, 'store'])->name('categories.store');
    Route::put('categories/{categorie}', [CategorieController::class, 'update'])->name('categories.update');
    Route::delete('categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');
    Route::post('emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])->name('emprunts.retour');
    Route::get('emprunts/retards', [EmpruntController::class, 'retards'])->name('emprunts.retards');
});
