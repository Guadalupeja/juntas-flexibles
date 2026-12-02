<?php

namespace App\Services;

class DimensionesBridaService
{
    // Las conexiones sin ficha dimensional verificable no se publican.
    public static function normativaPendiente(string $normativa): bool
    {
        $normativa = trim($normativa);

        return in_array($normativa, ['SAE 3000', 'DIN 20504'], true)
            || preg_match('/^DIN 2501(?:\s|$)/', $normativa) === 1;
    }

    // Las opciones historicas pueden conservar la fila original cuando
    // no existe geometria compatible verificada. No certifica cumplimiento.
    public static function opcionOriginalPermitida(string $modelo, string $normativa): bool
    {
        $normativa = trim($normativa);
        $base = [
            'ASME 125/150 A',
            'ASME 250/300 A',
            'ASME B16.47',
            'ANSI B16.5 #150',
            'ANSI B16.5 #300',
            'SAE 3000',
            'DIN 20504',
            'DIN 2501',
        ];

        if (in_array($modelo, ['1110', '2210'], true)) {
            // La opcion historica ASME B16.47 no define serie ni clase.
            // Conservar las dimensiones originales, sin elegir A/B por defecto.
            return in_array($normativa, $base, true);
        }

        return in_array($modelo, ['111C', '111E', '1120', '1130'], true)
            && in_array($normativa, $base, true);
    }

    // Una norma elegida en el selector no implica que exista conversion.
    // Solo FJ-1110 tiene PN10 y PN16 expresamente indicados por BSH
    // como conexiones disponibles sobre pedido; nunca asumir un PN.
    public static function normativaParaCalculo(string $modelo, string $normativa, ?string $pn): string
    {
        if ($normativa !== 'DIN 2501' || $modelo !== '1110') {
            return $normativa;
        }

        return in_array($pn, ['PN10', 'PN16'], true)
            ? 'DIN 2501 ' . $pn
            : $normativa;
    }

    // ASME B16.5 Clase 300.
    // Exterior, circulo de barrenos y diametro de barreno.
    // Todas las medidas se expresan en pulgadas.
    private const DIMENSIONES_300 = [
        '1/2'   => ['3 3/4',  '2 5/8',  '5/8'],
        '3/4'   => ['4 5/8',  '3 1/4',  '3/4'],
        '1'     => ['4 7/8',  '3 1/2',  '3/4'],
        '1 1/4' => ['5 1/4',  '3 7/8',  '3/4'],
        '1 1/2' => ['6 1/8',  '4 1/2',  '7/8'],
        '2'     => ['6 1/2',  '5',      '3/4'],
        '2 1/2' => ['7 1/2',  '5 7/8',  '7/8'],
        '3'     => ['8 1/4',  '6 5/8',  '7/8'],
        '3 1/2' => ['9',      '7 1/4',  '7/8'],
        '4'     => ['10',     '7 7/8',  '7/8'],
        '5'     => ['11',     '9 1/4',  '7/8'],
        '6'     => ['12 1/2', '10 5/8', '7/8'],
        '8'     => ['15',     '13',     '1'],
        '10'    => ['17 1/2', '15 1/4', '1 1/8'],
        '12'    => ['20 1/2', '17 3/4', '1 1/4'],
        '14'    => ['23',     '20 1/4', '1 1/4'],
        '16'    => ['25 1/2', '22 1/2', '1 3/8'],
        '18'    => ['28',     '24 3/4', '1 3/8'],
        '20'    => ['30 1/2', '27',     '1 3/8'],
        '24'    => ['36',     '32',     '1 5/8'],
    ];
    // ASME B16.5 Clase 150.
    // Exterior, circulo y diametro de barreno, en pulgadas.
    private const DIMENSIONES_150 = [
        '1/2'   => ['3 1/2',  '2 3/8',  '5/8'],
        '3/4'   => ['3 7/8',  '2 3/4',  '5/8'],
        '1'     => ['4 1/4',  '3 1/8',  '5/8'],
        '1 1/4' => ['4 5/8',  '3 1/2',  '5/8'],
        '1 1/2' => ['5',      '3 7/8',  '5/8'],
        '2'     => ['6',      '4 3/4',  '3/4'],
        '2 1/2' => ['7',      '5 1/2',  '3/4'],
        '3'     => ['7 1/2',  '6',      '3/4'],
        '3 1/2' => ['8 1/2',  '7',      '3/4'],
        '4'     => ['9',      '7 1/2',  '3/4'],
        '5'     => ['10',     '8 1/2',  '7/8'],
        '6'     => ['11',     '9 1/2',  '7/8'],
        '8'     => ['13 1/2', '11 3/4', '7/8'],
        '10'    => ['16',     '14 1/4', '1'],
        '12'    => ['19',     '17',     '1'],
        '14'    => ['21',     '18 3/4', '1 1/8'],
        '16'    => ['23 1/2', '21 1/4', '1 1/8'],
        '18'    => ['25',     '22 3/4', '1 1/4'],
        '20'    => ['27 1/2', '25',     '1 1/4'],
        '24'    => ['32',     '29 1/2', '1 3/8'],
    ];
    private const BARRENOS = [
        'ANSI B16.5 #150' => [
            '1/2' => 4, '3/4' => 4, '1' => 4,
            '1 1/4' => 4, '1 1/2' => 4,
            '2' => 4, '2 1/2' => 4, '3' => 4,
            '3 1/2' => 8, '4' => 8, '5' => 8,
            '6' => 8, '8' => 8, '10' => 12,
            '12' => 12, '14' => 12, '16' => 16,
            '18' => 16, '20' => 20, '24' => 20,
        ],
        'ANSI B16.5 #300' => [
            '1/2' => 4, '3/4' => 4, '1' => 4,
            '1 1/4' => 4, '1 1/2' => 4,
            '2' => 8, '2 1/2' => 8, '3' => 8,
            '3 1/2' => 8, '4' => 8, '5' => 8,
            '6' => 12, '8' => 12, '10' => 16,
            '12' => 16, '14' => 20, '16' => 20,
            '18' => 24, '20' => 24, '24' => 24,
        ],
    ];

