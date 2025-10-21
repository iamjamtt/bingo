<?php

namespace App\Livewire\Seguridad\Auth;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Exception;

#[Layout('components.layouts.auth-create')]
#[Title('Restablecer contraseña | Bingo')]

class RestablecerContrasenha extends Component
{
    // Indicador de si el registro se completó
    public bool $registroCompletado = false;

    // Variables de registro
    #[Validate('required|email|max:150', 'correo electrónico')]
    public $correo;

    public function enviarCorreo()
    {
        $mensaje = null;

        try {

            // Limpiar campos
            $this->correo = limpiarCadena($this->correo, true, true, false); // No convertir a mayúsculas

            $this->validate();

            // Enviar a correo

            $mensaje = mensajeToastr(true, true, '5000', 'Info', 'info', 'Recuperación de contraseña en desarrollo', 'top', 'right');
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
        return view('livewire.seguridad.auth.restablecer-contrasenha');
    }
}
