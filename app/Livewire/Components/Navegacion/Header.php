<?php

namespace App\Livewire\Components\Navegacion;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Header extends Component
{
    public $isLogged = false;

    public function render()
    {
        return view('livewire.components.navegacion.header');
    }

    public function mount()
    {
        $this->isLogged = Auth::check();
    }
}
