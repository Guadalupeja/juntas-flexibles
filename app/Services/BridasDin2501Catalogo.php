<?php

namespace App\Services;

final class BridasDin2501Catalogo
{
    // Dimensiones de conexion en mm:
    // exterior, circulo, numero de barrenos, diametro de barreno.
    private const DATOS = [
        'PN6' => [
            '200' => [320,280,8,18],
            '250' => [375,335,12,18],
            '300' => [440,395,12,22],
            '350' => [490,445,12,22],
            '400' => [540,495,16,22],
            '500' => [645,600,20,22],
        ],
        'PN10' => [
            '200' => [340,295,8,22],
            '250' => [395,350,12,22],
            '300' => [445,400,12,22],
            '350' => [505,460,16,22],
            '400' => [565,515,16,26],
            '500' => [670,620,20,26],
        ],
        'PN16' => [
            '200' => [340,295,12,22],
            '250' => [405,355,12,26],
            '300' => [460,410,12,26],
            '350' => [520,470,16,26],
            '400' => [580,525,16,30],
            '500' => [715,650,20,33],
        ],
        'PN25' => [
            '200' => [360,310,12,26],
            '250' => [425,370,12,30],
            '300' => [485,430,16,30],
            '350' => [555,490,16,33],
            '400' => [620,550,16,36],
            '500' => [730,660,20,36],
        ],
    ];

    private const NPS_A_DN = [
        '8' => '200',
        '10' => '250',
        '12' => '300',
        '14' => '350',
        '16' => '400',
        '20' => '500',
    ];

    public static function buscar(string $pn, string $nps): ?array
    {
        $dn = self::NPS_A_DN[$nps] ?? null;
        $fila = $dn !== null
            ? (self::DATOS[$pn][$dn] ?? null)
            : null;

        if ($fila === null) {
            return null;
        }

        return [
            'dn' => $dn,
            'exterior_mm' => $fila[0],
            'circulo_mm' => $fila[1],
            'barrenos' => $fila[2],
            'diametro_barreno_mm' => $fila[3],
        ];
    }
}