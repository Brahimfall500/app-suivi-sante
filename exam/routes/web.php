<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController; // Importer le contrôleur ProduitController
use Illuminate\Support\Facades\Auth; // Importer la façade Auth si nécessaire

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route pour la page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Routes d'authentification
Auth::routes();

// Route pour la page d'accueil après connexion
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Protéger les routes pour le contrôleur ProduitController avec authentification
Route::group(['middleware' => 'auth'], function () {
    Route::resource('produits', ProduitController::class);
});