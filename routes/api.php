<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ConsultaDniController;

Route::middleware(['api.key'])->group(function () {

    // Ruta para búsqueda de DNI
    Route::get('/consulta-dni', [ConsultaDniController::class, 'buscar']);

});
