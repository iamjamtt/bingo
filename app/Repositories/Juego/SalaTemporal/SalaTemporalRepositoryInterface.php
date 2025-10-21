<?php

namespace App\Repositories\Juego\SalaTemporal;

use App\Models\SalaTemporal;

interface SalaTemporalRepositoryInterface
{
    // Listar todos
    public function listar();

    // Encontrar por id
    public function obtenerPorId(array $relaciones = [], int $id);

    // Listar con relaciones precargadas
    public function listarConRelaciones(array $relaciones = []);

    // Listar paginados con relaciones precargadas
    public function listarPaginado(array $relaciones = [], int $paginado = 10, ?string $buscar = null, string $columnaOrden, string $orden = 'asc');

    // Buscar por coincidencia
    public function buscar(?string $buscar);

    // Registrar
    public function registrar(array $datos);

    // Modificar
    public function modificar(array $datos, SalaTemporal $salaTemporal);

    // Eliminar
    public function eliminar(SalaTemporal $salaTemporal);

    //Verifica si un modelo tiene relaciones existentes.
    public function verificarRelaciones(SalaTemporal $salaTemporal, array $relaciones);
}