    private static function ubicacion(array $valores): ?int
    {
        if (count($valores) === 12) {
            return 0;
        }

        if (
            count($valores) === 13
            && in_array(trim((string) $valores[0]), ['', 'seleccion'], true)
        ) {
            return 1;
        }

        return null;
    }

    private static function medida(string $valor): string
    {
        $valor = trim($valor);
        $valor = str_replace(
            ['"', '″', 'in', 'IN'],
            '',
            $valor
        );

        $valor = preg_replace('/\s+/', ' ', trim($valor));

        return match ($valor) {
            '0.5', '0.50' => '1/2',
            '0.75', '0.750' => '3/4',
            '1.25' => '1 1/4',
            '1.5', '1.50' => '1 1/2',
            '2.5', '2.50' => '2 1/2',
            '3.5', '3.50' => '3 1/2',
            default => $valor,
        };
    }

    public static function aplicar(
        array $valores,
        string $modelo,
        string $normativa
    ): array {
        // Nunca modificar una fila si la combinacion no tiene cuatro
        // dimensiones de conexion catalogadas y admitidas para ese NPS.
        // En tal caso conservar los valores originales sin sustituciones.
        if (!self::combinacionDisponible($valores, $modelo, $normativa)) {
            return $valores;
        }

        // DIN 2501: convertir dimensiones metricas para fichas en pulgadas.
        if (
            in_array($modelo, ['1110', '2210'], true)
            && preg_match('/^DIN 2501 PN(6|10|16|25)$/', $normativa, $din)
        ) {
            $offset = self::ubicacion($valores);

            if ($offset === null) {
                return $valores;
            }

            $nps = self::medida((string) ($valores[$offset] ?? ''));
            $ficha = BridasDin2501Catalogo::buscar(
                'PN' . $din[1],
                $nps
            );

            if ($ficha === null) {
                return $valores;
            }

            $pulgadas = static fn ($mm): string =>
                number_format($mm / 25.4, 4, '.', '');

            $valores[$offset + 2] = $pulgadas($ficha['exterior_mm']);
            $valores[$offset + 3] = $pulgadas($ficha['circulo_mm']);
            $valores[$offset + 4] = (string) $ficha['barrenos'];
            $valores[$offset + 5] =
                $pulgadas($ficha['diametro_barreno_mm']);

            return $valores;
        }

        // Conexiones ASME Serie A: dimensiones nominales en pulgadas.
        if (
            in_array($modelo, ['1110', '2210'], true)
            && in_array($normativa, [
                'ASME 125/150 A',
                'ASME 250/300 A',
            ], true)
        ) {
            $offset = self::ubicacion($valores);

            if ($offset === null) {
                return $valores;
            }

            $dn = self::medida((string) ($valores[$offset] ?? ''));

            $ficha = BridasAsmeSerieACatalogo::buscar(
                $normativa,
                $dn
            );

            if ($ficha === null) {
                return $valores;
            }

            $valores[$offset + 2] = $ficha['exterior_in'];
            $valores[$offset + 3] = $ficha['circulo_in'];
            $valores[$offset + 4] = (string) $ficha['barrenos'];
            $valores[$offset + 5] = $ficha['diametro_barreno_in'];

            return $valores;
        }

        // ASME B16.47: conectar catalogo Serie A/B, Clase 150.
        if (preg_match(
            '/^ASME B16\.47 Serie ([AB]) Clase 150$/',
            $normativa,
            $b1647
        )) {
            if (!in_array($modelo, ['1110', '2210'], true)) {
                return $valores;
            }

            $total = count($valores);
            if (!in_array($total, [12, 13], true)) {
                return $valores;
            }

            $offset = $total === 13 ? 1 : 0;
            $dn = self::medida((string) ($valores[$offset] ?? ''));

            // Unicamente medidas presentes en ambos modelos.
            $medidasModelo = [
                '26', '28', '30', '32', '34', '36',
                '38', '40', '42', '44', '48', '50',
                '54', '56', '60',
            ];

            if (!in_array($dn, $medidasModelo, true)) {
                return $valores;
            }

            $ficha = BridasB1647Catalogo::buscarPulgadas(
                $b1647[1],
                '150',
                $dn
            );

            if ($ficha === null) {
                return $valores;
            }

            // Utilizar pulgadas nominales, sin conversiones desde mm.
            $valores[$offset + 2] = $ficha['exterior_in'];
            $valores[$offset + 3] = $ficha['circulo_in'];
            $valores[$offset + 4] = (string) $ficha['barrenos'];
            $valores[$offset + 5] = $ficha['diametro_barreno_in'];

            return $valores;
        }

        $modelo = trim($modelo);
        $normativa = trim($normativa);

        if (!in_array($modelo, ['1110', '2210'], true)) {
            return $valores;
        }

        $offset = self::ubicacion($valores);

        if ($offset === null || !isset(self::BARRENOS[$normativa])) {
            return $valores;
        }

        $diametro = self::medida(
            (string) $valores[$offset]
        );

        if (!isset(self::BARRENOS[$normativa][$diametro])) {
            return $valores;
        }

        // Solo modificar la cantidad de barrenos.
        $valores[$offset + 4] = (string)
            self::BARRENOS[$normativa][$diametro];

        // Ajustar las dimensiones de conexion para Clase 150.
        if (
            $normativa === 'ANSI B16.5 #150'
            && isset(self::DIMENSIONES_150[$diametro])
        ) {
            [$exterior, $circulo, $orificio] =
                self::DIMENSIONES_150[$diametro];

            $valores[$offset + 2] = $exterior;
            $valores[$offset + 3] = $circulo;
            $valores[$offset + 5] = $orificio;
        }
        // Ajustar las dimensiones de conexion para Clase 300.
        if (
            $normativa === 'ANSI B16.5 #300'
            && isset(self::DIMENSIONES_300[$diametro])
        ) {
            [$exterior, $circulo, $orificio] =
                self::DIMENSIONES_300[$diametro];

            $valores[$offset + 2] = $exterior;
            $valores[$offset + 3] = $circulo;
            $valores[$offset + 5] = $orificio;
        }
        return $valores;
    }

