<?php

namespace App\Enums;

enum EstadoEnum: string
{
    case HABILITADO = 'HAB';
    case DESHABILITADO = 'DES';

    public function descripcion(): string
    {
        return match ($this) {
            self::HABILITADO => 'Habilitado',
            self::DESHABILITADO => 'Deshabilitado',
        };
    }
}
