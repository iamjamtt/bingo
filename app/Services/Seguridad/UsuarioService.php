<?php

namespace App\Services\Seguridad;

use App\Models\Usuario;
use App\Repositories\Seguridad\Usuario\UsuarioRepositoryInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Session;
use PDOException;
use Exception;

class UsuarioService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private UsuarioRepositoryInterface $repository) {}

    // Listar todos los usuarios
    public function listar()
    {
        return $this->repository->listar();
    }

    // Encontrar un usuario por id
    public function obtenerPorId(array $relaciones = [], int $id)
    {
        return $this->repository->obtenerPorId($relaciones, $id);
    }

    // Encontrar un usuario por nombre de usuario y retornar su nombre
    public function obtenerPorNombre(string $usuario)
    {
        return $this->repository->obtenerPorNombre($usuario);
    }

    // Listar usuarios paginados con relaciones precargadas y búsqueda
    public function listarPaginado(array $relaciones = [], int $paginado = 10, ?string $buscar = null, string $columna_orden = 'id_usuario', string $orden = 'asc')
    {
        return $this->repository->listarPaginado($relaciones, $paginado, $buscar, $columna_orden, $orden);
    }

    // Buscar usuarios por coincidencia
    public function buscarHabilitados($buscar, $limite = null)
    {
        return $this->repository->buscarHabilitados($buscar, $limite);
    }

    // Buscar usuarios por coincidencia
    public function buscar(?string $buscar)
    {
        return $this->repository->buscar($buscar);
    }

    // Registrar un nuevo usuario
    public function registrar(array $datos)
    {
        // if (!Gate::allows('autorizacion', ['REGISTRAR', 'USUARIO'])) {
        //     throw new \Exception(config('settings.mensaje_error_acceso') . 'registrar usuarios' . config('settings.mensaje_final_error_acceso'));
        // }
        DB::beginTransaction();

        try {
            // Verificar si el nombre de usuario ya existe
            $usuarioExistente = $this->repository->buscarPorNombreUsuario($datos['nombre_usuario']);
            if ($usuarioExistente) {
                throw new \Exception('El nombre de usuario ya está en uso.');
            }

            // Registrar el usuario
            $usuario = $this->repository->registrar($datos);

            // Validar que se registró correctamente
            if (!$usuario || !$usuario->id_usuario) {
                throw new \Exception('No se pudo registrar el usuario.');
            }

            DB::commit();

            return $usuario;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Error al registrar el usuario.');
        }
    }

    // Modificar un usuario
    public function modificar(array $datos, Usuario $usuario)
    {
        // if (!Gate::allows('autorizacion', ['MODIFICAR', 'USUARIO'])) {
        //     throw new \Exception(config('settings.mensaje_error_acceso') . 'modificar usuarios' . config('settings.mensaje_final_error_acceso'));
        // }
        DB::beginTransaction();

        try {
            // Verificar si el nombre de usuario ya existe (excepto para el usuario actual)
            $usuarioExistente = $this->repository->buscarPorNombreUsuario($datos['nombre_usuario']);
            if ($usuarioExistente && $usuarioExistente->id_usuario !== $usuario->id_usuario) {
                throw new \Exception('El nombre de usuario ya está en uso.');
            }
            // Modificar el usuario
            $usuario = $this->repository->modificar($datos, $usuario);

            DB::commit();
            return $usuario;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al modificar el usuario.');
        }
    }

    // Cambiar el estado de un usuario
    public function cambiar_estado(Usuario $usuario, $estado)
    {
        // if (!Gate::allows('autorizacion', ['CAMBIAR ESTADO', 'USUARIO'])) {
        //     throw new \Exception(config('settings.mensaje_error_acceso') . 'cambiar el estado de usuarios' . config('settings.mensaje_final_error_acceso'));
        // }
        DB::beginTransaction();

        try {
            // Cambiar el estado del usuario
            $usuario = $this->repository->modificar(['estado_usuario' => $estado], $usuario);
            DB::commit();
            return $usuario;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al cambiar el estado del usuario.');
        }
    }

    // Eliminar un usuario
    public function eliminar(Usuario $usuario, array $relaciones = [])
    {
        // if (!Gate::allows('autorizacion', ['ELIMINAR', 'USUARIO'])) {
        //     throw new \Exception(config('settings.mensaje_error_acceso') . 'eliminar usuarios' . config('settings.mensaje_final_error_acceso'));
        // }
        DB::beginTransaction();

        try {
            // Verificar si tiene relaciones existentes
            if ($this->repository->verificarRelaciones($usuario, $relaciones)) {
                throw new \Exception('No se puede eliminar el usuario porque tiene relaciones existentes.');
            }

            // Eliminar 
            $this->repository->eliminar($usuario);

            DB::commit();
            return $usuario;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('Ocurrió un error al eliminar usuario.');
        }
    }

    // Método para autenticar usuario
    public function autenticar(string $correo, string $contrasenha, int $tipoUsuario)
    {
        try {
            $autenticado = $this->repository->autenticar($correo, $contrasenha, $tipoUsuario);

            if (!$autenticado) {
                throw new Exception("Estas credenciales son incorrectas.");
            }

            return $autenticado;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    // Generar código
    public function generarCodigo(): string
    {
        return $this->repository->generarCodigo();
    }
}
