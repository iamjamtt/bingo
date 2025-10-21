<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class InvitacionSalaEnviada implements ShouldBroadcast
{
    use SerializesModels;

    public $salaId;
    public $usuarioId;
    public $datos;

    public function __construct($salaId, $usuarioId, $datos)
    {
        $this->salaId = $salaId;
        $this->usuarioId = $usuarioId;
        $this->datos = $datos;
    }

    public function broadcastOn()
    {
        return new PrivateChannel("usuario.{$this->usuarioId}");
    }

    public function broadcastWith()
    {
        return [
            'salaId' => $this->salaId,
            'datos'  => $this->datos
        ];
    }
}
