<?php

namespace Tests\Feature;

use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

class AjustesVisualesFichaJuntaTest extends TestCase
{
    private function datos(string $arco): array
    {
        $fila = DimensionesOriginalesJuntaService::buscar('1110', '12');

        return [
            'modelo' => '1110',
            'descripcion' => 'La Junta de Expansión Modelo 1110 arco estándar es la más común. Las juntas están disponibles en arco estándar, fluido y arco relleno.',
            'tipos_arco' => $arco,
            'resultado' => array_merge(['seleccion'], $fila),
            'productos_seleccionados' => $fila,
            'encabezados_tabla' => array_fill(0, 12, 'Dimension'),
            'imagen_destacada' => 'prueba.png',
            'imagen_2d' => 'prueba.png',
            'imagen_diagrama' => 'prueba.png',
            'imagenes' => ['prueba.png'],
            'materiales' => 'Nitrilo NBR',
            'materiales2' => 'Viton FKM',
            'refuerzo' => 'Nylon',
            'normativas_brida' => 'ANSI B16.5 #300',
            'material_bridas' => 'Acero al carbón',
            'tipo_brida' => 'Fijas',
            'temperatura_info' => '-10ºC a 200ºC',
            'temperatura_info2' => '-30ºC a 100ºC',
            'validacion_brida_pendiente' => true,
            'din_pn' => '',
            'logo' => 'logo.jpeg',
            'logo_footer' => 'logo-footer.png',
            'numero_parte' => '1110/12X8/NIVI/ANSI300',
        ];
    }

    public function test_descripcion_refleja_arco_elegido_y_no_muestra_aviso_extra(): void
    {
        foreach ([
            'Estándar' => 'estándar',
            'Relleno' => 'relleno',
            'Fluido' => 'fluido',
        ] as $arco => $esperado) {
            $datos = $this->datos($arco);
            foreach (['seccion-cuatro', 'cotizacion-generada'] as $vista) {
                $html = view($vista, $datos)->render();

                $this->assertStringContainsString(
                    'Modelo 1110 arco ' . $esperado . ' es la más común',
                    $html
                );
                $this->assertStringContainsString(
                    'disponibles en arco estándar, fluido y arco relleno.',
                    $html
                );
                $this->assertStringNotContainsString(
                    'El número de barrenos se ajustó de acuerdo con la normativa',
                    $html
                );
            }
        }
    }
}
