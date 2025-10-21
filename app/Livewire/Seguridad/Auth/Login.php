<?php

namespace App\Livewire\Seguridad\Auth;

use Livewire\Component;
use App\Enums\CatalogoHijoEnum;
use App\Services\Seguridad\UsuarioService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.auth')]
#[Title('Login | Bingo')]

class Login extends Component
{
    protected UsuarioService $usuarioService;

    
    public $correo = '';
    public $contrasenha = '';
    public $remember = false;

    public function __construct()
    {
        $this->usuarioService = resolve(UsuarioService::class);
    }

    public function iniciarSesion()
    {
        $this->validate([
            'correo' => 'required|email',
            'contrasenha' => 'required',
        ], [], [
            'correo' => 'usuario',
            'contrasenha' => 'contraseña',
        ]);

        try {
            $autenticado = $this->usuarioService->autenticar(
                $this->correo,
                $this->contrasenha,
                CatalogoHijoEnum::JUGADOR->value
            );

            if ($autenticado) {
                Auth::login($autenticado, $this->remember);
                Session::regenerate();
                return redirect()->intended('/inicio');
            } else {
                $this->addError('correo', 'Estas credenciales son incorrectas.');
                $this->addError('contrasenha', 'Estas credenciales son incorrectas.');
            }
        } catch (\Exception $e) {
            $this->addError('correo', 'Estas credenciales son incorrectas.');
            $this->addError('contrasenha', 'Estas credenciales son incorrectas.');
        }
    }

    public function cerrarSesion()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.seguridad.auth.login');
    }
}
