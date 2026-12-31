<?php

use App\Http\Controllers\PrincipalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PrincipalController::class, 'home'])->name('home');
Route::get('/quienes-somos', [PrincipalController::class, 'quienesSomos'])->name('quienes-somos');
Route::get('/contactos', [PrincipalController::class, 'contactos'])->name('contactos');
Route::get('/politica-de-privacidad', [PrincipalController::class, 'politicaPrivacidad'])->name('politica-privacidad');
Route::redirect('/politicas-de-privacidad', '/politica-de-privacidad', 301);
Route::post('/api/contactos/enviar', [PrincipalController::class, 'enviarContacto'])
    ->middleware('throttle:12,1')
    ->name('contactos.enviar');
