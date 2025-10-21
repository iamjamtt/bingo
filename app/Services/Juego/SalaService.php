<?php

namespace App\Services\Juego;

use App\Models\Sala;
use App\Repositories\Juego\Sala\SalaRepositoryInterface;
use App\Services\Juego\SalaTemporalService;
use App\Services\Juego\SalaParticipanteServiceService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Enums\CatalogoHijoEnum;
use Exception;

class SalaService
{
    /**
     * Create a new class instance.
     */

    protected SalaTemporalService $salaTemporalService;
    protected SalaParticipanteService $salaParticipanteService;

    public function __construct(private SalaRepositoryInterface $repository)
    {
        $this->salaTemporalService = resolve(SalaTemporalService::class);
        $this->salaParticipanteService = resolve(SalaParticipanteService::class);
    }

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

    // Listar con relaciones precargadas por estados
    public function listarConRelacionesPorEstados(array $relaciones = [], array $estados = [])
    {
        return $this->repository->listarConRelacionesPorEstados($relaciones, $estados);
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
            $sala = $this->repository->registrar($datos);

            DB::commit();
            return $sala;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al registrar la sala.');
        }
    }

    // Modificar
    public function modificar(array $datos, Sala $sala)
    {
        DB::beginTransaction();

        try {
            // Modificar
            $sala = $this->repository->modificar($datos, $sala);

            DB::commit();
            return $sala;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al modificar la sala.');
        }
    }

    // Eliminar
    public function eliminar(Sala $sala, array $relaciones = [])
    {
        DB::beginTransaction();

        try {

            // Verificar si tiene relaciones existentes
            if ($this->repository->verificarRelaciones($sala, $relaciones)) {
                throw new \Exception('No se puede eliminar la sala porque tiene relaciones existentes.');
            }

            // Eliminar
            $sala = $this->repository->eliminar($sala);

            DB::commit();
            return $sala;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al eliminar la sala.');
        }
    }

    // Generar código
    public function generarCodigo(string $prefijo): string
    {
        return $this->repository->generarCodigo($prefijo);
    }

    // Registrar completo
    public function registrarCompleto(int $idSalatemporal)
    {
        DB::beginTransaction();

        try {
            // Obtener sala temporal
            $salaTemporal = $this->salaTemporalService->obtenerPorId(['participantes'], $idSalatemporal);
            $salaParticipantesTemporal = $salaTemporal->participantes;

            // Registrar sala
            $sala = $this->repository->registrar([
                'codigo_sala' => $this->generarCodigo('SA'),
                'nombre_sala' => 'SALA ' . Auth::user()->nombrejuego_usuario,
                'id_usuario_host' => Auth::user()->id_usuario,
                'rondas_sala' => $salaTemporal->rondas_sala,
                'tipoganador_catalogo' => $salaTemporal->tipoganador_catalogo,
                'montoganador_sala' => $salaTemporal->montoganador_sala,
                'montocomision_sala' => $salaTemporal->montocomision_sala,
                'cantidadparticipantes_sala' => count($salaParticipantesTemporal),
                'estadosala_catalogo' => CatalogoHijoEnum::EN_CURSO
            ]);

            // Registrar participantes
            foreach ($salaParticipantesTemporal as $participante) {
                $this->salaParticipanteService->registrar([
                    'rolparticipante_catalogo' => $participante->rolparticipante_catalogo,
                    'estadoparticipante_catalogo' => CatalogoHijoEnum::CONFIRMADO->value,
                    'id_sala' => $sala->id_sala,
                    'id_usuario' => $participante->id_usuario,
                ]);
            }

            DB::commit();
            return $sala;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al registrar la sala.');
        }
    }
}
