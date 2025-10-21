<?php

namespace App\Livewire\Inicio;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Bienvenido | Bingo')]

class InicioInvitado extends Component
{
    public function render()
    {
        return view('livewire.inicio.inicio-invitado');
    }
}
