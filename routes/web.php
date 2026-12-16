<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WallController;
use App\Http\Controllers\FilmsController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\DistributeurController;
use App\Http\Controllers\SeanceController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    // routes du controller FilmsController
    Route::get('/films', [FilmsController::class, 'films'])->name('films');
    Route::get('/film/{film}', [FilmController::class, 'show'])->name('film.show');
    // routes du controller GenreController
    Route::get('/genres', [GenreController::class, 'genres'])->name('genres');
    Route::get('/genre/{genre}', [GenreController::class, 'show'])->name('genre.show');
    // routes du controller DistributeurController
    Route::get('/distributeurs', [DistributeurController::class, 'distributeurs'])->name('distributeurs');
    Route::get('/distributeur/{distributeur}', [DistributeurController::class, 'show'])->name('distributeur.show');
    // Routes du controller SeanceController
    Route::get('/seances', [SeanceController::class, 'index'])->name('seances');
    Route::get('/seances/create', [SeanceController::class, 'create'])->name('seances.create');
    Route::post('/seances', [SeanceController::class, 'store'])->name('seances.store');
    Route::get('/seances/{seance}/edit', [SeanceController::class, 'edit'])->name('seances.edit');
    Route::put('/seances/{seance}', [SeanceController::class, 'update'])->name('seances.update');
    Route::delete('/seances/{seance}', [SeanceController::class, 'destroy'])->name('seances.destroy');
    // routes du controller WallController
    Route::get('/dashboard', [WallController::class, 'dashboard'])->name('dashboard');
    Route::post('/postMessage', [WallController::class, 'postMessage'])->name('postMessage');
    Route::get('/deleteMessage/{id}', [WallController::class, 'deleteMessage'])->name('deleteMessage');
    Route::get('/formUpdateMessage/{id}', [WallController::class, 'formUpdateMessage'])->name('formUpdateMessage');
    Route::post('/updateMessage', [WallController::class, 'updateMessage'])->name('updateMessage');
    // routes du controller ProfileController
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // route du controller SearchController
    Route::get('/recherche', [SearchController::class, 'index'])->name('search');
});

require __DIR__.'/auth.php';
