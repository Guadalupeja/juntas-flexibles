<?php

namespace Tests\Feature;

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

    public function test_din_catalogada_se_informa_pero_no_se_puede_seleccionar(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            $respuesta = $this->post('/filtros-seleccion', $this->datos($modelo, '12'));
            $respuesta->assertOk();

            $html = $respuesta->getContent();

            foreach (['PN6', 'PN10', 'PN16', 'PN25'] as $pn) {
                $this->assertMatchesRegularExpression(
                    '/<option\\s+value="DIN 2501 ' . $pn . '"\\s+disabled>\\s*DIN 2501 ' . $pn
                        . '\\s*\\(dimensiones catalogadas; pendiente de aprobacion de ingenieria\\)\\s*<\\/option>/',
                    $html,
                    "$modelo / $pn"
                );
            }

            $this->assertStringContainsString(
                'SAE 3000 (sin tabla dimensional verificada)',
                $html
            );
            $this->assertStringContainsString(
                'DIN 20504 (sin tabla dimensional verificada)',
                $html
            );
        }
    }

    public function test_din_fuera_de_catalogo_se_marca_como_no_disponible(): void
    {
        // NPS 1 se incorporo a las tablas DIN al ampliar el catalogo.
        // NPS 18 sigue fuera de las correspondencias NPS-DN disponibles.
        $respuesta = $this->post('/filtros-seleccion', $this->datos('1110', '18'));
        $respuesta->assertOk();

        $html = $respuesta->getContent();

        foreach (['PN6', 'PN10', 'PN16', 'PN25'] as $pn) {
            $this->assertNull(
                \App\Services\BridasDin2501Catalogo::buscar($pn, '18'),
                "NPS 18 no debe figurar en el catalogo DIN $pn"
            );
            $this->assertMatchesRegularExpression(
                '/<option\\s+value="DIN 2501 ' . $pn . '"\\s+disabled>\\s*DIN 2501 ' . $pn
                    . '\\s*\\(sin dimensiones para este modelo y medida\\)\\s*<\\/option>/',
                $html
            );
        }
    }

    public function test_cuatro_pn_din_siguen_bloqueadas_en_ambos_endpoints(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach (['PN6', 'PN10', 'PN16', 'PN25'] as $pn) {
                $datos = $this->datos($modelo, '12') + [
                    'materiales' => 'Nitrilo NBR',
                    'materiales2' => 'Nitrilo NBR',
                    'refuerzo' => 'Nylon',
                    'tipos_arco' => 'Estándar',
                    'normativas_brida' => 'DIN 2501 ' . $pn,
                    'material_bridas' => 'Acero al carbón',
                    'tipo_brida' => 'Fijas',
                    'productos_seleccionados' => implode(
                        ',',
                        DimensionesOriginalesJuntaService::buscar($modelo, '12')
                    ),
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

    public function test_selector_aclara_rangos_oficiales_y_patrones_comerciales(): void
    {
        $respuesta = $this->post('/filtros-seleccion', $this->datos('1110', '12'));
        $respuesta->assertOk();
        $respuesta->assertSee('NPS 1/2 a 24');
        $respuesta->assertSee('NPS 26 a 60');
        $respuesta->assertSee('designaciones comerciales de perforacion');
        $respuesta->assertSee('DIN 20504 requiere identificar');
    }

    public function test_limites_b165_y_b1647_respetan_alcance_publicado(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach (['ANSI B16.5 #150', 'ANSI B16.5 #300'] as $norma) {
                $this->assertTrue(\App\Services\DimensionesBridaService::combinacionDisponible(
                    DimensionesOriginalesJuntaService::buscar($modelo, '24'), $modelo, $norma
                ));
                $this->assertFalse(\App\Services\DimensionesBridaService::combinacionDisponible(
                    DimensionesOriginalesJuntaService::buscar($modelo, '26'), $modelo, $norma
                ));
            }
            foreach (['A', 'B'] as $serie) {
                $norma = 'ASME B16.47 Serie ' . $serie . ' Clase 150';
                foreach (['24', '62', '66', '72'] as $nps) {
                    $this->assertFalse(\App\Services\DimensionesBridaService::combinacionDisponible(
                        DimensionesOriginalesJuntaService::buscar($modelo, $nps), $modelo, $norma
                    ));
                }
                foreach (['26', '60'] as $nps) {
                    $this->assertTrue(\App\Services\DimensionesBridaService::combinacionDisponible(
                        DimensionesOriginalesJuntaService::buscar($modelo, $nps), $modelo, $norma
                    ));
                }
            }
        }
    }
}
