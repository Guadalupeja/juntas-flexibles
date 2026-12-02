<?php

namespace Tests\Feature;

use App\Services\DimensionesOriginalesJuntaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Mockery;
use Tests\TestCase;

class MedidasSinConversionJuntasTest extends TestCase
{
    private function datos(string $modelo, array $fila, string $norma): array
    {
        return [
            'modelo' => $modelo,
            'descripcion' => 'Prueba de preservacion',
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
        ];
    }

    public function test_1110_y_2210_permiten_medidas_originales_sin_conversion_de_brida(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach ([
                ['66', 'ANSI B16.5 #150'],
                ['72', 'ASME 125/150 A'],
                ['12', 'ASME B16.47 Serie A Clase 150'],
            ] as [$nps, $norma]) {
                $fila = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
                $this->assertNotNull($fila);
                $datos = $this->datos($modelo, $fila, $norma);

                $respuesta = $this->post('/seccion-cuatro', $datos);
                $respuesta->assertOk()->assertViewIs('seccion-cuatro');
                $respuesta->assertViewHas('resultado',
                    array_merge(['seleccion'], $fila));

                $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
                $pdf->shouldReceive('setPaper')->once()->andReturnSelf();
                $pdf->shouldReceive('stream')->once()
                    ->andReturn(response('PDF-SIMULADO', 200));

                Pdf::shouldReceive('loadView')->once()
                    ->with('cotizacion-generada', Mockery::on(
                        fn ($data) => $data['productos_seleccionados'] === $fila
                    ))->andReturn($pdf);

                $this->post('/cotizacion-generada', $datos)->assertOk();
            }
        }
    }

    public function test_fichas_de_los_cuatro_modelos_sin_columnas_de_brida_conservan_filas(): void
    {
        $filas = [
            '111C' => ['1.5', '1', '6'],
            '111E' => ['1.5', '1', '6'],
            '1120' => ['2', '10', '150', '15', '7/8', '7/16', '1', '24', '6'],
            '1130' => ['2', '12', '150', '15', '1 1/4', '5/8', '1 1/4', '26', '10'],
        ];

        foreach ($filas as $modelo => $fila) {
            $datos = $this->datos($modelo, $fila, 'ANSI B16.5 #150');
            $this->post('/seccion-cuatro', $datos)
                ->assertOk()
                ->assertViewHas('resultado', array_merge(['seleccion'], $fila));
        }
    }

    public function test_normas_no_implementadas_son_rechazadas_sin_crear_opciones(): void
    {
        $fila = DimensionesOriginalesJuntaService::buscar('1110', '66');
        $this->assertNotNull($fila);

        foreach ([
            'DIN 2501', 'SAE 3000', 'DIN 20504',
            'ASME B16.47 Serie A Clase 300', 'NORMATIVA INVENTADA',
        ] as $norma) {
            $datos = $this->datos('1110', $fila, $norma);
            $this->postJson('/seccion-cuatro', $datos)
                ->assertStatus(422)->assertJsonValidationErrors(['normativas_brida']);
            $this->postJson('/cotizacion-generada', $datos)
                ->assertStatus(422)->assertJsonValidationErrors(['normativas_brida']);
        }
    }
}
