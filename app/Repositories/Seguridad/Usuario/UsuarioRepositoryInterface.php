<?php

namespace App\Repositories\Seguridad\Usuario;

use App\Models\Usuario;

interface UsuarioRepositoryInterface
{
    // Listar todos los registros
    public function listar();

    // Encontrar un registro por id
    public function obtenerPorId(array $relaciones = [], int $id);

    // Encontrar un usuario por nombre de usuario y retornar su id
    public function obtenerPorNombre(string $usuario);

    // Listar con relaciones precargadas
    public function listarConRelaciones(array $relaciones = []);

    // Listar registros paginados con relaciones precargadas y búsqueda
    public function listarPaginado(array $relaciones = [], int $paginado = 10, ?string $buscar = null, string $columnaOrden, string $orden = 'asc');

    // Listar habilitados
    public function buscarHabilitados($buscar, $limite = null);

    // Buscar registros por coincidencia
    public function buscar(?string $buscar);

    // Registrar un nuevo registro
    public function registrar(array $datos);

    // Modificar un registro
    public function modificar(array $datos, Usuario $usuario);

    // Eliminar un registro
    public function eliminar(Usuario $usuario);

    // Verifica si un modelo tiene relaciones existentes.
    public function verificarRelaciones(Usuario $usuario, array $relaciones);

    // Buscar un usuario por nombre de usuario
    public function buscarPorNombreUsuario(string $nombreUsuario): ?Usuario;

    // Autenticar un usuario
    public function autenticar(string $correo, string $contrasenha, int $tipoUsuario): ?Usuario;

    // Verificar si un usuario tiene un permiso
    public function verificarPermiso(int $idUsuario, string $accion, string $menu);

    // Generar código
    public function generarCodigo(): string;
}
