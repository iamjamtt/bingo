<?php

namespace App\Livewire\Sala;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use App\Enums\CatalogoHijoEnum;
use App\Services\Juego\SalaTemporalService;
use App\Services\Juego\SalaParticipanteTemporalService;
use App\Services\Juego\SalaService;
use App\Services\Juego\SalaParticipanteService;
use Exception;

#[Layout('components.layouts.app')]
#[Title('Nueva sala | Bingo')]

class Creacion extends Component
{
    // Modelo sala temporal
    public $salaTemporal = null;
    public int $step = 1; // Paso actual (1 = configuración, 2 = invitar amigos)
    public bool $registroCompletado = false;  // Indicador de si el registro se completó

    // Variables de selección
    public ?int $rondas = null;
    public ?int $limiteJugadas = null;
    public ?int $ganadores = null;

    // Simulación de invitados
    public array $participantes = [];

    #[Validate('required|string|min:2|max:150', 'ID o usuario')]
    public $usuarioInvitado;

    // Servicios
    protected SalaTemporalService $salaTemporalService;
    protected SalaParticipanteTemporalService $salaParticipanteTemporalService;
    protected SalaService $salaService;
    protected SalaParticipanteService $salaParticipanteService;

    public function __construct()
    {
        $this->salaTemporalService = resolve(SalaTemporalService::class);
        $this->salaParticipanteTemporalService = resolve(SalaParticipanteTemporalService::class);
        $this->salaService = resolve(SalaService::class);
        $this->salaParticipanteService = resolve(SalaParticipanteService::class);
    }

    public function seleccionarRondas(int $valor)
    {
        $this->rondas = $valor;
    }

    public function seleccionarLimiteJugadas(int $valor)
    {
        $this->limiteJugadas = $valor;
    }

    public function seleccionarGanadores(int $valor)
    {
        $this->ganadores = $valor;
    }

    public function siguientePaso()
    {
        $mensaje = null;

        try {

            if ($this->rondas && $this->limiteJugadas && $this->ganadores) {
                $this->step = 2;

                $datos = [
                    'id_usuario_host' => Auth::user()->id_usuario,
                    'rondas_sala' => $this->rondas,
                    'tipoganador_catalogo' => $this->ganadores == 1 ? CatalogoHijoEnum::UNICO->value : CatalogoHijoEnum::MULTIPLE->value,
                    'montoganador_sala' => 0.00,
                    'montocomision_sala' => 0.00,
                    'cantidadparticipantes_sala' => 1,
                    'estadosala_catalogo' => CatalogoHijoEnum::CREADA->value
                ];

                // Regitrar sala temporal
                $this->salaTemporal = $this->salaTemporalService->registrar($datos);

                $datosParticipante = [
                    'rolparticipante_catalogo' => CatalogoHijoEnum::RP_MODERADOR->value,
                    'estadoparticipante_catalogo' => CatalogoHijoEnum::CONFIRMADO->value,
                    'id_sala' => $this->salaTemporal->id_sala,
                    'id_usuario' => Auth::user()->id_usuario
                ];

                // Registrar sala participantes temporal
                $this->salaParticipanteTemporalService->registrar($datosParticipante);

                $this->participantes[] = [
                    'nombre' => '@' . Auth::user()->nombrejuego_usuario,
                    'rol' => CatalogoHijoEnum::RP_MODERADOR->descripcion(),
                    'color' => 'primary'
                ];

            } else {
                throw new Exception('Debe seleccionar todas las opciones.');
            }

        } catch (Exception $e) {
            $mensaje = mensajeToastr(false, true, '5000', 'Para seguir', 'info', $e->getMessage(), 'top', 'right');
            $this->dispatch('toastr', ...$mensaje);
        }
    }

    #[On('cargarModalInvitarAmigos')]
    public function cargarModalInvitarAmigos()
    {
        $this->limpiarModal();
        $this->dispatch('cargando', cargando: 'false');
        $this->modalSala('#modal-invitado-sala', 'show');
    }
    
    // Cerrar modal
    public function modalSala($nombre, $accion)
    {
        $this->dispatch(
            'modal',
            nombre: $nombre,
            accion: $accion
        );
    }

    public function limpiarModal()
    {
        $this->reset(['usuarioInvitado']);
        $this->resetErrorBag();
    }

    public function enviarInvitacion()
    {
        $mensaje = null;

        try {

            // Limpiar de cadena
            $this->usuarioInvitado = limpiarCadena($this->usuarioInvitado, true, true, false);

            $this->validate();

            // Guardar invitación en sala temporal
            $usuario = $this->salaParticipanteTemporalService->invitarParticipante($this->salaTemporal, $this->usuarioInvitado);

            $this->participantes[] = [
                'nombre' => '@' . $usuario->nombrejuego_usuario,
                'rol' => null,
                'color' => 'info'
            ];

            $mensaje = mensajeToastr(true, true, '3000', 'Éxito', 'success', 'Invitación enviada correctamente', 'top', 'right');

            $this->modalSala('#modal-invitado-sala', 'hide');
            $this->limpiarModal();

        } catch (\Illuminate\Validation\ValidationException $e) {

            foreach ($e->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }

            $this->dispatch('erroresValidacion', validacion: $this->getErrorBag()->messages());
            return;
        } catch (Exception $e) {
            // Emitir un evento para mostrar el Toastr con el mensaje de error
            $mensaje = mensajeToastr(false, true, '5000', 'Error', 'error', $e->getMessage(), 'top', 'right');
        }

        if ($mensaje != NULL) {
            $this->dispatch('toastr', ...$mensaje);
        }
    }

    public function crearSala()
    {
        $mensaje = null;
        $sala = null;

        try {

            // Verificar que al menos haya 1 participante
            if (count($this->participantes) < 1) {
                throw new Exception('Debe haber al menos 1 participante en la sala.');
            }

            // Crear sala real
            $sala = $this->salaService->registrarCompleto($this->salaTemporal->id_sala);

            $mensaje = mensajeToastr(true, true, '3000', 'Éxito', 'success', 'Sala creada correctamente', 'top', 'right');
            $this->registroCompletado = true;

        } catch (Exception $e) {
            // Emitir un evento para mostrar el Toastr con el mensaje de error
            $mensaje = mensajeToastr(false, true, '5000', 'Error', 'error', $e->getMessage(), 'top', 'right');
        }

        if ($mensaje != NULL) {
            $this->dispatch('toastr', ...$mensaje);

            // Redirigir solo si todo fue exitoso
            if ($this->registroCompletado) {
                $url = route('juego.index', ['id' => encriptar($sala->id_sala)]);
                $this->dispatch('redirigirJuego', url: $url);
            }
        }
    }

    public function render()
    {
        return view('livewire.sala.creacion');
    }
}
