# Verificación de la conexión DIN 2501 / EN 1092-1 (sin activación)

Fecha: 2026-12-02. Rama: `feature/normativas-juntas-20261201`.

## Resultado

Las **cuatro tablas internas de bridas** PN6, PN10, PN16 y PN25
en `BridasDin2501Catalogo` cubren 15 equivalencias
NPS–DN del catálogo existente de FJ-1110/FJ-2210:
1→DN25, 1 1/4→DN32, 1 1/2→DN40, 2→DN50,
2 1/2→DN65, 3→DN80, 4→DN100, 5→DN125, 6→DN150,
8→DN200, 10→DN250, 12→DN300, 14→DN350,
16→DN400 y 20→DN500.

**No cambia ninguna medida original de las juntas.**
Las cuatro columnas de conexión son: diámetro exterior D,
círculo de barrenos k, cantidad n, y diámetro de barreno d2,
en mm dentro de las tablas DIN. No modificar largo,
anillos, dimensiones del cuerpo ni movimientos.

## Evidencia y límites

1. Organismo editor DIN: [DIN EN 1092-1:2018-12](https://www.dinmedia.de/en/standard/din-en-1092-1/276418798).
   La ficha oficial identifica la norma de bridas circulares de
   acero PN; sus tablas dimensionales completas deben consultarse
   en una copia de la norma con licencia cuando corresponda.
2. SAMSON AG, documento [AB 02 EN, marzo 2018, página 1, tabla 1](https://www.samson.de/document/t00020en.pdf).
   Publica directamente D/k/n/d2 para PN6, PN10, PN16 y PN25,
   desde DN15 hasta DN400; se contrastaron visualmente con los
   valores internos para DN25–DN400.
3. ASC Armaturen GmbH, documento [Flanschanschlussmaße DIN 2501,
   TA 2.0, enero 2013, página 1](https://www.ascgmbh.de/files/flanschanschlussma_e_nach_din_2501_ta2.0_1.pdf).
   Se contrastó DN500 de las cuatro clases contra esta tabla.
   Es fuente de fabricante, no reemplaza la edición oficial vigente.

Los valores **60/60 combinaciones de catálogo** son consistentes
con las tablas de esos fabricantes para la geometría indicada
(14 DN de SAMSON × cuatro PN, más DN500 de ASC × cuatro PN).
Esto no certifica el tipo de brida, material, cara ni
compatibilidad con las juntas BSH.

### Casos que impiden activar sin especificar PN

- En DN200, PN10 tiene ocho barrenos y PN16 tiene doce,
  aun compartiendo D=340 mm, k=295 mm y d2=22 mm.
- En DN100, PN16 usa D=220, k=180, n=8, d2=18 mm;
  PN25 usa D=235, k=190, n=8, d2=22 mm.
- En DN65, SAMSON anota diferencias posibles de cantidad de
  barrenos para materiales de brida de acero, fundición y cobre.
  Nuestro catálogo PN16 contempla ocho; el patrón de cuatro
  requiere comprobación de la combinación real.

Por eso **no es técnicamente posible usar una sola opción
`DIN 2501` para determinar automáticamente las cuatro
dimensiones sin conocer PN**. La presión PN no puede
inferirse exclusivamente del NPS, del material de fabricación
ni de la opción `tipo_brida` (Fijas/Giratorias/Hule).

## Comportamiento del sistema

- Mantener las **mismas nueve opciones** del selector.
- Mantener `DIN 2501` deshabilitada para fichas normativas
  mientras no exista una manera inequívoca de conocer PN.
- No añadir PN6/10/16/25 como nuevas normativas por defecto,
  ni asignar un PN automático.
- No sustituir medidas originales con dimensiones de otra PN,
  no insertar `Por definir` ni modificar PDF/flujo comercial.
- Antes de habilitar cualquier caso, obtener PN, tipo/cara de
  brida, material y aprobación técnica de BSH, y comprobar
  los cuatro valores contra la norma de edición aplicable.

## Pruebas

`tests/Feature/VerificacionDimensionesDinFuentesTest.php`
verifica puntos de referencia de ambas publicaciones, la
diferencia PN10/PN16 en DN200 y que el selector no habilite
`DIN 2501` indebidamente. Ejecutar suite en Windows local.

No se ha modificado producción ni `main`.
