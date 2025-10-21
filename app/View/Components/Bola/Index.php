<?php

namespace App\View\Components\Bola;

use Illuminate\View\Component;

class Index extends Component
{
    public $tamanho;
    public $style;

    public function __construct($tamanho = 100, $style = '')
    {
        $this->tamanho = $tamanho;
        $this->style = $style;
    }

    public function render()
    {
        return view('components.bola.index');
    }
}
