<?php

namespace Tests\Feature;

use App\Services\DimensionesBridaService;
use Tests\TestCase;

class ModelosSinBridaCatalogadaTest extends TestCase
{
    public function test_otras_tablas_no_reciben_conversiones_de_brida(): void
    {
        $filas = [
            '111C' => ['1.5', '1', '6'],
            '111E' => ['1.5', '1', '6'],
            '1120' => ['2', '10', '150', '15', '7/8', '7/16', '1', '24', '6'],
            '1130' => ['2', '12', '150', '15', '1 1/4', '5/8', '1 1/4', '26', '10'],
        ];

        $normas = [
            'ASME 125/150 A',
            'ASME 250/300 A',
            'ANSI B16.5 #150',
            'ANSI B16.5 #300',
        ];

        foreach ($filas as $modelo => $fila) {
            foreach ($normas as $norma) {
                $this->assertTrue(
                    DimensionesBridaService::combinacionDisponible($fila, $modelo, $norma),
                    "$modelo / $norma: conservar seleccion historica"
                );
                $this->assertSame(
                    $fila,
                    DimensionesBridaService::aplicar($fila, $modelo, $norma),
                    "$modelo / $norma: no recalcular columnas ajenas"
                );
            }
        }
    }

    public function test_rechaza_normas_no_catalogadas_en_otros_modelos(): void
    {
        foreach (['111C', '111E', '1120', '1130'] as $modelo) {
            foreach ([
                'ASME B16.47',
                'ASME B16.47 Serie A Clase 150',
                'ASME B16.47 Serie B Clase 150',
                'ASME B16.47 Serie A Clase 300',
                'ASME B16.5 #600',
                'SAE 3000',
                'DIN 20504',
                'DIN 2501',
                'DIN 2501 PN16',
                'norma-inventada',
            ] as $norma) {
                $this->assertFalse(
                    DimensionesBridaService::combinacionDisponible(['2', '10'], $modelo, $norma),
                    "$modelo / $norma"
                );
            }
        }
    }

    public function test_advertencia_pdf_se_muestra_solo_para_modelos_sin_tabla(): void
    {
        $vista = file_get_contents(resource_path('views/cotizacion-generada.blade.php'));
        $this->assertStringContainsString('Referencia comercial. Este modelo no dispone', $vista);
        $this->assertStringContainsString(
            "@if (!in_array((string) \$modelo, ['1110', '2210'], true))",
            $vista
        );
    }
}
