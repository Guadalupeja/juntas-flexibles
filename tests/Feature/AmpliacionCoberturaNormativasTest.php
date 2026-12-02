<?php

namespace Tests\Feature;

use App\Services\BridasAsmeSerieACatalogo;
use App\Services\BridasB1647Catalogo;
use App\Services\BridasDin2501Catalogo;
use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use Tests\TestCase;

class AmpliacionCoberturaNormativasTest extends TestCase
{
    public function test_nuevos_datos_garlock_estan_cargados_sin_habilitar_su_uso_publico(): void
    {
        $clase150 = [
            '38' => ['48 3/4', '45 1/4', 32, '1 5/8'],
            '40' => ['50 3/4', '47 1/4', 36, '1 5/8'],
            '42' => ['53', '49 1/2', 36, '1 5/8'],
            '48' => ['59 1/2', '56', 44, '1 5/8'],
            '50' => ['61 3/4', '58 1/4', 44, '1 7/8'],
            '54' => ['66 1/4', '62 3/4', 44, '2'],
            '60' => ['73', '69 1/4', 52, '2'],
            '66' => ['80', '76', 52, '2'],
            '72' => ['86 1/2', '82 1/2', 60, '2'],
        ];
        $clase300 = [
            '40' => ['48 3/4', '45 1/2', 32, '1 3/4'],
            '42' => ['50 3/4', '47 1/2', 32, '1 3/4'],
            '48' => ['57 3/4', '54', 32, '2'],
            '50' => ['60 1/4', '56 1/4', 32, '2 1/8'],
            '54' => ['65 1/4', '61', 28, '2 3/8'],
            '60' => ['71 1/4', '67', 32, '2 3/8'],
        ];

        foreach ([
            'ASME 125/150 A' => $clase150,
            'ASME 250/300 A' => $clase300,
        ] as $norma => $datos) {
            foreach ($datos as $nps => $esperado) {
                $nps = (string) $nps;
                $fila = BridasAsmeSerieACatalogo::buscar($norma, $nps);
                $this->assertSame([
                    'exterior_in' => $esperado[0],
                    'circulo_in' => $esperado[1],
                    'barrenos' => $esperado[2],
                    'diametro_barreno_in' => $esperado[3],
                ], $fila, "$norma / $nps");

                foreach (['1110', '2210'] as $modelo) {
                    $original = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
                    $this->assertNotNull($original);
                    $this->assertFalse(
                        DimensionesBridaService::combinacionDisponible($original, $modelo, $norma),
                        "$modelo / $nps / $norma: requiere aprobacion"
                    );
                }
            }
        }
    }

    public function test_tablas_din_pn_tienen_cobertura_mayor_y_siguen_bloqueadas_por_http(): void
    {
        foreach (['PN6', 'PN10', 'PN16', 'PN25'] as $pn) {
            foreach (['1', '1 1/4', '1 1/2', '2', '2 1/2', '3', '4', '5', '6',
                      '8', '10', '12', '14', '16', '20'] as $nps) {
                $this->assertNotNull(BridasDin2501Catalogo::buscar($pn, $nps), "$pn / $nps");
            }
        }

        $nps = '4';
        $this->assertSame([
            'dn' => '100',
            'exterior_mm' => 220,
            'circulo_mm' => 180,
            'barrenos' => 8,
            'diametro_barreno_mm' => 18,
        ], BridasDin2501Catalogo::buscar('PN16', $nps));

        foreach (['1110', '2210'] as $modelo) {
            $original = DimensionesOriginalesJuntaService::buscar($modelo, '4');
            $this->assertNotNull($original);
            $this->assertTrue(DimensionesBridaService::combinacionDisponible(
                $original, $modelo, 'DIN 2501 PN16'
            ));
        }
        $this->assertTrue(DimensionesBridaService::normativaPendiente('DIN 2501 PN16'));
    }

    public function test_tablas_b1647_clase_300_existen_sin_habilitar_la_opcion(): void
    {
        foreach (['A', 'B'] as $serie) {
            foreach (['26', '30', '36', '40', '44', '48', '54', '60'] as $nps) {
                $this->assertNotNull(
                    BridasB1647Catalogo::buscar($serie, '300', $nps)
                );
                $original = DimensionesOriginalesJuntaService::buscar('1110', $nps);
                $this->assertNotNull($original);
                $this->assertFalse(DimensionesBridaService::combinacionDisponible(
                    $original, '1110', "ASME B16.47 Serie $serie Clase 300"
                ));
            }
        }
    }
}
