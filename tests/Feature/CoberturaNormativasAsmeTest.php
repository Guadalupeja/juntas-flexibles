<?php

namespace Tests\Feature;

use App\Services\BridasAsmeSerieACatalogo;
use App\Services\BridasB1647Catalogo;
use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

class CoberturaNormativasAsmeTest extends TestCase
{
    public function test_serie_a_y_b1647_respetan_todos_los_tamanos_originales(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach (DimensionesOriginalesJuntaService::medidas($modelo) as $nps) {
                $original = DimensionesOriginalesJuntaService::buscar($modelo, (string) $nps);
                $this->assertNotNull($original);

                foreach (['ASME 125/150 A', 'ASME 250/300 A'] as $norma) {
                    $ficha = BridasAsmeSerieACatalogo::buscar($norma, (string) $nps);
                    $disponible = DimensionesBridaService::combinacionDisponible($original, $modelo, $norma);
                    $esNuevoPatron = is_numeric((string) $nps) && (float) $nps > 36;
                    $this->assertSame(
                        $ficha !== null && !$esNuevoPatron,
                        $disponible,
                        "$modelo / $nps / $norma"
                    );

                    if ($disponible) {
                        $ajustado = DimensionesBridaService::aplicar($original, $modelo, $norma);
                        $this->assertSame((string) $ficha['barrenos'], (string) $ajustado[4]);
                        $this->assertSame(array_slice($original, 6), array_slice($ajustado, 6));
                        $this->assertSame($original[1], $ajustado[1]);
                    }
                }

                foreach (['A', 'B'] as $serie) {
                    $norma = "ASME B16.47 Serie $serie Clase 150";
                    $ficha = BridasB1647Catalogo::buscarPulgadas($serie, '150', (string) $nps);
                    $admisible = in_array((string) $nps, [
                        '26', '28', '30', '32', '34', '36', '38',
                        '40', '42', '44', '48', '50', '54', '56', '60',
                    ], true) && $ficha !== null;

                    $disponible = DimensionesBridaService::combinacionDisponible($original, $modelo, $norma);
                    $this->assertSame($admisible, $disponible, "$modelo / $nps / $norma");
                    if ($disponible) {
                        $ajustado = DimensionesBridaService::aplicar($original, $modelo, $norma);
                        $this->assertSame($ficha['exterior_in'], $ajustado[2]);
                        $this->assertSame($ficha['circulo_in'], $ajustado[3]);
                        $this->assertSame((string) $ficha['barrenos'], (string) $ajustado[4]);
                        $this->assertSame($ficha['diametro_barreno_in'], $ajustado[5]);
                        $this->assertSame(array_slice($original, 6), array_slice($ajustado, 6));
                    }
                }
            }
        }
    }

    public function test_modelos_sin_catalogo_no_pueden_usar_b1647(): void
    {
        $original = DimensionesOriginalesJuntaService::buscar('1110', '30');
        $this->assertNotNull($original);

        foreach (['ASME B16.47', 'ASME B16.47 Serie A Clase 150',
                  'ASME B16.47 Serie B Clase 150', 'ASME B16.47 Serie A Clase 300'] as $norma) {
            $this->assertFalse(
                DimensionesBridaService::combinacionDisponible($original, '111C', $norma)
            );
        }

        $this->assertFalse(
            DimensionesBridaService::combinacionDisponible($original, '1110', 'ASME B16.47 Serie A Clase 300')
        );
    }
}
