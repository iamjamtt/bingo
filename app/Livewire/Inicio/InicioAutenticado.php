<?php

namespace App\Livewire\Inicio;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;
use App\Services\Juego\SalaService;
use App\Enums\CatalogoHijoEnum;

#[Layout('components.layouts.app')]
#[Title('Inicio | Bingo')]

class InicioAutenticado extends Component
{
    // Variables
    public $tabActivo = 'un-ganador';

    // Servicios
    protected SalaService $salaService;

    public function __construct()
    {
        $this->salaService = resolve(SalaService::class);
    }

    public function cambiarTab($tab)
    {
        $this->tabActivo = $tab;
    }

    #[Computed]
    public function salas()
    {
        return $this->salaService->listarConRelacionesPorEstados(
            ['participantes', 'usuarioHost'], 
            [CatalogoHijoEnum::CREADA->value, CatalogoHijoEnum::EN_CURSO->value, CatalogoHijoEnum::EN_JUEGO->value]
        );
    }

    public function render()
    {
        return view('livewire.inicio.inicio-autenticado');
    }
}
