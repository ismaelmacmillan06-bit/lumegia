<?php

use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::post('/contacto', [LeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('leads.store');

Route::view('/aviso-de-privacidad', 'legal.privacidad')->name('privacidad');
Route::view('/terminos-y-condiciones', 'legal.terminos')->name('terminos');
