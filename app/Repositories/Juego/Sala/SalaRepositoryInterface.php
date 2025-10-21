<?php

namespace App\Repositories\Juego\Sala;

use App\Models\Sala;

interface SalaRepositoryInterface
{
    // Listar todos
    public function listar();

    // Encontrar por id
    public function obtenerPorId(array $relaciones = [], int $id);

    // Listar con relaciones precargadas
    public function listarConRelaciones(array $relaciones = []);

    // Listar con relaciones precargadas por estados
    public function listarConRelacionesPorEstados(array $relaciones = [], array $estados = []);

    // Listar paginados con relaciones precargadas
    public function listarPaginado(array $relaciones = [], int $paginado = 10, ?string $buscar = null, string $columnaOrden, string $orden = 'asc');

    // Buscar por coincidencia
    public function buscar(?string $buscar);

    // Registrar
    public function registrar(array $datos);

    // Modificar
    public function modificar(array $datos, Sala $sala);

    // Eliminar
    public function eliminar(Sala $sala);

    //Verifica si un modelo tiene relaciones existentes.
    public function verificarRelaciones(Sala $sala, array $relaciones);

    // Generar código
    public function generarCodigo(string $prefijo): string;
}
