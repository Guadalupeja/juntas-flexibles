<?php

namespace Tests\Feature;

use App\Services\DimensionesOriginalesJuntaService;
use Barryvdh\DomPDF\Facade\Pdf;
use Mockery;
use Tests\TestCase;

class FlujoSeisModelosJuntasTest extends TestCase
{
    private function escenarios(): array
    {
        return [
            '1110' => DimensionesOriginalesJuntaService::buscar('1110', '12'),
            '2210' => DimensionesOriginalesJuntaService::buscar('2210', '12'),
            '111C' => ['1.5', '1', '6'],
            '111E' => ['1.5', '1', '6'],
            '1120' => ['2', '10', '150', '15', '7/8', '7/16', '1', '24', '6'],
            '1130' => ['2', '12', '150', '15', '1 1/4', '5/8', '1 1/4', '26', '10'],
        ];
    }

    private function comunes(string $modelo, array $fila): array
    {
        return [
            'modelo' => $modelo,
            'descripcion' => 'Ficha funcional de prueba',
            'imagen_2d' => 'prueba.png',
            'imagen_diagrama' => 'prueba.png',
            'imagen_destacada' => 'prueba.png',
            'imagenes' => ['prueba.png'],
            'encabezados_tabla' => implode(',', array_fill(0, count($fila), 'Dimension')),
        ];
    }

    private function seleccion(string $modelo, array $fila): array
    {
        return array_merge($this->comunes($modelo, $fila), [
            'resultado' => implode(',', array_merge(['seleccion'], $fila)),
            'materiales' => 'Nitrilo NBR',
            'materiales2' => 'Nitrilo NBR',
            'refuerzo' => 'Nylon',
            'tipos_arco' => 'Estándar',
            'normativas_brida' => 'ANSI B16.5 #150',
            'material_bridas' => 'Acero al carbón',
            'tipo_brida' => 'Fijas',
        ]);
    }

    public function test_seleccion_de_medidas_y_configuracion_en_seis_modelos(): void
    {
        foreach ($this->escenarios() as $modelo => $fila) {
            // PHP convierte las claves numericas del arreglo en enteros.
            // Los modelos se comparan como codigos de texto en el servicio.
            $modelo = (string) $modelo;
            $this->assertNotNull($fila, "Sin datos para $modelo");

            $primera = $this->post('/filtros-seleccion', $this->comunes($modelo, $fila) + [
                'resultado' => implode(',', array_merge(['seleccion'], $fila)),
            ]);
            $primera->assertOk()->assertViewIs('filtros-juntas');

            $segunda = $this->post('/seccion-cuatro', $this->seleccion($modelo, $fila));
            $segunda->assertOk()->assertViewIs('seccion-cuatro');

            $segunda->assertViewHas('resultado', function ($resultado) use ($modelo, $fila) {
                if (in_array($modelo, ['1110', '2210'], true)) {
                    return is_array($resultado)
                        && count($resultado) === 13
                        && array_slice($resultado, 7) === array_slice($fila, 6);
                }

                return $resultado === array_merge(['seleccion'], $fila);
            });
        }
    }

    public function test_generacion_de_ficha_por_http_para_seis_modelos(): void
    {
        foreach ($this->escenarios() as $modelo => $fila) {
            // PHP convierte las claves numericas del arreglo en enteros.
            // Los modelos se comparan como codigos de texto en el servicio.
            $modelo = (string) $modelo;
            $this->assertNotNull($fila);

            $datos = $this->seleccion($modelo, $fila);
            unset($datos['resultado']);
            $datos['productos_seleccionados'] = implode(',', $fila);
            $datos['temperatura_info'] = '-30ºC a 100ºC';
            $datos['temperatura_info2'] = '-30ºC a 100ºC';

            $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
            $pdf->shouldReceive('setPaper')->once()->andReturnSelf();
            $pdf->shouldReceive('stream')->once()->andReturn(response('PDF-SIMULADO', 200));

            Pdf::shouldReceive('loadView')
                ->once()
                ->with('cotizacion-generada', Mockery::on(
                    function ($recibido) use ($modelo, $fila) {
                        $resultado = $recibido['productos_seleccionados'];
                        if ((string) $recibido['modelo'] !== $modelo) {
                            return false;
                        }

                        if (in_array($modelo, ['1110', '2210'], true)) {
                            return is_array($resultado)
                                && count($resultado) === 12
                                && $resultado[0] === $fila[0]
                                && $resultado[1] === $fila[1]
                                && array_slice($resultado, 6) === array_slice($fila, 6);
                        }

                        return $resultado === $fila;
                    }
                ))
                ->andReturn($pdf);

            $this->post('/cotizacion-generada', $datos)->assertOk();
        }
    }
}
