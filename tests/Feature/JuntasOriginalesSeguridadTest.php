<?php

namespace Tests\Feature;

use Tests\TestCase;
use Mockery;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\DimensionesOriginalesJuntaService;
use App\Services\DimensionesBridaService;

class JuntasOriginalesSeguridadTest extends TestCase
{
    private function datos(string $modelo): array
    {
        $fila = DimensionesOriginalesJuntaService::buscar(
            $modelo,
            '12'
        );

        $this->assertNotNull($fila);

        return [
            'modelo' => $modelo,
            'descripcion' => 'Junta flexible de prueba',
            'materiales' => 'Nitrilo NBR',
            'materiales2' => 'Nitrilo NBR',
            'refuerzo' => 'Nylon',
            'tipos_arco' => 'Estándar',
            'normativas_brida' => 'ANSI B16.5 #150',
            'material_bridas' => 'Acero al carbón',
            'tipo_brida' => 'Fijas',
            'temperatura_info' => 'Prueba',
            'temperatura_info2' => 'Prueba',
            'imagen_2d' => 'prueba.png',
            'imagen_diagrama' => 'prueba.png',
            'imagen_destacada' => 'prueba.png',
            'imagenes' => ['prueba.png'],
            'encabezados_tabla' => implode(
                ',',
                array_fill(0, 12, 'Dimension')
            ),
            'productos_seleccionados' => implode(',', $fila),
        ];
    }

    public function test_pdf_reconstruye_dimensiones_manipuladas(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            $datos = $this->datos($modelo);

            $alterados = explode(
                ',',
                $datos['productos_seleccionados']
            );

            $alterados[1] = '15';    // Longitud falsa
            $alterados[7] = '999';   // Dimension A falsa

            $datos['productos_seleccionados'] =
                implode(',', $alterados);

            $original = DimensionesOriginalesJuntaService::buscar(
                $modelo,
                '12'
            );

            $esperado = DimensionesBridaService::aplicar(
                $original,
                $modelo,
                'ANSI B16.5 #150'
            );

            $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);

            $pdf->shouldReceive('setPaper')
                ->once()
                ->andReturnSelf();

            $pdf->shouldReceive('stream')
                ->once()
                ->andReturn(response('PDF-SIMULADO', 200));

            Pdf::shouldReceive('loadView')
                ->once()
                ->with(
                    'cotizacion-generada',
                    Mockery::on(function ($recibido) use ($esperado) {
                        return $recibido['productos_seleccionados']
                            === $esperado;
                    })
                )
                ->andReturn($pdf);

            $respuesta = $this->post(
                '/cotizacion-generada',
                $datos
            );

            $respuesta->assertOk();


        }
    }

    public function test_din_no_puede_activarse_por_http(): void
    {
        $datos = $this->datos('1110');
        $datos['normativas_brida'] = 'DIN 2501 PN16';

        $this->postJson(
            '/cotizacion-generada',
            $datos
        )->assertStatus(422)
         ->assertJsonValidationErrors(['normativas_brida']);
    }

    public function test_medida_inexistente_es_rechazada(): void
    {
        $datos = $this->datos('1110');

        $fila = explode(',', $datos['productos_seleccionados']);
        $fila[0] = '999';

        $datos['productos_seleccionados'] = implode(',', $fila);

        $this->postJson(
            '/cotizacion-generada',
            $datos
        )->assertStatus(422)
         ->assertJsonValidationErrors(['productos_seleccionados']);
    }
}