<?php

namespace Tests\Feature;

use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

class PreservacionTablasOriginalesTest extends TestCase
{
    private const NPS_ORIGINALES = [
        '1', '1 1/4', '1 1/2', '2', '2 1/2', '3', '4', '5',
        '6', '8', '10', '12', '14', '16', '18', '20', '22',
        '24', '26', '28', '30', '32', '34', '36', '38',
        '40', '42', '44', '48', '50', '54', '56', '60',
        '62', '66', '72',
    ];

    public function test_todas_las_medidas_originales_se_conservan_y_solo_cambian_cuatro_columnas_de_brida(): void
    {
        $normas = [
            'ANSI B16.5 #150',
            'ANSI B16.5 #300',
            'ASME 125/150 A',
            'ASME 250/300 A',
            'ASME B16.47 Serie A Clase 150',
            'ASME B16.47 Serie B Clase 150',
        ];

        foreach (['1110', '2210'] as $modelo) {
            foreach (self::NPS_ORIGINALES as $nps) {
                $original = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
                $this->assertNotNull($original, "$modelo/$nps");
                $this->assertCount(12, $original);

                foreach ($normas as $norma) {
                    $disponible = DimensionesBridaService::combinacionDisponible(
                        $original, $modelo, $norma
                    );
                    $calculado = DimensionesBridaService::aplicar(
                        $original, $modelo, $norma
                    );
                    $this->assertCount(12, $calculado);
                    $this->assertSame($original[0], $calculado[0]);
                    $this->assertSame($original[1], $calculado[1]);
                    $this->assertSame(
                        array_slice($original, 6),
                        array_slice($calculado, 6),
                        "$modelo/$nps/$norma no debe modificar cuerpo o anillos"
                    );

                    if (!$disponible) {
                        $this->assertSame(
                            $original,
                            $calculado,
                            "$modelo/$nps/$norma sin tabla debe quedar intacta"
                        );
                    }

                    // Los formularios agregan un elemento de seleccion inicial.
                    $conPrefijo = array_merge(['seleccion'], $original);
                    $conPrefijoCalculado = DimensionesBridaService::aplicar(
                        $conPrefijo, $modelo, $norma
                    );
                    $this->assertSame(
                        array_merge(['seleccion'], $calculado),
                        $conPrefijoCalculado,
                        "$modelo/$nps/$norma en formulario y PDF deben coincidir"
                    );
                }
            }
        }
    }

    public function test_tablas_de_los_otros_cuatro_modelos_no_se_reescriben(): void
    {
        $filas = [
            '111C' => ['1.5', '1', '6'],
            '111E' => ['1.5', '1', '6'],
            '1120' => ['2', '10', '150', '15', '7/8', '7/16', '1', '24', '6'],
            '1130' => ['2', '12', '150', '15', '1 1/4', '5/8', '1 1/4', '26', '10'],
        ];

        foreach ($filas as $modelo => $fila) {
            foreach ([
                'ASME 125/150 A', 'ASME 250/300 A',
                'ANSI B16.5 #150', 'ANSI B16.5 #300',
            ] as $norma) {
                $this->assertSame(
                    $fila,
                    DimensionesBridaService::aplicar($fila, $modelo, $norma)
                );
            }
        }
    }

    public function test_medidas_grandes_fuera_de_norma_no_se_sustituyen_aunque_haya_tabla_interna(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach (['62', '66', '72'] as $nps) {
                $original = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
                $this->assertNotNull($original);

                foreach ([
                    'ANSI B16.5 #150', 'ANSI B16.5 #300',
                    'ASME B16.47 Serie A Clase 150',
                    'ASME B16.47 Serie B Clase 150',
                    'ASME 125/150 A', 'ASME 250/300 A',
                ] as $norma) {
                    $this->assertSame(
                        $original,
                        DimensionesBridaService::aplicar($original, $modelo, $norma)
                    );
                }
            }
        }
    }

    public function test_reemplaza_los_cuatro_campos_cuando_existe_patron_catalogado(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            $fila12 = DimensionesOriginalesJuntaService::buscar($modelo, '12');
            $this->assertNotNull($fila12);
            $ajustada300 = DimensionesBridaService::aplicar(
                $fila12, $modelo, 'ANSI B16.5 #300'
            );
            $this->assertSame(
                ['20 1/2', '17 3/4', '16', '1 1/4'],
                array_slice($ajustada300, 2, 4),
                "$modelo / ANSI 300 / 12"
            );

            $fila40 = DimensionesOriginalesJuntaService::buscar($modelo, '40');
            $this->assertNotNull($fila40);
            $ajustadaB = DimensionesBridaService::aplicar(
                $fila40, $modelo, 'ASME B16.47 Serie B Clase 150'
            );
            $this->assertSame(
                ['46 1/4', '44 1/8', '44', '1 1/8'],
                array_slice($ajustadaB, 2, 4),
                "$modelo / B16.47 B / 40"
            );
        }
    }
}
