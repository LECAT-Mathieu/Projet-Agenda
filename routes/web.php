<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AgendaController;


// Route pour la page d'accueil
Route::get('/', [UserController::class, 'index'])->name('homepage');
// Route pour s'inscrire
Route::post('/inscription', [UserController::class, 'store'])->name('user_Store');
// Route pour se connecter
Route::post('/connexion', [UserController::class, 'connexion'])->name('user_connexion');
// Route pour acceder a son agenda
Route::get('/agenda', [AgendaController::class, 'index'])->middleware(['auth','verified'])->name('agenda');
// page pour se deconnecter
Route::get('/deconnexion',[UtilisateurController::class, 'deconnexion'])->middleware(['auth','verified'])->name('user_deconnexion');
// Route pour stocker une tâche
Route::post('/tache', [AgendaController::class, 'create'])->middleware(['auth','verified'])->name('agenda_create');
// Route pour terminer une tâche
Route::get('/termine/{id}', [AgendaController::class, 'termine'])->middleware(['auth','verified'])->name('agenda_termine');
// Route pour annuler une tâche terminé
Route::get('/tache/{id}', [AgendaController::class, 'enfaitenon'])->middleware(['auth','verified'])->name('agenda_pas_termine');
// Route pour supprimer une tâche
Route::delete('/supprimer/{id}', [AgendaController::class, 'destroy'])->middleware(['auth','verified'])->name('agenda_delete');
// Route pour rechercher une tache
Route::post('/recherche', [AgendaController::class, 'recherche'])->middleware(['auth','verified'])->name('agenda_recherche');
// Route pour trier par priorite
Route::get('/agenda/priorite', [AgendaController::class, 'priorite'])->middleware(['auth','verified'])->name('agenda_priorite');
// Route pour trier par echeance
Route::get('agenda/echeance', [AgendaController::class,'echeance'])->middleware(['auth','verified'])->name('agenda_echeance');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Auth::routes();