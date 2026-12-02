<?php

namespace Tests\Feature;

use App\Services\BridasAsmeSerieACatalogo;
use App\Services\BridasB1647Catalogo;
use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

/**
 * Comprueba consistencia entre tablas coincidentes.
 * Fuente de referencia dimensional: Garlock Fluid Sealing Products
 * Technical Manual, "Drilling Charts", ASME B16.5/B16.47 Series A.
 * Estas pruebas no acreditan la capacidad de presion del cuerpo de junta.
 */
class EquivalenciasTablasBridasTest extends TestCase
{
    public function test_tablas_clase_150_y_300_coinciden_en_nps_hasta_24(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach ([
                'ANSI B16.5 #150' => 'ASME 125/150 A',
                'ANSI B16.5 #300' => 'ASME 250/300 A',
            ] as $ansi => $serieA) {
                $comparadas = 0;

                foreach (DimensionesOriginalesJuntaService::medidas($modelo) as $nps) {
                    $nps = (string) $nps;
                    if (!is_numeric($nps) || (float) $nps > 24) {
                        continue;
                    }

                    $original = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
                    $this->assertNotNull($original);

                    if (!DimensionesBridaService::combinacionDisponible($original, $modelo, $ansi)
                        || !DimensionesBridaService::combinacionDisponible($original, $modelo, $serieA)) {
                        continue;
                    }

                    $comparadas++;
                    $a = DimensionesBridaService::aplicar($original, $modelo, $ansi);
                    $b = DimensionesBridaService::aplicar($original, $modelo, $serieA);
                    $this->assertSame(
                        array_slice($a, 2, 4),
                        array_slice($b, 2, 4),
                        "$modelo / $nps / $ansi vs $serieA"
                    );
                }

                $this->assertGreaterThan(0, $comparadas);
            }
        }
    }

    public function test_b1647_serie_a_clase_150_coincide_con_tabla_combinada_en_26_a_36(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach (['26', '28', '30', '32', '34', '36'] as $nps) {
                $original = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
                $this->assertNotNull($original);

                $serieA = BridasAsmeSerieACatalogo::buscar('ASME 125/150 A', $nps);
                $b1647 = BridasB1647Catalogo::buscarPulgadas('A', '150', $nps);
                $this->assertNotNull($serieA);
                $this->assertNotNull($b1647);
                $this->assertSame($serieA, $b1647, "$modelo / NPS $nps");

                $aplicada = DimensionesBridaService::aplicar(
                    $original,
                    $modelo,
                    'ASME B16.47 Serie A Clase 150'
                );
                $this->assertSame([
                    $serieA['exterior_in'],
                    $serieA['circulo_in'],
                    (string) $serieA['barrenos'],
                    $serieA['diametro_barreno_in'],
                ], array_slice($aplicada, 2, 4));

                $this->assertSame(array_slice($original, 6), array_slice($aplicada, 6));
            }
        }
    }
}
