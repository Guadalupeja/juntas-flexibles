# Estado de las normativas de juntas de expansion

Actualizado: 2026-12-02. Rama: `feature/normativas-juntas-20261201`.

## Alcance

El configurador distingue **geometria de conexion** (OD, PCD,
numero de barrenos y diametro del barreno) de **compatibilidad de
fabricacion y presion admisible**. Tener datos geometricos no autoriza
por si solo una configuracion.

Las dimensiones del cuerpo originales de FJ-1110 y FJ-2210 (36 NPS
por modelo) estan protegidas en
`resources/data/juntas-originales-1110-2210.json` y se recuperan
en el servidor. No modificar largo, anillos ni dimensiones A-E al
seleccionar otra norma de brida.

## Opciones del selector

| Opcion | Estado software | Restricciones |
|---|---|---|
| ANSI B16.5 #150 y #300 | Selectable | Solo FJ-1110/2210 y NPS presentes en el catalogo; otros modelos conservan seleccion historica descriptiva |
| ASME 125/150 A y ASME 250/300 A | Selectable | Solo FJ-1110/2210 con medidas catalogadas; referencia descriptiva en otros modelos |
| ASME B16.47 Serie A/B Clase 150 | Selectable | Solo FJ-1110/2210, NPS 26-60 disponibles en las tablas del producto |
| DIN 2501 PN6/PN10/PN16/PN25 | **Bloqueado al publico** | Geometria interna disponible solo para NPS 8,10,12,14,16,20 de FJ-1110/2210; falta aprobacion de ingenieria |
| SAE 3000 | **Bloqueado** | Sin catalogo dimensional verificado para estas juntas |
| DIN 20504 | **Bloqueado** | Sin catalogo dimensional verificado para estas juntas |

Los cuatro DIN PN se muestran deshabilitados en el selector.
En NPS catalogados el texto indica *dimensiones catalogadas; pendiente
de aprobacion de ingenieria* y fuera de cobertura indica
*sin dimensiones para este modelo y medida*. SAE 3000 y DIN 20504
se distinguen como *sin tabla dimensional verificada*.

El rechazo de DIN, SAE 3000 y DIN 20504 **tambien ocurre en el servidor**
(`FiltrosController` y `CotizacionController`); nunca basarse solo
en el atributo HTML `disabled`.

Los modelos FJ-111C, FJ-111E, FJ-1120 y FJ-1130 tienen tablas con
estructuras diferentes. En ellos, ANSI/ASME representan referencias
comerciales, no una conversion dimensional automatica.
La advertencia se muestra en configuracion y ficha PDF.

## Validacion pendiente antes de publicar DIN

1. Ingenieria/fabricante confirma correspondencia de los DN y la
   geometria especifica aplicable para cada modelo/NPS/PN.
2. Se verifica que el cuerpo, materiales, presiones admisibles y
   retencion de las bridas son compatibles. PN no equivale
   automaticamente a la presion admisible de la junta.
3. Se validan muestras de ficha PDF y, de requerirse, planos de
   fabricacion; se documenta aprobacion por combinacion.
4. Solo entonces se modifica de forma deliberada el bloqueo HTTP
   y el selector, junto con pruebas positivas/negativas de cada
   combinacion aprobada.

## Verificacion antes de un despliegue

```powershell
& 'C:\php\php.exe' artisan test
& 'C:\php\php.exe' artisan view:cache
git status --short
```

No incluir archivos generados de `storage/framework/views`,
respaldos locales o archivos no relacionados. Ejecutar las pruebas
en entorno local antes de considerar cualquier despliegue. Este
documento no autoriza un despliegue ni cambios en produccion.
