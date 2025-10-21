<?php

namespace App\Repositories\Seguridad\Persona;

use App\Models\Persona;

interface PersonaRepositoryInterface
{
    // Listar todos
    public function listar();

    // Encontrar por id
    public function obtenerPorId(array $relaciones = [], int $id);

    // Encontrar por numero de documento
    public function obtenerPorNumeroDocumento(array $relaciones = [], string $numeroDocumento);

    // Listar con relaciones precargadas
    public function listarConRelaciones(array $relaciones = []);

    // Listar paginados con relaciones precargadas
    public function listarPaginado(array $relaciones = [], int $paginado = 10, ?string $buscar = null, string $columnaOrden, string $orden = 'asc');

    // Buscar por coincidencia
    public function buscar(?string $buscar);

    // Registrar
    public function registrar(array $datos);

    // Modificar
    public function modificar(array $datos, Persona $persona);

    // Eliminar
    public function eliminar(Persona $persona);

    //Verifica si un modelo tiene relaciones existentes.
    public function verificarRelaciones(Persona $persona, array $relaciones);
}
