<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;

class JuntasSegundaEtapaSeguridadTest extends TestCase
{
    private function datos(string $modelo, string $norma = 'ANSI B16.5 #150'): array
    {
        $fila = DimensionesOriginalesJuntaService::buscar($modelo, '12');

        $this->assertNotNull($fila);

        return [
            'modelo' => $modelo,
            'descripcion' => 'Junta flexible de prueba',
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
            'encabezados_tabla' => implode(',', array_fill(0, 12, 'Dimension')),
            'resultado' => implode(',', array_merge(['seleccion'], $fila)),
        ];
    }

    public function test_recupera_dimensiones_originales_en_ambos_modelos(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            $datos = $this->datos($modelo);

            $entrada = explode(',', $datos['resultado']);
            $entrada[2] = '15';
            $entrada[8] = '999';

            $datos['resultado'] = implode(',', $entrada);

            $original = DimensionesOriginalesJuntaService::buscar($modelo, '12');

            $esperado = DimensionesBridaService::aplicar(
                array_merge(['seleccion'], $original),
                $modelo,
                'ANSI B16.5 #150'
            );

            $respuesta = $this->post('/seccion-cuatro', $datos);

            $respuesta->assertOk();
            $respuesta->assertViewIs('seccion-cuatro');
            $respuesta->assertViewHas('resultado', function ($resultado) use ($esperado) {
                return $resultado === $esperado;
            });
        }
    }

    public function test_rechaza_medida_inexistente(): void
    {
        $datos = $this->datos('1110');

        $entrada = explode(',', $datos['resultado']);
        $entrada[1] = '999';
        $datos['resultado'] = implode(',', $entrada);

        $this->postJson('/seccion-cuatro', $datos)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['resultado']);
    }

    public function test_bloquea_din_para_ambos_modelos(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            $datos = $this->datos($modelo, 'DIN 2501 PN16');

            $this->postJson('/seccion-cuatro', $datos)
                ->assertStatus(422)
                ->assertJsonValidationErrors(['normativas_brida']);
        }
    }
}