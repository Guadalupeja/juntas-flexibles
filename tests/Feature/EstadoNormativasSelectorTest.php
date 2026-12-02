<?php

namespace Tests\Feature;

use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

class EstadoNormativasSelectorTest extends TestCase
{
    private function datos(string $modelo, string $nps): array
    {
        $fila = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
        $this->assertNotNull($fila);

        return [
            'resultado' => implode(',', array_merge(['seleccion'], $fila)),
            'modelo' => $modelo,
            'descripcion' => 'Prueba de selector de normativas',
            'imagen_2d' => 'prueba.png',
            'imagen_diagrama' => 'prueba.png',
            'imagen_destacada' => 'prueba.png',
            'imagenes' => ['prueba.png'],
            'encabezados_tabla' => implode(',', array_fill(0, 12, 'Dimension')),
        ];
    }

    public function test_selector_conserva_exactamente_las_normativas_anteriores(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach (['12', '40'] as $nps) {
                $respuesta = $this->post('/filtros-seleccion', $this->datos($modelo, $nps));
                $respuesta->assertOk();
                $html = $respuesta->getContent();

                $this->assertMatchesRegularExpression(
                    '/<select[^>]*id="normativas_brida"[^>]*>(.*?)<\/select>/s',
                    $html
                );

                preg_match(
                    '/<select[^>]*id="normativas_brida"[^>]*>(.*?)<\/select>/s',
                    $html,
                    $select
                );

                preg_match_all('/<option\s+value="([^"]+)"/', $select[1], $opciones);
                $this->assertSame([
                    'seleccionar',
                    'ASME 125/150 A',
                    'ASME 250/300 A',
                    'ASME B16.47',
                    'ANSI B16.5 #150',
                    'ANSI B16.5 #300',
                    'SAE 3000',
                    'DIN 20504',
                    'DIN 2501',
                ], $opciones[1]);

                $this->assertStringNotContainsString(
                    'ANSI/ASME B16.5 cubre NPS',
                    $html
                );
                $this->assertStringNotContainsString(
                    'designaciones comerciales de perforacion',
                    $html
                );
                $this->assertStringNotContainsString('DIN 2501 PN6', $select[1]);
                $this->assertStringNotContainsString('Serie A Clase 300', $select[1]);
                $this->assertStringNotContainsString('ASME B16.47 Serie A Clase 150', $select[1]);
                $this->assertStringNotContainsString('ASME B16.47 Serie B Clase 150', $select[1]);
            }
        }
    }

    public function test_asme_b1647_sin_serie_mantiene_las_filas_originales(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach (['12', '30', '40', '60', '72'] as $nps) {
                $original = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
                $this->assertNotNull($original);
                $this->assertTrue(
                    DimensionesBridaService::opcionOriginalPermitida($modelo, 'ASME B16.47')
                );
                $this->assertFalse(
                    DimensionesBridaService::combinacionDisponible($original, $modelo, 'ASME B16.47')
                );
                $this->assertSame(
                    $original,
                    DimensionesBridaService::aplicar($original, $modelo, 'ASME B16.47')
                );
            }
        }

        foreach (['111C', '111E', '1120', '1130'] as $modelo) {
            $this->assertTrue(
                DimensionesBridaService::opcionOriginalPermitida($modelo, 'ASME B16.47')
            );
        }
        foreach (['ASME B16.47 Serie A Clase 150', 'ASME B16.47 Serie B Clase 150'] as $variante) {
            $this->assertFalse(
                DimensionesBridaService::opcionOriginalPermitida('1110', $variante)
            );
        }
    }

    public function test_tres_normativas_historicas_estan_habilitadas(): void
    {
        $respuesta = $this->post('/filtros-seleccion', $this->datos('1110', '12'));
        $respuesta->assertOk();
        $html = $respuesta->getContent();

        foreach (['SAE 3000', 'DIN 20504', 'DIN 2501'] as $norma) {
            $this->assertMatchesRegularExpression(
                '/<option value="' . preg_quote($norma, '/') . '">/',
                $html
            );
        }
    }

    public function test_medidas_se_validan_con_el_catalogo_no_con_el_selector(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            $nps12 = DimensionesOriginalesJuntaService::buscar($modelo, '12');
            $nps40 = DimensionesOriginalesJuntaService::buscar($modelo, '40');

            $this->assertNotNull($nps12);
            $this->assertNotNull($nps40);
            $this->assertTrue(DimensionesBridaService::combinacionDisponible(
                $nps12, $modelo, 'ANSI B16.5 #150'
            ));
            $this->assertFalse(DimensionesBridaService::combinacionDisponible(
                $nps40, $modelo, 'ANSI B16.5 #150'
            ));
            $this->assertTrue(DimensionesBridaService::combinacionDisponible(
                $nps40, $modelo, 'ASME B16.47 Serie A Clase 150'
            ));
        }
    }

    public function test_variantes_din_no_presentes_en_selector_siguen_bloqueadas_por_http(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            $fila = DimensionesOriginalesJuntaService::buscar($modelo, '12');
            foreach (['DIN 2501 PN6', 'DIN 2501 PN10', 'DIN 2501 PN16', 'DIN 2501 PN25'] as $norma) {
                $datos = $this->datos($modelo, '12') + [
                    'materiales' => 'Nitrilo NBR',
                    'materiales2' => 'Nitrilo NBR',
                    'refuerzo' => 'Nylon',
                    'tipos_arco' => 'Estándar',
                    'normativas_brida' => $norma,
                    'material_bridas' => 'Acero al carbón',
                    'tipo_brida' => 'Fijas',
                    'productos_seleccionados' => implode(',', $fila),
                    'temperatura_info' => 'Prueba',
                    'temperatura_info2' => 'Prueba',
                ];

                $this->postJson('/seccion-cuatro', $datos)
                    ->assertStatus(422)
                    ->assertJsonValidationErrors(['normativas_brida']);

                $this->postJson('/cotizacion-generada', $datos)
                    ->assertStatus(422)
                    ->assertJsonValidationErrors(['normativas_brida']);
            }
        }
    }
}
