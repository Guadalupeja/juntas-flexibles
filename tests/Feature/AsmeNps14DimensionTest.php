<?php

namespace Tests\Feature;

use App\Services\BridasAsmeSerieACatalogo;
use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

class AsmeNps14DimensionTest extends TestCase
{
    public function test_nps14_clase_150_conserva_conexion_con_referencia_independiente(): void
    {
        // NPS 14, Clase 150: OD 21", PCD 18 3/4",
        // 12 orificios de 1 1/8" (referencia ASME B16.5).
        $esperado = [
            'exterior_in' => '21',
            'circulo_in' => '18 3/4',
            'barrenos' => 12,
            'diametro_barreno_in' => '1 1/8',
        ];

        $this->assertSame(
            $esperado,
            BridasAsmeSerieACatalogo::buscar('ASME 125/150 A', '14')
        );

        foreach (['1110', '2210'] as $modelo) {
            $original = DimensionesOriginalesJuntaService::buscar($modelo, '14');
            $this->assertNotNull($original);

            $serieA = DimensionesBridaService::aplicar(
                $original, $modelo, 'ASME 125/150 A'
            );
            $b165 = DimensionesBridaService::aplicar(
                $original, $modelo, 'ANSI B16.5 #150'
            );

            $this->assertSame(array_slice($serieA, 2, 4), array_slice($b165, 2, 4));
            $this->assertSame(['21', '18 3/4', '12', '1 1/8'], array_slice($serieA, 2, 4));
            $this->assertSame($original[1], $serieA[1]);
            $this->assertSame(array_slice($original, 6), array_slice($serieA, 6));
        }
    }
}
