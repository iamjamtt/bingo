<?php

namespace App\Services\Juego;

use App\Models\SalaParticipante;
use App\Repositories\Juego\SalaParticipante\SalaParticipanteRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class SalaParticipanteService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private SalaParticipanteRepositoryInterface $repository)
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
            $salaParticipante = $this->repository->registrar($datos);

            DB::commit();
            return $salaParticipante;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al registrar la sala participante.');
        }
    }

    // Modificar
    public function modificar(array $datos, SalaParticipante $salaParticipante)
    {
        DB::beginTransaction();

        try {
            // Modificar
            $salaParticipante = $this->repository->modificar($datos, $salaParticipante);

            DB::commit();
            return $salaParticipante;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al modificar la sala participante.');
        }
    }

    // Eliminar
    public function eliminar(SalaParticipante $salaParticipante, array $relaciones = [])
    {
        DB::beginTransaction();

        try {

            // Verificar si tiene relaciones existentes
            if ($this->repository->verificarRelaciones($salaParticipante, $relaciones)) {
                throw new \Exception('No se puede eliminar la sala porque tiene relaciones existentes.');
            }

            // Eliminar
            $salaParticipante = $this->repository->eliminar($salaParticipante);

            DB::commit();
            return $salaParticipante;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al eliminar la sala.');
        }
    }
}
