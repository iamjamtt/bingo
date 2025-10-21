<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Usuario
        $this->app->bind(
            'App\Repositories\Seguridad\Usuario\UsuarioRepositoryInterface',
            'App\Repositories\Seguridad\Usuario\UsuarioRepository'
        );

        // Persona
        $this->app->bind(
            'App\Repositories\Seguridad\Persona\PersonaRepositoryInterface',
            'App\Repositories\Seguridad\Persona\PersonaRepository'
        );

        // Sala
        $this->app->bind(
            'App\Repositories\Juego\Sala\SalaRepositoryInterface',
            'App\Repositories\Juego\Sala\SalaRepository'
        );

        // Sala temporal
        $this->app->bind(
            'App\Repositories\Juego\SalaTemporal\SalaTemporalRepositoryInterface',
            'App\Repositories\Juego\SalaTemporal\SalaTemporalRepository'
        );

        // Sala participantes
        $this->app->bind(
            'App\Repositories\Juego\SalaParticipante\SalaParticipanteRepositoryInterface',
            'App\Repositories\Juego\SalaParticipante\SalaParticipanteRepository'
        );
        
        // Sala participante temporal
        $this->app->bind(
            'App\Repositories\Juego\SalaParticipanteTemporal\SalaParticipanteTemporalRepositoryInterface',
            'App\Repositories\Juego\SalaParticipanteTemporal\SalaParticipanteTemporalRepository'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
