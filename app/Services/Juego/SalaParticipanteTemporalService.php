<?php

namespace App\Services\Juego;

use App\Models\SalaParticipanteTemporal;
use App\Models\SalaTemporal;
use App\Repositories\Juego\SalaParticipanteTemporal\SalaParticipanteTemporalRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Events\InvitacionSalaEnviada;
use App\Services\Seguridad\UsuarioService;
use App\Enums\CatalogoHijoEnum;
use Exception;

class SalaParticipanteTemporalService
{
    /**
     * Create a new class instance.
     */

    protected UsuarioService $usuarioService;

    public function __construct(private SalaParticipanteTemporalRepositoryInterface $repository)
    {
        $this->usuarioService = resolve(UsuarioService::class);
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
            $salaParticipanteTemporal = $this->repository->registrar($datos);

            DB::commit();
            return $salaParticipanteTemporal;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al registrar la sala participante temporal.');
        }
    }

    // Modificar
    public function modificar(array $datos, SalaParticipanteTemporal $salaParticipanteTemporal)
    {
        DB::beginTransaction();

        try {
            // Modificar
            $salaParticipanteTemporal = $this->repository->modificar($datos, $salaParticipanteTemporal);

            DB::commit();
            return $salaParticipanteTemporal;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al modificar la sala participante temporal.');
        }
    }

    // Eliminar
    public function eliminar(SalaParticipanteTemporal $salaParticipanteTemporal, array $relaciones = [])
    {
        DB::beginTransaction();

        try {

            // Verificar si tiene relaciones existentes
            if ($this->repository->verificarRelaciones($salaParticipanteTemporal, $relaciones)) {
                throw new \Exception('No se puede eliminar la sala porque tiene relaciones existentes.');
            }

            // Eliminar
            $salaParticipanteTemporal = $this->repository->eliminar($salaParticipanteTemporal);

            DB::commit();
            return $salaParticipanteTemporal;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al eliminar la sala.');
        }
    }

    public function invitarParticipante(SalaTemporal $sala, string $usuario)
    {
        $usuario = $this->usuarioService->obtenerPorNombre($usuario);

        // Verficar si usuario no existe
        if (!$usuario) {
            throw new Exception('El usuario no existe.');
        }

        $participante = $this->registrar([
            'id_sala' => $sala->id_sala,
            'id_usuario' => $usuario->id_usuario,
            'rolparticipante_catalogo' => CatalogoHijoEnum::RP_JUGADOR->value,
            'estadoparticipante_catalogo' => CatalogoHijoEnum::CONFIRMADO->value
        ]);

        // Disparar notificación en tiempo real
        event(new InvitacionSalaEnviada(
            $sala->id_sala,
            $usuario->id_usuario,
            [
                'moderador' => $sala->id_usuario_host,
                'nombreSala' => $sala->nombre_sala ?? 'Sala desconocida'
            ]
        ));

        return $usuario;
    }

    public function aceptarInvitacion(SalaParticipanteTemporal $participante)
    {
        $participante->update([
            'estadoparticipante_catalogo' => 'aceptado'
        ]);
        return $participante;
    }

    public function rechazarInvitacion(SalaParticipanteTemporal $participante)
    {
        $participante->update([
            'estadoparticipante_catalogo' => 'rechazado'
        ]);
        return $participante;
    }
}
