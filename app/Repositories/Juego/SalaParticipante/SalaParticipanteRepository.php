<?php

namespace App\Repositories\Juego\SalaParticipante;

use App\Models\SalaParticipante;
use App\Traits\BaseRepositoryTrait;

class SalaParticipanteRepository implements SalaParticipanteRepositoryInterface
{
    use BaseRepositoryTrait;

    protected $model;

    public function __construct(SalaParticipante $salaParticipante)
    {
        $this->model = $salaParticipante;
    }
}
