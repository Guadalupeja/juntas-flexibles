<?php

namespace App\Services;

final class DimensionesOriginalesJuntaService
{
    private static function catalogo(): array
    {
        $ruta = dirname(__DIR__, 2)
            . '/resources/data/juntas-originales-1110-2210.json';

        if (!is_file($ruta)) {
            throw new \RuntimeException(
                'No existe el catalogo original de juntas.'
            );
        }

        $datos = json_decode(
            file_get_contents($ruta),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($datos)) {
            throw new \RuntimeException(
                'Formato invalido del catalogo original.'
            );
        }

        return $datos;
    }

    public static function medidas(string $modelo): array
    {
        if (!in_array($modelo, ['1110', '2210'], true)) {
            return [];
        }

        return array_keys(self::catalogo()[$modelo] ?? []);
    }

    public static function buscar(string $modelo, string $nps): ?array
    {
        if (!in_array($modelo, ['1110', '2210'], true)) {
            return null;
        }

        $fila = self::catalogo()[$modelo][$nps] ?? null;

        if (
            !is_array($fila)
            || count($fila) !== 12
            || (string) ($fila[0] ?? '') !== $nps
        ) {
            return null;
        }

        foreach ($fila as $valor) {
            if (!is_string($valor) || trim($valor) === '') {
                return null;
            }
        }

        return $fila;
    }
}