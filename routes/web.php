<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JourneeController;
use App\Http\Controllers\AssociationController;
use App\Http\Controllers\DomaineController;
use App\Http\Controllers\HomeController;

Route::get('/associations', [AssociationController::class, 'index'])->name('associations.index');
Route::delete('/associations/{id}', [AssociationController::class, 'destroy'])->name('associations.destroy');
Route::get('/associations/create', [AssociationController::class, 'create'])->name('associations.create');
Route::post('/associations', [AssociationController::class, 'store'])->name('associations.store');
Route::get('/associations/{id}/edit', [AssociationController::class, 'edit'])->name('associations.edit');
Route::put('/associations/{id}', [AssociationController::class, 'update'])->name('associations.update');
Route::resource('domaines', DomaineController::class);
Route::resource('associations', AssociationController::class);
Route::get('/', [HomeController::class, 'accueil'])->name('home');