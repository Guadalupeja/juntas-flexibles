<?php

namespace Tests\Feature;

use App\Services\BridasDin2501Catalogo;
use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

class VerificacionDimensionesDinFuentesTest extends TestCase
{
    /**
     * SAMSON AB 02 EN, marzo 2018, p. 1, tabla 1:
     * https://www.samson.de/document/t00020en.pdf
     * Valores: D, k, n, d2 (mm).
     */
    public function test_referencias_fabricante_samson_por_clase_pn(): void
    {
        $referencias = [
            // DN25
            '1' => [
                'PN6' => [100, 75, 4, 11],
                'PN10' => [115, 85, 4, 14],
                'PN16' => [115, 85, 4, 14],
                'PN25' => [115, 85, 4, 14],
            ],
            // DN100: PN25 difiere de PN16.
            '4' => [
                'PN6' => [210, 170, 4, 18],
                'PN10' => [220, 180, 8, 18],
                'PN16' => [220, 180, 8, 18],
                'PN25' => [235, 190, 8, 22],
            ],
            // DN200: PN10 y PN16 difieren en cantidad de barrenos.
            '8' => [
                'PN6' => [320, 280, 8, 18],
                'PN10' => [340, 295, 8, 22],
                'PN16' => [340, 295, 12, 22],
                'PN25' => [360, 310, 12, 26],
            ],
            // DN400
            '16' => [
                'PN6' => [540, 495, 16, 22],
                'PN10' => [565, 515, 16, 26],
                'PN16' => [580, 525, 16, 30],
                'PN25' => [620, 550, 16, 36],
            ],
        ];

        foreach ($referencias as $nps => $clases) {
            foreach ($clases as $pn => [$d, $k, $n, $d2]) {
                $this->assertSame([
                    'dn' => ['1' => '25', '4' => '100', '8' => '200', '16' => '400'][$nps],
                    'exterior_mm' => $d,
                    'circulo_mm' => $k,
                    'barrenos' => $n,
                    'diametro_barreno_mm' => $d2,
                ], BridasDin2501Catalogo::buscar($pn, $nps), "$nps / $pn");
            }
        }
    }

    /**
     * ASC Armaturen TA 2.0, enero 2013, p. 1, DN500:
     * https://www.ascgmbh.de/files/flanschanschlussma_e_nach_din_2501_ta2.0_1.pdf
     */
    public function test_referencia_dn500_asc_para_cuatro_clases(): void
    {
        foreach ([
            'PN6' => [645, 600, 20, 22],
            'PN10' => [670, 620, 20, 26],
            'PN16' => [715, 650, 20, 33],
            'PN25' => [730, 660, 20, 36],
        ] as $pn => [$d, $k, $n, $d2]) {
            $this->assertSame([
                'dn' => '500',
                'exterior_mm' => $d,
                'circulo_mm' => $k,
                'barrenos' => $n,
                'diametro_barreno_mm' => $d2,
            ], BridasDin2501Catalogo::buscar($pn, '20'));
        }
    }

    public function test_no_se_asigna_una_clase_pn_automaticamente(): void
    {
        foreach (['1110', '2210'] as $modelo) {
            $fila = DimensionesOriginalesJuntaService::buscar($modelo, '8');
            $this->assertNotNull($fila);
            $this->assertFalse(DimensionesBridaService::combinacionDisponible(
                $fila, $modelo, 'DIN 2501'
            ));
            $this->assertSame(
                $fila,
                DimensionesBridaService::aplicar($fila, $modelo, 'DIN 2501')
            );
        }
    }
}
