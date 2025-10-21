<?php

use App\Livewire\Seguridad\Auth\Login;
use App\Livewire\Seguridad\Auth\Registro as UsuarioRegistro;
use App\Livewire\Seguridad\Auth\RestablecerContrasenha as RestablecerContrasenha;
use App\Livewire\Inicio\InicioAutenticado;
use App\Livewire\Inicio\InicioInvitado;
use App\Livewire\Recarga\Index as RecargarIndex;
use App\Livewire\Sala\Creacion as SalaCreacion;
use App\Livewire\Juego\FaseEleccion as JuegoFaseEleccion;
use App\Livewire\Juego\Index as JuegoIndex;
use App\Livewire\Perfil\Index as PerfilIndex;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/bienvenido');
Route::get('/bienvenido', InicioInvitado::class)->name('bienvenido');
Route::get('/login', Login::class)->name('login')->middleware('guest');

Route::get('/logout', [Login::class, 'cerrarSesion'])->name('logout')->middleware('auth');
Route::get('/registro', UsuarioRegistro::class)->name('registro')->middleware('guest');
Route::get('/restablecer', RestablecerContrasenha::class)->name('restablecer')->middleware('guest');

Route::middleware(['auth'])->group(function () {

    // Inicio
    Route::get('/inicio', InicioAutenticado::class)->name('inicio');

    // Sala
    Route::get('/sala/creacion', SalaCreacion::class)->name('sala.create');

    // Juego
    Route::get('/juego/{id}', JuegoIndex::class)->name('juego.index');

    // Recargar
    Route::get('/recargar', RecargarIndex::class)->name('recargar.index');

    // Perfil
    Route::get('/perfil', PerfilIndex::class)->name('perfil.index');
});

