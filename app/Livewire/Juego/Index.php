<?php

namespace App\Livewire\Juego;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Services\Juego\SalaService;
use App\Enums\CatalogoHijoEnum;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Exception;

#[Layout('components.layouts.app')]
#[Title('Juego | Bingo')]

class Index extends Component
{
    public $id = null;
    public $sala = null;
    public $salaParticipantes = null;
    public $tabActivo = 'jugar';

    // Variables para vista
    public $codigoSala = null;
    public $nombreHost = null;
    public $costoCarton = 0.00;
    public $cantidadJugadores = 0;
    public $porcentajeCantJugadores = 0;
    public $tipoGanador = null;
    public $tiempoObjetivo = null; // Timestamp del momento límite (creación + 60 segundos)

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

    public function tiempoAgotado()
    {
        if($this->sala->estadosala_catalogo == CatalogoHijoEnum::EN_CURSO){
            $mensaje = null;

            try {

                $this->salaService->modificar(['estadosala_catalogo' => CatalogoHijoEnum::EN_JUEGO], $this->sala);
                $mensaje = mensajeToastr(true, true, '3000', 'Tiempo agotado', 'success', 'Iniciando juego...', 'top', 'right');

            } catch (Exception $e) {
                // Emitir un evento para mostrar el Toastr con el mensaje de error
                $mensaje = mensajeToastr(false, true, '5000', 'Error', 'error', $e->getMessage(), 'top', 'right');
            }
            
            $this->dispatch('toastr', ...$mensaje);
        }
    }

    public function mount()
    {
        $this->id = desencriptar($this->id);
        $this->sala = $this->salaService->obtenerPorId(['participantes', 'usuarioHost'], $this->id);
        $this->salaParticipantes = $this->sala->participantes;

        if(!$this->sala){
            abort(404);
        }
        
        // Calcular el tiempo objetivo (creación + 60 segundos) en timestamp JavaScript (milisegundos)
        $fechaCreacion = Carbon::parse($this->sala->au_fechacr);
        $this->tiempoObjetivo = $fechaCreacion->addSeconds(60)->timestamp * 1000; // Multiplicar por 1000 para JS

        $idUsuario = Auth::id();

        // Verificar que si el usuario logueado no esta dentro de la lista de participantes entonces que le muestre la pagina 404
        // if (!$this->salaParticipantes->contains('id_usuario', $idUsuario)) {
        //     abort(404);
        // }

        $this->codigoSala = $this->sala->codigo_sala;
        $this->nombreHost = $this->sala->usuarioHost->nombrejuego_usuario;
        $this->costoCarton = 2.00;
        $this->cantidadJugadores = count($this->salaParticipantes);
        $this->porcentajeCantJugadores = ($this->cantidadJugadores / 15) * 100;
        $this->tipoGanador = $this->sala->tipoganador_catalogo;
    }

    public function render()
    {
        return view('livewire.juego.index');
    }
}
