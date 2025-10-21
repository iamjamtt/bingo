<?php

namespace App\Repositories\Juego\SalaTemporal;

use App\Models\SalaTemporal;
use App\Traits\BaseRepositoryTrait;

class SalaTemporalRepository implements SalaTemporalRepositoryInterface
{
    use BaseRepositoryTrait;

    protected $model;

    public function __construct(SalaTemporal $salaTemporal)
    {
        $this->model = $salaTemporal;
    }
}
