<?php

namespace App\Repositories\Juego\SalaParticipanteTemporal;

use App\Models\SalaParticipanteTemporal;
use App\Traits\BaseRepositoryTrait;

class SalaParticipanteTemporalRepository implements SalaParticipanteTemporalRepositoryInterface
{
    use BaseRepositoryTrait;

    protected $model;

    public function __construct(SalaParticipanteTemporal $salaParticipanteTemporal)
    {
        $this->model = $salaParticipanteTemporal;
    }
}
