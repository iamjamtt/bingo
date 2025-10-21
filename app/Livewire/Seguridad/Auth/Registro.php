<?php

namespace App\Livewire\Seguridad\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Enums\EstadoEnum;
use App\Enums\CatalogoHijoEnum;
use App\Services\Seguridad\UsuarioService;
use App\Services\Seguridad\PersonaService;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Http;
use Exception;

#[Layout('components.layouts.auth-create')]
#[Title('Registro | Bingo')]

class Registro extends Component
{
    // Paso actual del registro
    public $paso = 1;

    // Indicador de si el registro se completó
    public bool $registroCompletado = false;

    // Variables de registro
    #[Validate('required|digits:8', 'DNI')]
    public $dni;
    #[Validate('required|string|min:2|max:100', 'nombres')]
    public $nombres;
    #[Validate('required|string|min:2|max:50', 'apellido paterno')]
    public $apellidoPaterno;
    #[Validate('required|string|min:2|max:50', 'apellido materno')]
    public $apellidoMaterno;
    #[Validate('required|digits:9', 'teléfono')]
    public $celular;
    #[Validate('required|email|max:150', 'correo electrónico')]
    public $correo;
    #[Validate('required|min:6|max:30', 'contraseña')]
    public $password;
    #[Validate('required', 'confirmación de contraseña')]
    public $password_confirmation;
    #[Validate('accepted', 'terminos')]
    public $terminos = false;

    // Servicios
    protected UsuarioService $usuarioService;
    protected PersonaService $personaService;

    public function __construct()
    {
        $this->usuarioService = resolve(UsuarioService::class);
        $this->personaService = resolve(PersonaService::class);
    }

    public function avanzarPaso()
    {
        if ($this->paso === 1) {

            // Limpiar campos
            $this->dni = limpiarCadena($this->dni);
            $this->nombres = limpiarCadena($this->nombres);
            $this->apellidoPaterno = limpiarCadena($this->apellidoPaterno);
            $this->apellidoMaterno = limpiarCadena($this->apellidoMaterno);

            $this->validate([
                'dni' => [
                    'required',
                    'digits:8',
                    Rule::unique('ta_persona', 'numerodocumento_persona')->whereNull('au_fechael')
                ],
                'nombres' => 'required|string|min:2|max:100',
                'apellidoPaterno' => 'required|string|min:2|max:50',
                'apellidoMaterno' => 'required|string|min:2|max:50',
            ], [
                'dni.unique' => 'Ya existe un usuario con este DNI.'
            ]);

        } elseif ($this->paso === 2) {

            // Limpiar campos
            $this->celular = limpiarCadena($this->celular);
            $this->correo = limpiarCadena($this->correo, true, true, false); // No convertir a mayúsculas

            $this->validate([
                'celular' => 'required|digits:9',
                'correo' => [
                    'required',
                    'email',
                    'max:150',
                    Rule::unique('ta_persona', 'correo_persona')->whereNull('au_fechael')
                ],
            ]);

        }

        $this->paso++;
    }

    public function retrocederPaso()
    {
        $this->paso--;
    }

    public function buscarDocumento()
    {
        // Limpiar campos
        $this->dni = limpiarCadena($this->dni);

        if(empty($this->dni)) {
            $mensaje = mensajeToastr(false, true, '5000', 'Error', 'error', 'El número de DNI del usuario es obligatorio.', 'top', 'right');
            $this->dispatch('toastr', ...$mensaje);

            return;
        }
        elseif ( strlen($this->dni) <> 8) {
            $mensaje = mensajeToastr(false, true, '5000', 'Error', 'error', 'El número de DNI debe contener exactamente 8 dígitos numéricos.', 'top', 'right');
            $this->dispatch('toastr', ...$mensaje);

            return;
        }
        else{

            // Lógica para buscar al usuario con api consulta-dni
            $response = Http::withHeaders([
                'X-API-KEY' => config('services.keys.api_key.key'),
            ])->get(url('/api/consulta-dni'), [
                'dni' => $this->dni,
            ]);

            if ($response->successful()) {

                $data = $response->json();

                $this->dni = $data['numeroDocumento'] ?? '';
                $this->apellidoPaterno = $data['apellidoPaterno'] ?? '';
                $this->apellidoMaterno = $data['apellidoMaterno'] ?? '';
                $this->nombres = $data['nombres'] ?? '';

                $mensaje = mensajeToastr(true, true, '3000', 'Éxito', 'success', 'El usuario ha sido reconocido. Verifica los datos antes de continuar.', 'top', 'right');
                $this->dispatch('toastr', ...$mensaje);

            } else {
                
                $mensaje = mensajeToastr(true, true, '5000', 'Información', 'info', 'No se encontró información con el número de documento proporcionado.', 'top', 'right');
                $this->dispatch('toastr', ...$mensaje);

            }

        }
    }

    public function crearCuenta()
    {
        $mensaje = null;

        try {

            // Limpiar campos
            $this->password = limpiarCadena($this->password, true, true, false); // No convertir a mayúsculas
            $this->password_confirmation = limpiarCadena($this->password_confirmation, true, true, false); // No convertir a mayúsculas

            $this->validate([
                'password' => 'required|min:6|max:30',
                'password_confirmation' => 'required|same:password',
                'terminos' => 'accepted',
            ]);

            // Registrar la persona
            $persona = $this->personaService->registrar([
                'tipodocumento_catalogo' => CatalogoHijoEnum::DNI->value,
                'numerodocumento_persona' => $this->dni,
                'nombre_persona' => $this->nombres,
                'apellidopaterno_persona' => $this->apellidoPaterno,
                'apellidomaterno_persona' => $this->apellidoMaterno,
                'celular_persona' => $this->celular,
                'correo_persona' => $this->correo,
                'estado_persona' => EstadoEnum::HABILITADO
            ]);

            // Registrar el usuario
            $usuario = $this->usuarioService->registrar([
                'id_persona' => $persona->id_persona,
                'codigo_usuario' => $this->usuarioService->generarCodigo(),
                'nombrejuego_usuario' =>  strtoupper(substr($persona->nombre_persona, 0, 1)) . '' . strtolower($persona->apellidopaterno_persona),
                'nombre_usuario' => $this->correo,
                'clave_usuario' => bcrypt($this->password),
                'tipousuario_catalogo' => CatalogoHijoEnum::JUGADOR->value,
                'estado_usuario' => EstadoEnum::HABILITADO
            ]);

            $mensaje = mensajeToastr(true, true, '3000', 'Éxito', 'success', 'Cuenta creada con éxito', 'top', 'right');
            $this->registroCompletado = true;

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

            // Redirigir solo si todo fue exitoso
            if ($this->registroCompletado) {
                $this->dispatch('redirigirLogin');
            }
        }
    }

    public function render()
    {
        return view('livewire.seguridad.auth.registro');
    }
}
