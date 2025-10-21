<?php

namespace App\Repositories\Seguridad\Persona;

use App\Models\Persona;
use App\Traits\BaseRepositoryTrait;

class PersonaRepository implements PersonaRepositoryInterface
{
    use BaseRepositoryTrait;

    protected $model;

    public function __construct(Persona $persona)
    {
        $this->model = $persona;
    }

    // Encontrar por numero de documento
    public function obtenerPorNumeroDocumento(array $relaciones = [], string $numeroDocumento)
    {
        return $this->model::with($relaciones)
            ->where('numerodocumento_persona', $numeroDocumento)
            ->first();
    }
}
