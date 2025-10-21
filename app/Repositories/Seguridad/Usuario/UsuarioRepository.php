<?php

namespace App\Repositories\Seguridad\Usuario;

use App\Enums\EstadoEnum;
use App\Models\Usuario;
use App\Traits\BaseRepositoryTrait;
use Illuminate\Support\Facades\DB;

class UsuarioRepository implements UsuarioRepositoryInterface
{
    use BaseRepositoryTrait;

    protected $model;

    public function __construct(Usuario $usuario)
    {
        $this->model = $usuario;
    }

    // Encontrar un usuario por nombre de usuario y retornar su id
    public function obtenerPorNombre(string $usuario)
    {
        $usuario = $this->model::where('nombrejuego_usuario', strtoupper($usuario))->orWhere('codigo_usuario', strtoupper($usuario))->first();
        return $usuario;
    }

    // Listar todos los registros habilitados
    public function buscarHabilitados($buscar, $limite = null)
    {
        return Usuario::with('persona')
            ->buscar($buscar)
            ->estado(EstadoEnum::HABILITADO)
            ->limite($limite)
            ->get();
    }

    // Buscar un usuario por nombre de usuario
    public function buscarPorNombreUsuario(string $nombreUsuario): ?Usuario
    {
        return $this->model::where('nombre_usuario', strtoupper($nombreUsuario))->first();
    }

    // Autenticar un usuario
    public function autenticar(string $correo, string $contrasenha, int $tipoUsuario): ?Usuario
    {
        $usuario = $this->model->where('nombre_usuario', $correo)
            ->estado(EstadoEnum::HABILITADO)
            ->tipoUsuario($tipoUsuario)
            ->first();

        if (!$usuario || !password_verify($contrasenha, $usuario->clave_usuario)) {
            return null;
        }

        return $usuario;
    }

    // Verificar si un usuario tiene un permiso
    public function verificarPermiso(int $idUsuario, string $accion, string $menu)
    {
        DB::connection('mysql')->statement("SET @permiso = 0");

        DB::connection('mysql')->statement(
            "CALL sp_verificarPermiso(:idUsuario, :accion, :menu, @permiso)", [
                'idUsuario' => $idUsuario,
                'accion' => $accion,
                'menu' => $menu
            ]
        );

        $resultado = DB::connection('mysql')->select("SELECT @permiso AS tienePermiso");

        return (bool) $resultado[0]->tienePermiso;
    }

    // Generar código
    public function generarCodigo(): string
    {
        // Buscar el último código incluso los eliminados
        $ultimo = $this->model::withTrashed()
            ->orderByDesc('id_usuario')
            ->first();

        if ($ultimo) {
            // Extraer parte numérica
            $correlativoActual = (int) $ultimo->codigo_usuario;
            $nuevoCorrelativo = $correlativoActual + 1;
        } else {
            $nuevoCorrelativo = 1;
        }

        return str_pad($nuevoCorrelativo, 9, '0', STR_PAD_LEFT);
    }
}
