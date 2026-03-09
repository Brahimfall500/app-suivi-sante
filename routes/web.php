<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;
use Illuminate\Support\Facades\Auth;

Auth::routes();

// Route principale
Route::get('/', function () {
    return redirect('/login');
});

// Routes protégées
Route::middleware(['auth'])->group(function () {
    Route::resource('activities', ActivityController::class);
    Route::get('/home', function () {
        return redirect('/activities');
    })->name('home');
    Route::get('/carte', function () {
        return view('map');
    });
    Route::get('/map', function () {
        return view('map');
    });
});

Route::get('/map', function () {
    return view('map');
});
 
