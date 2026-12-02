<?php

namespace Tests\Feature;

use App\Services\DimensionesOriginalesJuntaService;
use App\Services\SolicitudEspecialJuntaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Mockery;
use Tests\TestCase;

class FabricacionEspecialJuntasTest extends TestCase
{
    private function filas(): array
    {
        return [
            '1110' => DimensionesOriginalesJuntaService::buscar('1110', '66'),
            '2210' => DimensionesOriginalesJuntaService::buscar('2210', '66'),
            '111C' => ['1.5', '1', '6'],
            '111E' => ['1.5', '1', '6'],
            '1120' => ['2', '10', '150', '15', '7/8', '7/16', '1', '24', '6'],
            '1130' => ['2', '12', '150', '15', '1 1/4', '5/8', '1 1/4', '26', '10'],
        ];
    }

    private function datos(string $modelo, array $fila, string $norma = 'ANSI B16.5 #150'): array
    {
        return [
            'modelo' => $modelo,
            'descripcion' => 'Solicitud de prueba',
            'imagen_2d' => 'prueba.png',
            'imagen_diagrama' => 'prueba.png',
            'imagen_destacada' => 'prueba.png',
            'imagenes' => ['prueba.png'],
            'encabezados_tabla' => implode(',', array_fill(0, count($fila), 'Dimension')),
            'resultado' => implode(',', array_merge(['seleccion'], $fila)),
            'productos_seleccionados' => implode(',', $fila),
            'materiales' => 'Nitrilo NBR',
            'materiales2' => 'Nitrilo NBR',
            'refuerzo' => 'Nylon',
            'tipos_arco' => 'Estándar',
            'normativas_brida' => $norma,
            'material_bridas' => 'Acero al carbón',
            'tipo_brida' => 'Fijas',
            'temperatura_info' => 'Prueba',
            'temperatura_info2' => 'Prueba',
            'fabricacion_especial' => '1',
        ];
    }

    public function test_solicitud_especial_conserva_medidas_de_seis_modelos(): void
    {
        foreach ($this->filas() as $modelo => $fila) {
            $modelo = (string) $modelo;
            $this->assertNotNull($fila);
            $datos = $this->datos($modelo, $fila);

            $respuesta = $this->post('/seccion-cuatro', $datos);
            $respuesta->assertOk()->assertViewIs('seccion-cuatro')
                ->assertViewHas('fabricacion_especial', true);
            $resultado = $respuesta->viewData('resultado');

            if (in_array($modelo, ['1110', '2210'], true)) {
                $this->assertSame(
                    array_merge(['seleccion'], SolicitudEspecialJuntaService::sinGeometriaNormativa(
                        $fila, $modelo
                    )),
                    $resultado
                );
                $this->assertSame(array_slice($fila, 6), array_slice($resultado, 7));
            } else {
                $this->assertSame(array_merge(['seleccion'], $fila), $resultado);
            }

            $this->assertStringContainsString(
                'SOLICITUD DE FABRICACION ESPECIAL', $respuesta->getContent()
            );
        }
    }

    public function test_medida_fuera_de_norma_no_produce_ficha_normal(): void
    {
        $fila = DimensionesOriginalesJuntaService::buscar('1110', '66');
        $this->assertNotNull($fila);
        $datos = $this->datos('1110', $fila);
        unset($datos['fabricacion_especial']);

        $this->postJson('/seccion-cuatro', $datos)
            ->assertStatus(422)->assertJsonValidationErrors(['normativas_brida']);

        $this->postJson('/cotizacion-generada', $datos)
            ->assertStatus(422)->assertJsonValidationErrors(['normativas_brida']);
    }

    public function test_pdf_especial_no_usa_dimensiones_enviadas_por_cliente(): void
    {
        $fila = DimensionesOriginalesJuntaService::buscar('1110', '66');
        $this->assertNotNull($fila);
        $datos = $this->datos('1110', $fila);
        unset($datos['resultado']);
        $datos['productos_seleccionados'] = implode(',', array_fill(0, 12, '999'));

        // Al no ser una medida valida, el PDF debe rechazar la solicitud.
        $this->postJson('/cotizacion-generada', $datos)
            ->assertStatus(422)->assertJsonValidationErrors(['productos_seleccionados']);

        $datos['productos_seleccionados'] = implode(',', $fila);
        $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $pdf->shouldReceive('setPaper')->once()->andReturnSelf();
        $pdf->shouldReceive('stream')->once()->andReturn(response('SOLICITUD', 200));

        Pdf::shouldReceive('loadView')->once()
            ->with('cotizacion-generada', Mockery::on(function ($recibido) use ($fila) {
                return $recibido['fabricacion_especial'] === true
                    && array_slice($recibido['productos_seleccionados'], 2, 4)
                        === array_fill(0, 4, 'Por definir')
                    && array_slice($recibido['productos_seleccionados'], 6)
                        === array_slice($fila, 6);
            }))->andReturn($pdf);

        $this->post('/cotizacion-generada', $datos)->assertOk();
    }

    public function test_sae_y_din_no_se_habilitan_sin_modo_especial(): void
    {
        $fila = DimensionesOriginalesJuntaService::buscar('1110', '12');
        foreach (['SAE 3000', 'DIN 20504', 'DIN 2501'] as $norma) {
            $datos = $this->datos('1110', $fila, $norma);
            unset($datos['fabricacion_especial']);
            $this->postJson('/seccion-cuatro', $datos)
                ->assertStatus(422)->assertJsonValidationErrors(['normativas_brida']);

            $datos['fabricacion_especial'] = '1';
            $this->post('/seccion-cuatro', $datos)
                ->assertOk()->assertViewHas('fabricacion_especial', true);
        }
    }

    public function test_normativas_desconocidas_no_se_aceptan_en_modo_especial(): void
    {
        $fila = DimensionesOriginalesJuntaService::buscar('1110', '12');
        $datos = $this->datos('1110', $fila, 'ASME B16.47 Serie A Clase 900');
        $this->postJson('/seccion-cuatro', $datos)
            ->assertStatus(422)->assertJsonValidationErrors(['normativas_brida']);
        $this->postJson('/cotizacion-generada', $datos)
            ->assertStatus(422)->assertJsonValidationErrors(['normativas_brida']);
    }
}
