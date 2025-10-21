<?php

namespace App\Services\Seguridad;

use App\Models\Persona;
use App\Repositories\Seguridad\Persona\PersonaRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class PersonaService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private PersonaRepositoryInterface $repository)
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
    public function listarPaginado(array $relaciones = [], int $paginado = 10, ?string $buscar = null, string $columnaOrden = 'id_persona', string $orden = 'asc')
    {
        return $this->repository->listarPaginado($relaciones, $paginado, $buscar, $columnaOrden, $orden);
    }

    // Buscar por coincidencia
    public function buscar($buscar)
    {
        return $this->repository->buscar($buscar);
    }

    // Encontrar por numero de documento
    public function obtenerPorNumeroDocumento(array $relaciones = [], string $numeroDocumento)
    {
        return $this->repository->obtenerPorNumeroDocumento($relaciones, $numeroDocumento);
    }

    // Registrar
    public function registrar(array $datos)
    {
        DB::beginTransaction();

        try {
            // Crear
            $persona = $this->repository->registrar($datos);

            DB::commit();
            return $persona;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al registrar la persona.');
        }
    }

    // Modificar
    public function modificar(array $datos, Persona $persona)
    {
        DB::beginTransaction();

        try {
            // Modificar
            $persona = $this->repository->modificar($datos, $persona);

            DB::commit();
            return $persona;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al modificar la persona.');
        }
    }

    // Eliminar
    public function eliminar(Persona $persona, array $relaciones = [])
    {
        DB::beginTransaction();

        try {

            // Verificar si tiene relaciones existentes
            if ($this->repository->verificarRelaciones($persona, $relaciones)) {
                throw new \Exception('No se puede eliminar la persona porque tiene relaciones existentes.');
            }

            // Eliminar
            $persona = $this->repository->eliminar($persona);

            DB::commit();
            return $persona;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al eliminar la persona.');
        }
    }
}
