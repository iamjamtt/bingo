<?php

use Carbon\Carbon;
use Illuminate\Support\Collection;

if (!function_exists('mensajeToastr')) {
    // Función para mostrar mensajes con Toastr
    function mensajeToastr(
        $boton_cerrar,
        $progreso_avance,
        $duracion,
        $titulo,
        $tipo,
        $mensaje,
        $posicion_y,
        $posicion_x
    ): Collection {
        $mensaje = collect([
            'boton_cerrar' => $boton_cerrar,
            'progreso_avance' => $progreso_avance,
            'duracion' => $duracion,
            'titulo' => $titulo,
            'tipo' => $tipo,
            'mensaje' => $mensaje,
            'posicion_y' => $posicion_y,
            'posicion_x' => $posicion_x,
        ]);
        return $mensaje;
    }
}

if (!function_exists('formatoFechaText')) {
    function formatoFechaText($fecha)
    {
        // Validar que la fecha sea válida
        if (!$fecha) {
            return null;
        }

        // Crear una instancia de Carbon con la fecha
        $date = Carbon::parse($fecha);

        // Configurar el idioma español
        $date->locale('es'); // Establecer el idioma español

        // Formatear la fecha de la manera que deseas
        return $date->translatedFormat('d M Y h:i a');
    }
}

if (!function_exists('formatoSoloFechaText')) {
    function formatoSoloFechaText($fecha)
    {
        // Validar que la fecha sea válida
        if (!$fecha) {
            return null;
        }

        // Crear una instancia de Carbon con la fecha
        $date = Carbon::parse($fecha);

        // Configurar el idioma español
        $date->locale('es'); // Establecer el idioma español

        // Formatear la fecha de la manera que deseas
        return $date->translatedFormat('d M Y');
    }
}

if (!function_exists('formatoJson')) {
    function formatoJson($json)
    {
        // Intentar decodificar el JSON
        $decoded = json_decode($json, true);

        // Verificar si la decodificación fue exitosa y el resultado es un array o un objeto
        if (json_last_error() === JSON_ERROR_NONE && (is_array($decoded) || is_object($decoded))) {
            // Devolver una representación formateada y legible
            return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        // Si no es un JSON válido, devolver el string original
        return $json;
    }
}
