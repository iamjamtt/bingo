<?php

namespace App\Services\Juego;

use App\Models\SalaTemporal;
use App\Repositories\Juego\SalaTemporal\SalaTemporalRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class SalaTemporalService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private SalaTemporalRepositoryInterface $repository)
    {}

    // Listar todos
    public function listar()
    {
        return $this->repository->listar();
    }

    // Encontrar por id
    public function obtenerPorId(array $relaciones = [], int $id)
    {
        return $this->repository->obtenerPorId($relaciones, $id);
    }

    // Listar con relaciones precargadas
    public function listarConRelaciones(array $relaciones = [])
    {
        return $this->repository->listarConRelaciones($relaciones);
    }

    // Listar paginados con relaciones precargadas
    public function listarPaginado(array $relaciones = [], int $paginado = 10, ?string $buscar = null, string $columnaOrden = 'id_sala', string $orden = 'asc')
    {
        return $this->repository->listarPaginado($relaciones, $paginado, $buscar, $columnaOrden, $orden);
    }

    // Buscar por coincidencia
    public function buscar($buscar)
    {
        return $this->repository->buscar($buscar);
    }

    // Registrar
    public function registrar(array $datos)
    {
        DB::beginTransaction();

        try {
            // Crear
            $salaTemporal = $this->repository->registrar($datos);

            DB::commit();
            return $salaTemporal;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al registrar la sala temporal.');
        }
    }

    // Modificar
    public function modificar(array $datos, SalaTemporal $salaTemporal)
    {
        DB::beginTransaction();

        try {
            // Modificar
            $salaTemporal = $this->repository->modificar($datos, $salaTemporal);

            DB::commit();
            return $salaTemporal;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al modificar la sala temporal.');
        }
    }

    // Eliminar
    public function eliminar(SalaTemporal $salaTemporal, array $relaciones = [])
    {
        DB::beginTransaction();

        try {

            // Verificar si tiene relaciones existentes
            if ($this->repository->verificarRelaciones($salaTemporal, $relaciones)) {
                throw new \Exception('No se puede eliminar la sala temporal porque tiene relaciones existentes.');
            }

            // Eliminar
            $salaTemporal = $this->repository->eliminar($salaTemporal);

            DB::commit();
            return $salaTemporal;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al eliminar la sala temporal.');
        }
    }
}
