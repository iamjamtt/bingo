<?php

namespace App\Repositories\Juego\Sala;

use App\Models\Sala;
use App\Traits\BaseRepositoryTrait;

class SalaRepository implements SalaRepositoryInterface
{
    use BaseRepositoryTrait;

    protected $model;

    public function __construct(Sala $sala)
    {
        $this->model = $sala;
    }

    // Listar con relaciones precargadas por estados
    public function listarConRelacionesPorEstados(array $relaciones = [], array $estados = [])
    {
        return $this->model::with($relaciones)
            ->whereIn('estadosala_catalogo', $estados)
            ->orderBy('id_sala', 'desc')
            ->get();
    }

    // Generar código
    public function generarCodigo(string $prefijo): string
    {
        $anio = date('y');

        // Buscar el último código incluso los eliminados
        $ultimo = $this->model::withTrashed()
            ->orderByDesc('id_sala')
            ->first();

        if ($ultimo) {
            // Extraer parte numérica
            $correlativoActual = intval(substr($ultimo->codigo_sala, 4));
            $nuevoCorrelativo = $correlativoActual + 1;
        } else {
            $nuevoCorrelativo = 1;
        }

        return $prefijo . $anio . '' . str_pad($nuevoCorrelativo, 6, '0', STR_PAD_LEFT);
    }

}
