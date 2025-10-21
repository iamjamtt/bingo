<?php

namespace App\Enums;

enum CatalogoHijoEnum: int
{
    // TIPO DOCUMENTO IDENTIDAD
    case DNI = 10;

    // TIPO USUARIO
    case ADMINISTRADOR = 16;
    case JUGADOR = 17;

    // TIPO GANADOR
    case UNICO = 19;
    case MULTIPLE = 20;

    // ESTADO SALA
    case CREADA = 22;
    case EN_CURSO = 23;
    case FINALIZADA = 24;
    case CANCELADA = 25;
    case EN_JUEGO = 33;

    // ROL PARTICIPANTE
    case RP_JUGADOR = 27;
    case RP_MODERADOR = 28;

    // ESTADO PARTICIPANTE
    case INVITADO = 30;
    case CONFIRMADO = 31;
    case EXPULSADO = 32;

    public function descripcion(): string
    {
        return match ($this) {
            self::RP_JUGADOR => 'Jugador',
            self::RP_MODERADOR => 'Moderador',

            self::CREADA => 'creada',
            self::EN_CURSO => 'en curso',
            self::FINALIZADA => 'finalizada',
            self::CANCELADA => 'cancelada',
            self::EN_JUEGO => 'en juego',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::RP_JUGADOR => 'primary',
            self::RP_MODERADOR => 'warning',

            self::CREADA => 'info',
            self::EN_CURSO => 'warning',
            self::FINALIZADA => 'danger',
            self::CANCELADA => 'dark',
            self::EN_JUEGO => 'success',
        };
    }

}
