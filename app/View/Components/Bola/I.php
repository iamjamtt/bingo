<?php

namespace App\View\Components\Bola;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class I extends Component
{
    public $tamanho;

    public function __construct($tamanho = 100)
    {
        $this->tamanho = $tamanho;
    }

    public function render(): View|Closure|string
    {
        return view('components.bola.i');
    }
}