    public static function barrenosModificados(
        array $original,
        array $ajustado
    ): bool {
        $offset = self::ubicacion($original);
        $indice = $offset === null ? null : $offset + 4;

        return $indice !== null
            && count($original) === count($ajustado)
            && array_key_exists($indice, $original)
            && array_key_exists($indice, $ajustado)
            && trim((string) $original[$indice])
                !== trim((string) $ajustado[$indice]);
    }
    public static function combinacionDisponible(
        array $valores,
        string $modelo,
        string $normativa
    ): bool {
        $normativa = trim($normativa);

        // No existen tablas de conexion para estas designaciones.
        if (in_array($normativa, ['SAE 3000', 'DIN 20504'], true)) {
            return false;
        }

        // El catalogo DIN 2501 solo cubre los modelos 1110 y 2210.
        if (!in_array($modelo, ['1110', '2210'], true)
            && preg_match('/^DIN 2501(?:\s|$)/', $normativa)) {
            return false;
        }

        // Solo aceptar combinaciones DIN catalogadas.
        if (
            in_array($modelo, ['1110', '2210'], true)
            && preg_match('/^DIN 2501 PN(6|10|16|25)$/', $normativa, $din)
        ) {
            $offset = self::ubicacion($valores);

            if ($offset === null) {
                return false;
            }

            $nps = self::medida((string) ($valores[$offset] ?? ''));

            return BridasDin2501Catalogo::buscar(
                'PN' . $din[1],
                $nps
            ) !== null;
        }

        // Solo permitir combinaciones presentes en el catalogo ASME.
        if (
            in_array($modelo, ['1110', '2210'], true)
            && in_array($normativa, [
                'ASME 125/150 A',
                'ASME 250/300 A',
            ], true)
        ) {
            $offset = self::ubicacion($valores);

            if ($offset === null) {
                return false;
            }

            $dn = self::medida((string) ($valores[$offset] ?? ''));

            // Las medidas grandes anadidas al catalogo siguen en revision
            // de fabricabilidad BSH. Tener datos Garlock no las habilita.
            // Fuera de NPS 60 tampoco corresponde usar nombre ASME B16.47.
            if (is_numeric($dn) && (float) $dn > 36) {
                return false;
            }

            return BridasAsmeSerieACatalogo::buscar(
                $normativa,
                $dn
            ) !== null;
        }

        if (!in_array($modelo, ['1110', '2210'], true)) {
            // Los otros modelos poseen tablas distintas, sin geometria de
            // brida catalogada. Se conserva la seleccion historica como
            // referencia descriptiva, nunca como ajuste dimensional.
            // Rechazar cualquier norma ajena a las opciones originales.
            return in_array($normativa, [
                'ASME 125/150 A',
                'ASME 250/300 A',
                'ANSI B16.5 #150',
                'ANSI B16.5 #300',
            ], true);
        }

        if (preg_match(
            '/^ASME B16\.47 Serie ([AB]) Clase 150$/',
            $normativa,
            $b1647
        )) {
            $total = count($valores);

            if (!in_array($total, [12, 13], true)) {
                return false;
            }

            $offset = $total === 13 ? 1 : 0;
            $dn = self::medida((string) ($valores[$offset] ?? ''));

            $medidasModelo = [
                '26', '28', '30', '32', '34', '36',
                '38', '40', '42', '44', '48', '50',
                '54', '56', '60',
            ];

            return in_array($dn, $medidasModelo, true)
                && BridasB1647Catalogo::buscarPulgadas(
                    $b1647[1],
                    '150',
                    $dn
                ) !== null;
        }
        // No generar fichas B16.47 con dimensiones sin validar.
        if ($normativa === 'ASME B16.47') {
            return false;
        }

        if (!in_array($normativa, [
            'ANSI B16.5 #150',
            'ANSI B16.5 #300',
        ], true)) {
            return false;
        }

        $total = count($valores);

        if (!in_array($total, [12, 13], true)) {
            return false;
        }

        $offset = $total === 13 ? 1 : 0;
        $diametro = self::medida(
            (string) ($valores[$offset] ?? '')
        );

        $dimensiones = $normativa === 'ANSI B16.5 #150'
            ? self::DIMENSIONES_150
            : self::DIMENSIONES_300;

        return isset(
            self::BARRENOS[$normativa][$diametro],
            $dimensiones[$diametro]
        );
    }
    public static function barrenosDiferentesEntreClases(
        array $valores,
        string $modelo,
        string $normativa
    ): bool {
        if (trim($normativa) !== 'ANSI B16.5 #300') {
            return false;
        }

        $clase150 = self::aplicar(
            $valores,
            $modelo,
            'ANSI B16.5 #150'
        );

        $clase300 = self::aplicar(
            $valores,
            $modelo,
            'ANSI B16.5 #300'
        );

        return self::barrenosModificados(
            $clase150,
            $clase300
        );
    }
    public static function requiereValidacionFabricante(
        string $modelo,
        string $normativa,
        array $valores
    ): bool {
        $offset = self::ubicacion($valores);

        if (
            !in_array(trim($modelo), ['1110', '2210'], true)
            || $offset === null
        ) {
            return false;
        }

        // Las configuraciones Clase 300 siguen pendientes
        // de confirmacion del fabricante de las juntas.
        return trim($normativa) === 'ANSI B16.5 #300'
            && isset(
                self::BARRENOS['ANSI B16.5 #300'][
                    self::medida((string) $valores[$offset])
                ]
            );
    }
}