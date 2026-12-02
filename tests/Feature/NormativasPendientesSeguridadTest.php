<?php

namespace Tests\Feature;

use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

class NormativasPendientesSeguridadTest extends TestCase
{
    private function datos(string $modelo, string $norma): array
    {
        $fila = in_array($modelo, ['1110', '2210'], true)
            ? DimensionesOriginalesJuntaService::buscar($modelo, '12')
            : array_fill(0, 12, '12');

        $this->assertNotNull($fila);

        return [
            'modelo' => $modelo,
            'descripcion' => 'Junta de prueba',
            'imagen_2d' => 'prueba.png',
            'imagen_diagrama' => 'prueba.png',
            'imagen_destacada' => 'prueba.png',
            'imagenes' => ['prueba.png'],
            'materiales' => 'Nitrilo NBR',
            'materiales2' => 'Nitrilo NBR',
            'refuerzo' => 'Nylon',
            'tipos_arco' => 'Estándar',
            'normativas_brida' => $norma,
            'material_bridas' => 'Acero al carbón',
            'tipo_brida' => 'Fijas',
            'temperatura_info' => 'Prueba',
            'temperatura_info2' => 'Prueba',
            'encabezados_tabla' => implode(',', array_fill(0, 12, 'Dimension')),
            'resultado' => implode(',', array_merge(['seleccion'], $fila)),
            'productos_seleccionados' => implode(',', $fila),
        ];
    }

    public function test_no_permite_normativas_pendientes_en_ningun_modelo_por_http(): void
    {
        foreach (['1110', '2210', '111C'] as $modelo) {
            foreach (['SAE 3000', 'DIN 20504', 'DIN 2501', 'DIN 2501 PN16'] as $norma) {
                $datos = $this->datos($modelo, $norma);

                $this->postJson('/seccion-cuatro', $datos)
                    ->assertStatus(422)
                    ->assertJsonValidationErrors(['normativas_brida']);

                $this->postJson('/cotizacion-generada', $datos)
                    ->assertStatus(422)
                    ->assertJsonValidationErrors(['normativas_brida']);
            }
        }
    }

    public function test_servicio_no_expone_tablas_ausentes(): void
    {
        $original = DimensionesOriginalesJuntaService::buscar('1110', '12');
        $this->assertNotNull($original);

        foreach (['SAE 3000', 'DIN 20504'] as $norma) {
            $this->assertFalse(
                DimensionesBridaService::combinacionDisponible($original, '1110', $norma)
            );
            $this->assertFalse(
                DimensionesBridaService::combinacionDisponible($original, '111C', $norma)
            );
        }

        $this->assertFalse(
            DimensionesBridaService::combinacionDisponible($original, '111C', 'DIN 2501 PN16')
        );

        // El catálogo DIN queda accesible únicamente al servicio para pruebas.
        $this->assertTrue(
            DimensionesBridaService::combinacionDisponible($original, '1110', 'DIN 2501 PN16')
        );
    }
}
