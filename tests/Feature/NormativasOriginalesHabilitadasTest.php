<?php

namespace Tests\Feature;

use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use App\Services\BridasDin2501Catalogo;
use Barryvdh\DomPDF\Facade\Pdf;
use Mockery;
use Tests\TestCase;

class NormativasOriginalesHabilitadasTest extends TestCase
{
    private function datos(string $modelo, string $nps, string $norma, string $pn = ''): array
    {
        $fila = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
        $this->assertNotNull($fila);

        return [
            'modelo' => $modelo,
            'descripcion' => 'Prueba de normativas originales',
            'imagen_2d' => 'prueba.png',
            'imagen_diagrama' => 'prueba.png',
            'imagen_destacada' => 'prueba.png',
            'imagenes' => ['prueba.png'],
            'materiales' => 'Nitrilo NBR',
            'materiales2' => 'Nitrilo NBR',
            'refuerzo' => 'Nylon',
            'tipos_arco' => 'Estándar',
            'normativas_brida' => $norma,
            'din_pn' => $pn,
            'material_bridas' => 'Acero al carbón',
            'tipo_brida' => 'Fijas',
            'temperatura_info' => 'Prueba',
            'temperatura_info2' => 'Prueba',
            'encabezados_tabla' => implode(',', array_fill(0, 12, 'Dimension')),
            'resultado' => implode(',', array_merge(['seleccion'], $fila)),
            'productos_seleccionados' => implode(',', $fila),
        ];
    }

    public function test_tres_opciones_historicas_conservan_medidas_sin_pn(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            foreach (['SAE 3000', 'DIN 20504', 'DIN 2501'] as $norma) {
                $datos = $this->datos($modelo, '12', $norma);
                $original = explode(',', $datos['resultado']);

                $this->post('/seccion-cuatro', $datos)->assertOk()
                    ->assertViewHas('resultado', $original);

                $this->assertSame(
                    array_slice($original, 1),
                    DimensionesBridaService::aplicar(
                        array_slice($original, 1), $modelo, $norma
                    )
                );
            }
        }
    }

    public function test_pn10_y_pn16_solo_actualizan_cuatro_campos_de_fj1110(): void
    {
        $original = DimensionesOriginalesJuntaService::buscar('1110', '8');
        $this->assertNotNull($original);

        foreach (['PN10', 'PN16'] as $pn) {
            $datos = $this->datos('1110', '8', 'DIN 2501', $pn);
            $esperado = DimensionesBridaService::aplicar(
                $original, '1110', 'DIN 2501 ' . $pn
            );
            $ficha = BridasDin2501Catalogo::buscar($pn, '8');
            $this->assertNotNull($ficha);
            $this->assertSame((string) $ficha['barrenos'], $esperado[4]);

            foreach ([0, 1, 6, 7, 8, 9, 10, 11] as $indice) {
                $this->assertSame($original[$indice], $esperado[$indice]);
            }

            $this->post('/seccion-cuatro', $datos)->assertOk()
                ->assertViewHas('resultado', array_merge(['seleccion'], $esperado));

            $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
            $pdf->shouldReceive('setPaper')->once()->andReturnSelf();
            $pdf->shouldReceive('stream')->once()->andReturn(response('PDF', 200));
            Pdf::shouldReceive('loadView')->once()
                ->with('cotizacion-generada', Mockery::on(
                    fn ($data) => $data['productos_seleccionados'] === $esperado
                        && $data['din_pn'] === $pn
                        && str_contains($data['numero_parte'], 'DIN2501' . $pn)
                ))->andReturn($pdf);

            $this->post('/cotizacion-generada', $datos)->assertOk();
        }
    }

    public function test_no_se_puede_forzar_pn_para_otros_modelos_o_normas(): void
    {
        foreach ([
            ['1110', '8', 'DIN 2501', 'PN25'],
            ['2210', '8', 'DIN 2501', 'PN16'],
            ['1110', '8', 'SAE 3000', 'PN16'],
        ] as [$modelo, $nps, $norma, $pn]) {
            $datos = $this->datos($modelo, $nps, $norma, $pn);

            $this->postJson('/seccion-cuatro', $datos)
                ->assertStatus(422)->assertJsonValidationErrors(['din_pn']);
            $this->postJson('/cotizacion-generada', $datos)
                ->assertStatus(422)->assertJsonValidationErrors(['din_pn']);
        }
    }
}
