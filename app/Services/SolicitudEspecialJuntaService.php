<?php

namespace App\Services;

/**
 * Diferencia una ficha dimensional catalogada de una solicitud de fabricacion
 * bajo especificacion. Un patron no catalogado NUNCA se declara conforme
 * a una norma ni recibe una geometria inventada.
 */
final class SolicitudEspecialJuntaService
{
    private const OPCIONES_ORIGINALES = [
        'ASME 125/150 A',
        'ASME 250/300 A',
        'ASME B16.47 Serie A Clase 150',
        'ASME B16.47 Serie B Clase 150',
        'ANSI B16.5 #150',
        'ANSI B16.5 #300',
        'SAE 3000',
        'DIN 20504',
        'DIN 2501',
    ];

    public static function normativaPermitida(string $normativa): bool
    {
        return in_array(trim($normativa), self::OPCIONES_ORIGINALES, true);
    }

    public static function esEspecial(
        string $modelo,
        array $dimensiones,
        string $normativa,
        bool $solicitada
    ): bool {
        // Otros cuatro modelos: la tabla original no contiene cuatro
        // dimensiones de brida verificadas; el dato es solo referencia.
        if (!in_array($modelo, ['1110', '2210'], true)) {
            return true;
        }

        return $solicitada
            || !DimensionesBridaService::combinacionDisponible(
                $dimensiones, $modelo, $normativa
            );
    }

    /**
     * Para solicitudes especiales en tablas de 12 columnas, sustituye
     * SOLO la geometria de conexion por texto sin valor dimensional.
     * Se mantienen exactamente el cuerpo y el resto del catalogo original.
     * $desplazamiento = 1 en el formulario y 0 en el PDF.
     */
    public static function sinGeometriaNormativa(
        array $dimensiones,
        string $modelo,
        int $desplazamiento = 0
    ): array {
        if (!in_array($modelo, ['1110', '2210'], true)
            || count($dimensiones) !== 12 + $desplazamiento) {
            return $dimensiones;
        }

        foreach ([2, 3, 4, 5] as $columna) {
            $dimensiones[$desplazamiento + $columna] = 'Por definir';
        }

        return $dimensiones;
    }
}
